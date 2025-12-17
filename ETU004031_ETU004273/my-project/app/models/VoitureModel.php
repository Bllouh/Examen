<?php
namespace app\models;

use PDO;

class VoitureModel {

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllVoitures(): array {
        $stmt = $this->db->query(
            "SELECT * FROM liv_vehicules"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
