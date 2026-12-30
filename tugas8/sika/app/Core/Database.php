<?php
class Database {
    private PDO $pdo;
    public function __construct(array $c) {
        $this->pdo = new PDO($c['dsn'], $c['user'], $c['pass'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    public function pdo(): PDO { return $this->pdo; }
}
