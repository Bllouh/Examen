<?php
namespace app\models;

use PDO;

class LivreurModel {

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllLivreurs(): array {
        $stmt = $this->db->query(
            "SELECT * FROM liv_livreurs"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
