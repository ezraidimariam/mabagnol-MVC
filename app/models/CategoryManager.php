<?php
class CategoryManager
{
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllWithVehicules(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM categories");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($categories as &$cat) {    
            $stmtV = $this->pdo->prepare("SELECT * FROM vehicules WHERE categorie_id = ?");
            $stmtV->execute([$cat['id']]);
            $cat['vehicules'] = $stmtV->fetchAll(PDO::FETCH_ASSOC);
        }

        return $categories;
    }
}
