<?php

namespace Models;

use Database;

class Vehicule extends BaseModel
{
    private int $id;
    private string $modele;
    private float $prix;
    private int $categorie_id;

    public function __construct(\PDO $pdo, int $id = 0, string $modele = '', float $prix = 0.0, int $categorie_id = 0)
    {
        parent::__construct($pdo);
        $this->id = $id;
        $this->modele = $modele;
        $this->prix = $prix;
        $this->categorie_id = $categorie_id;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getModele(): string
    {
        return $this->modele;
    }
    public function getPrix(): float
    {
        return $this->prix;
    }
    public function getCategorieId(): int
    {
        return $this->categorie_id;
    }

    public function save(): bool
    {
        if ($this->id > 0) {
            $stmt = $this->pdo->prepare("UPDATE vehicules SET modele=?, prix=?, categorie_id=? WHERE id=?");
            return $stmt->execute([$this->modele, $this->prix, $this->categorie_id, $this->id]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO vehicules(modele,prix,categorie_id) VALUES(?,?,?)");
            $result = $stmt->execute([$this->modele, $this->prix, $this->categorie_id]);
            if ($result) $this->id = (int)$this->pdo->lastInsertId();
            return $result;
        }
    }

    public static function find(int $id)
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM vehicules WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($data) return new self($pdo, (int)$data['id'], $data['modele'], (float)$data['prix'], (int)$data['categorie_id']);
        return null;
    }
}
