<?php

class Config extends Service
{
    private array $settings = [];
    private array $autoload = [
        'services' => [],
        'models'   => [],
        'plugins'  => [],
    ];
    private array $routes = [];

    protected function afterConstruct()
    {
        $this->loadEnv();
        $this->loadAppSettings();
        $this->loadAutoload();
        $this->loadRoutes();
    }

    protected function afterDestruct()
    {
    }

    private function loadEnv(): void
    {
        $envFile = ABSOLUTE_PATH . '.env';
        if (!is_readable($envFile)) {
            return;
        }

        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$envKey, $envVal] = explode('=', $line, 2);
            $envKey = trim($envKey);
            $envVal = trim($envVal, " \t\n\r\0\x0B\"'");
            if ($envKey !== '' && getenv($envKey) === false) {
                putenv("{$envKey}={$envVal}");
                $_ENV[$envKey] = $envVal;
            }
        }
    }

    private function loadAppSettings(): void
    {
        $this->settings = [
            'appname'               => $this->env('APP_NAME', 'Gear App'),
            'template'              => $this->env('APP_TEMPLATE', 'pretty'),
            'cryptokey'             => $this->env('APP_CRYPTO_KEY', ''),
            'authorization'         => $this->envBool('APP_AUTHORIZATION', true),
            'authorizationHandle'   => $this->env('APP_AUTHORIZATION_HANDLE', 'exception'),
            'defaultRoute'          => $this->env('APP_DEFAULT_ROUTE', 'home/index'),
            'exceptionNotify'       => $this->envBool('APP_EXCEPTION_NOTIFY', true),
            'exceptionNotifyMethod' => $this->env('APP_EXCEPTION_NOTIFY_METHOD', 'silent'),
            'logActive'             => $this->envBool('APP_LOG_ACTIVE', false),
            'logMode'               => $this->env('APP_LOG_MODE', 'single'),
        ];
    }

    private function loadAutoload(): void
    {
        $file = APPLICATION . 'autoload.json';
        if (!is_readable($file)) {
            return;
        }

        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $this->autoload['services'] = is_array($decoded['services'] ?? null) ? $decoded['services'] : [];
            $this->autoload['models']   = is_array($decoded['models'] ?? null) ? $decoded['models'] : [];
            $this->autoload['plugins']  = is_array($decoded['plugins'] ?? null) ? $decoded['plugins'] : [];
        }
    }

    private function loadRoutes(): void
    {
        $file = APPLICATION . 'routes.json';
        if (!is_readable($file)) {
            return;
        }

        $decoded = json_decode((string) file_get_contents($file), true);
        if (is_array($decoded)) {
            $this->routes = $decoded;
        }
    }

    public function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $_ENV[$key] ?? $default;
    }

    public function envBool(string $key, bool $default = false): bool
    {
        $value = $this->env($key);
        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    public function getAutoload(?string $section = null): array
    {
        if ($section === null) {
            return $this->autoload;
        }

        return $this->autoload[$section] ?? [];
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
