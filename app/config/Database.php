<?php

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private string $host;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: 'mysql';
        $this->database = getenv('DB_DATABASE') ?: 'mi_proyecto';
        $this->username = getenv('DB_USERNAME') ?: 'usuario';
        $this->password = getenv('DB_PASSWORD') ?: 'password';
    }

    public function connect(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";

        try {

            $pdo = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $pdo;

        } catch (PDOException $e) {

            die(
                "Error de conexión a MySQL: " .
                $e->getMessage()
            );
        }
    }
}