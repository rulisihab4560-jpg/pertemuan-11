<?php

declare(strict_types=1);

class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private string $host = '127.0.0.1',
        private string $dbName = 'pbo_pertemuan11',
        private string $username = 'root',
        private string $password = '',
        private string $charset = 'utf8mb4'
    ) {
    }

    public function getConnection(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new PDO($dsn, $this->username, $this->password, $options);

        return $this->pdo;
    }
}
