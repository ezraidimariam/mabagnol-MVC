<?php
namespace Models;

abstract class BaseModel
{
    protected \PDO $pdo;

    protected function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    abstract public function save(): bool;
    abstract public static function find(int $id);
}
