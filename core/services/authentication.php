<?php

class Authentication extends Service
{
    protected function afterConstruct()
    {
        $this->loadCoreService('authorization');
        $this->loadCoreService('dataAccess');
        $this->loadCoreService('sessions');
    }

    protected function afterDestruct()
    {
    }

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function authenticate(string $login, string $password): bool
    {
        $login = trim($login);

        if ($login === '' || $password === '') {
            return false;
        }

        $this->dataAccessService->setDbTable('users');
        $users = $this->dataAccessService->find('id', 'login', $login);

        if (empty($users) || !isset($users[0]['password'])) {
            return false;
        }

        $user = $users[0];

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $this->dataAccessService->update(
                'id',
                $user['id'],
                ['password'],
                [$this->hashPassword($password)]
            );
        }

        $this->sessionsService->regenerate();
        $this->authorizationService->setUserCredentials($user['id'], $user['class']);

        return true;
    }

    public function logout(): void
    {
        $this->authorizationService->unsetUserCredentials();
        $this->sessionsService->regenerate();
    }
}
