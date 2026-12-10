<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function validate(): void
    {
        $sent = (string) ($_POST['_csrf'] ?? '');
        $stored = (string) ($_SESSION['_csrf'] ?? '');
        if ($sent === '' || $stored === '' || !hash_equals($stored, $sent)) {
            http_response_code(419);
            exit('Formulário expirado ou inválido. Volte e tente novamente.');
        }
    }
}
