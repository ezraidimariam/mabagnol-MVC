<?php

namespace Models;

use Database;

class Categorie extends BaseModel
{
    private int $id;
    private string $nom;
    private array $vehicules = [];

    public function __construct(\PDO $pdo, int $id = 0, string $nom = '')
    {
        parent::__construct($pdo);
        $this->id = $id;
        $this->nom = $nom;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getVehicules(): array
    {
        return $this->vehicules;
    }

    public function loadVehicules(): void
    {
        $stmt = $this->pdo->prepare("SELECT * FROM vehicules WHERE categorie_id=?");
        $stmt->execute([$this->id]);
        $this->vehicules = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function save(): bool
    {
        if ($this->id > 0) {
            $stmt = $this->pdo->prepare("UPDATE categories SET nom=? WHERE id=?");
            return $stmt->execute([$this->nom, $this->id]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO categories (nom) VALUES (?)");
            $result = $stmt->execute([$this->nom]);
            if ($result) $this->id = (int)$this->pdo->lastInsertId();
            return $result;
        }
    }

    public static function find(int $id)
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($data) return new self($pdo, (int)$data['id'], $data['nom']);
        return null;
    }
}
