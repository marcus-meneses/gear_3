<?php

class DataAccess extends Service
{
    private string $table = '';
    private string $order = 'ASC';
    private string|false $lastInsert = false;

    protected function afterConstruct()
    {
        $this->loadDatabaseService();
    }

    protected function afterDestruct()
    {
    }

    private function sanitizeIdentifier(string $identifier): string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException("Invalid SQL identifier: {$identifier}");
        }

        return '`' . $identifier . '`';
    }

    private function buildFieldList(?array $fields): string
    {
        if ($fields === null || empty($fields)) {
            return '*';
        }

        return implode(', ', array_map([$this, 'sanitizeIdentifier'], $fields));
    }

    private function buildOrderClause(?string $index): string
    {
        if ($index === null || $index === '') {
            return '';
        }

        return ' ORDER BY ' . $this->sanitizeIdentifier($index) . ' ' . $this->order;
    }

    public function setDbTable(string $table): void
    {
        $this->sanitizeIdentifier($table);
        $this->table = $table;
    }

    public function getDbTable(): string
    {
        return $this->table;
    }

    protected function loadDatabaseService(): void
    {
        $serviceName = 'mysql';
        $serviceClassName = ucfirst($serviceName);

        $fileForInclusion = Service::resolveFile($serviceName, true);
        if ($fileForInclusion !== null) {
            include_once($fileForInclusion);
            $this->database = $serviceClassName::create($this->name . '.' . $serviceName, $this->App);
        } else {
            if ($this->App && isset($this->App->exceptionsService)) {
                $this->App->exceptionsService->raise('serviceNotFound');
            }
        }
    }

    public function orderUp(): void
    {
        $this->order = 'ASC';
    }

    public function orderDown(): void
    {
        $this->order = 'DESC';
    }

    public function find(?string $index = null, ?string $key = null, mixed $value = null, ?array $fields = null): array
    {
        $table = $this->sanitizeIdentifier($this->table);
        $fieldString = $this->buildFieldList($fields);
        $orderClause = $this->buildOrderClause($index);

        if ($key === null) {
            $sql = "SELECT {$fieldString} FROM {$table}{$orderClause}";
            return $this->database->execute($sql)->fetchAll();
        }

        $col = $this->sanitizeIdentifier($key);
        $sql = "SELECT {$fieldString} FROM {$table} WHERE {$col} = :value{$orderClause}";

        return $this->database->execute($sql, [':value' => $value])->fetchAll();
    }

    public function between(?string $index = null, ?string $key = null, mixed $value1 = null, mixed $value2 = null, ?array $fields = null): array
    {
        $table = $this->sanitizeIdentifier($this->table);
        $fieldString = $this->buildFieldList($fields);
        $orderClause = $this->buildOrderClause($index);

        if ($key === null) {
            $sql = "SELECT {$fieldString} FROM {$table}{$orderClause}";
            return $this->database->execute($sql)->fetchAll();
        }

        $col = $this->sanitizeIdentifier($key);
        $sql = "SELECT {$fieldString} FROM {$table} WHERE {$col} >= :value1 AND {$col} <= :value2{$orderClause}";

        return $this->database->execute($sql, [':value1' => $value1, ':value2' => $value2])->fetchAll();
    }

    public function contains(?string $index = null, ?string $key = null, mixed $value = null, ?array $fields = null): array
    {
        $table = $this->sanitizeIdentifier($this->table);
        $fieldString = $this->buildFieldList($fields);
        $orderClause = $this->buildOrderClause($index);

        if ($key === null) {
            $sql = "SELECT {$fieldString} FROM {$table}{$orderClause}";
            return $this->database->execute($sql)->fetchAll();
        }

        $col = $this->sanitizeIdentifier($key);
        $sql = "SELECT {$fieldString} FROM {$table} WHERE {$col} LIKE :value{$orderClause}";

        return $this->database->execute($sql, [':value' => '%' . $value . '%'])->fetchAll();
    }

    public function starts(?string $index = null, ?string $key = null, mixed $value = null, ?array $fields = null): array
    {
        $table = $this->sanitizeIdentifier($this->table);
        $fieldString = $this->buildFieldList($fields);
        $orderClause = $this->buildOrderClause($index);

        if ($key === null) {
            $sql = "SELECT {$fieldString} FROM {$table}{$orderClause}";
            return $this->database->execute($sql)->fetchAll();
        }

        $col = $this->sanitizeIdentifier($key);
        $sql = "SELECT {$fieldString} FROM {$table} WHERE {$col} LIKE :value{$orderClause}";

        return $this->database->execute($sql, [':value' => $value . '%'])->fetchAll();
    }

    public function ends(?string $index = null, ?string $key = null, mixed $value = null, ?array $fields = null): array
    {
        $table = $this->sanitizeIdentifier($this->table);
        $fieldString = $this->buildFieldList($fields);
        $orderClause = $this->buildOrderClause($index);

        if ($key === null) {
            $sql = "SELECT {$fieldString} FROM {$table}{$orderClause}";
            return $this->database->execute($sql)->fetchAll();
        }

        $col = $this->sanitizeIdentifier($key);
        $sql = "SELECT {$fieldString} FROM {$table} WHERE {$col} LIKE :value{$orderClause}";

        return $this->database->execute($sql, [':value' => '%' . $value])->fetchAll();
    }

    public function insertArr(array $datum): string|false
    {
        return $this->insert(array_keys($datum), array_values($datum));
    }

    public function insert(array $fields, array $data): string|false
    {
        $table = $this->sanitizeIdentifier($this->table);
        $sanitizedFields = array_map([$this, 'sanitizeIdentifier'], $fields);
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $fieldString = implode(', ', $sanitizedFields);

        $sql = "INSERT INTO {$table} ({$fieldString}) VALUES ({$placeholders})";
        $this->database->execute($sql, array_values($data));
        $this->lastInsert = $this->database->getLastInsert();

        return $this->lastInsert;
    }

    public function lastInsert(): string|false
    {
        return $this->database->getLastInsert();
    }

    public function remove(string $key, mixed $value): int
    {
        $table = $this->sanitizeIdentifier($this->table);
        $col = $this->sanitizeIdentifier($key);

        $sql = "DELETE FROM {$table} WHERE {$col} = :value";
        $stmt = $this->database->execute($sql, [':value' => $value]);

        return $stmt->rowCount();
    }

    public function updateArr(string $ikey, mixed $ivalue, array $datum): int
    {
        $fields = [];
        $data = [];
        foreach ($datum as $key => $value) {
            if ($key === $ikey) {
                continue;
            }
            $fields[] = $key;
            $data[] = $value;
        }

        return $this->update($ikey, $ivalue, $fields, $data);
    }

    public function update(string $key, mixed $value, array $fields, array $sdata): int
    {
        $table = $this->sanitizeIdentifier($this->table);
        $whereCol = $this->sanitizeIdentifier($key);

        $setClauses = [];
        $params = [];
        foreach ($fields as $i => $field) {
            $col = $this->sanitizeIdentifier($field);
            $setClauses[] = "{$col} = ?";
            $params[] = $sdata[$i] ?? null;
        }

        $params[] = $value;
        $setString = implode(', ', $setClauses);

        $sql = "UPDATE {$table} SET {$setString} WHERE {$whereCol} = ?";
        $stmt = $this->database->execute($sql, $params);

        return $stmt->rowCount();
    }
}
