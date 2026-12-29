<?php
class Database
{
    private static $host = '';
    private static $dbname = '';
    private static $user = '';
    private static $password = '';

    public static function connect()
    {
        $host = getenv('DB_HOST');
        $dbname = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $password = getenv('DB_PASS');
        return new PDO(
            'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4',
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
}
