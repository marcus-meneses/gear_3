<?php

class Sessions extends Service
{
    protected function afterDestruct()
    {
    }

    protected function afterConstruct()
    {
        $this->start();
    }

    private function start(): void
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            ini_set('session.use_strict_mode', '1');
            session_start();
        }
    }

    public function regenerate(): bool
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return session_regenerate_id(true);
        }

        return false;
    }

    public function csrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }

    public function verifyCsrfToken(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['_csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    public function clear(): bool
    {
        session_unset();
        return true;
    }

    public function end(): bool
    {
        session_destroy();
        return true;
    }

    public function set(string $key, mixed $value): bool
    {
        if ($key !== '') {
            $_SESSION[$key] = $value;
            return true;
        }

        return false;
    }

    public function push(string $sessar, mixed $val): void
    {
        if (!isset($_SESSION[$sessar]) || !is_array($_SESSION[$sessar])) {
            $_SESSION[$sessar] = [];
        }

        $_SESSION[$sessar][] = $val;
    }

    public function pop(string $sessar, int $index = 0): bool
    {
        if (!isset($_SESSION[$sessar]) || !is_array($_SESSION[$sessar])) {
            return false;
        }

        if (count($_SESSION[$sessar]) > 1) {
            if ($index > 0) {
                array_splice($_SESSION[$sessar], $index, 1);
            } else {
                array_shift($_SESSION[$sessar]);
            }
        } else {
            $this->remove($sessar);
        }

        return true;
    }

    public function get(string $key): mixed
    {
        return $_SESSION[$key] ?? false;
    }

    public function remove(string $key): void
    {
        if ($key !== '') {
            unset($_SESSION[$key]);
        }
    }

    public function id(): string|false
    {
        $id = session_id();
        return $id !== '' ? $id : false;
    }
}
