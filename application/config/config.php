<?php

/**
 * Load key=value pairs from a local .env file if present.
 */
$envFile = ABSOLUTE_PATH . '.env';
if (is_readable($envFile)) {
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

$env = static function (string $key, mixed $default = null): mixed {
    $value = getenv($key);
    return $value !== false ? $value : $default;
};

$config['appname']  = $env('APP_NAME', 'Gear App');
$config['template'] = $env('APP_TEMPLATE', 'pretty');

// Cryptography config (set APP_CRYPTO_KEY in .env)
$config['cryptokey'] = $env('APP_CRYPTO_KEY', '');

// Visual debug config
$config['visual_debug'] = filter_var($env('APP_VISUAL_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN);

// Benchmark config (none, silent, echo, alert)
$config['benchmarkMethod'] = $env('APP_BENCHMARK_METHOD', 'silent');

// Authorization & authentication config
$config['authorization']       = filter_var($env('APP_AUTHORIZATION', 'true'), FILTER_VALIDATE_BOOLEAN);
$config['authorizationHandle'] = $env('APP_AUTHORIZATION_HANDLE', 'exception');
$config['defaultRoute']        = $env('APP_DEFAULT_ROUTE', 'home/index');

// Exceptions config
$config['exceptionNotify']       = filter_var($env('APP_EXCEPTION_NOTIFY', 'true'), FILTER_VALIDATE_BOOLEAN);
$config['exceptionNotifyMethod'] = $env('APP_EXCEPTION_NOTIFY_METHOD', 'silent');

// Logs config
$config['logActive'] = filter_var($env('APP_LOG_ACTIVE', 'false'), FILTER_VALIDATE_BOOLEAN);
$config['logMode']   = $env('APP_LOG_MODE', 'single'); // single, daily, none

// Database config
$databaseConfig['broker']   = $env('DB_BROKER', 'MYSQL');
$databaseConfig['host']     = $env('DB_HOST', '127.0.0.1');
$databaseConfig['port']     = $env('DB_PORT', '3306');
$databaseConfig['username'] = $env('DB_USERNAME', '');
$databaseConfig['password'] = $env('DB_PASSWORD', '');
$databaseConfig['database'] = $env('DB_DATABASE', 'gear_dev');
