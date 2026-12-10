
<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $host = '127.0.0.1';
        $dbname = 'inventory_management_completo';
        $user = 'seu_usuario';
        $password = 'sua_senha';

        return new PDO(
            "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}
