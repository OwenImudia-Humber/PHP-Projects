<?php

class Database
{
    private PDO $connection;

    public function __construct(PDO $pdo)
    {
        $this->connection = $pdo;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}