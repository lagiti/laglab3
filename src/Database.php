<?php

namespace App;

use PDO;

class Database
{
    public static function connect(): PDO
    {
        return new PDO(
            'mysql:host=127.0.1.31;dbname=php_tikhomirov;charset=utf8mb4',
            'root',
            '', // если у root есть пароль — укажите здесь
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
}