<?php

class Mysql extends Service
{
    private ?PDO $databaseConnection = null;
    private ?PDOStatement $resultSet = null;
    private string|false $lastInsert = false;
    private array $databaseCredentials = [];

    protected function afterConstruct()
    {
        $config = $this->App->configService;

        $this->databaseCredentials['host']     = $config->env('DB_HOST', '127.0.0.1');
        $this->databaseCredentials['port']     = $config->env('DB_PORT', '3306');
        $this->databaseCredentials['username'] = $config->env('DB_USERNAME', '');
        $this->databaseCredentials['password'] = $config->env('DB_PASSWORD', '');
        $this->databaseCredentials['database'] = $config->env('DB_DATABASE', 'gear_dev');
        $this->connect();
    }

    public function connect(): void
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $this->databaseCredentials['host'],
            $this->databaseCredentials['port'],
            $this->databaseCredentials['database']
        );

        $this->databaseConnection = new PDO(
            $dsn,
            $this->databaseCredentials['username'],
            $this->databaseCredentials['password'],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    public function disconnect(): void
    {
        $this->databaseConnection = null;
    }

    public function reconnect(): void
    {
        $this->disconnect();
        $this->connect();
    }

    public function execute(string $sql, array $params = []): PDOStatement
    {
        if ($this->databaseConnection === null) {
            $this->connect();
        }

        $stmt = $this->databaseConnection->prepare($sql);
        $stmt->execute($params);
        $this->resultSet = $stmt;
        $this->lastInsert = $this->databaseConnection->lastInsertId();

        return $this->resultSet;
    }

    public function query(string $sql, array $params = []): PDOStatement
    {
        return $this->execute($sql, $params);
    }

    public function setDatabaseHost(string $host): void
    {
        $this->databaseCredentials['host'] = $host;
    }

    public function getDatabaseHost(): string
    {
        return $this->databaseCredentials['host'];
    }

    public function setDatabasePort(string|int $port): void
    {
        $this->databaseCredentials['port'] = (string) $port;
    }

    public function getDatabasePort(): string
    {
        return $this->databaseCredentials['port'];
    }

    public function setDatabaseUsername(string $username): void
    {
        $this->databaseCredentials['username'] = $username;
    }

    public function getDatabaseUsername(): string
    {
        return $this->databaseCredentials['username'];
    }

    public function setDatabasePassword(string $password): void
    {
        $this->databaseCredentials['password'] = $password;
    }

    public function getDatabasePassword(): string
    {
        return $this->databaseCredentials['password'];
    }

    public function setDatabaseDatabase(string $database): void
    {
        $this->databaseCredentials['database'] = $database;
    }

    public function getDatabaseDatabase(): string
    {
        return $this->databaseCredentials['database'];
    }

    public function getLastInsert(): string|false
    {
        return $this->lastInsert;
    }

    protected function afterDestruct()
    {
        $this->disconnect();
    }
}
