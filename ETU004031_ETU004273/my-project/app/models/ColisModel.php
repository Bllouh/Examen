<?php
namespace app\models;

use PDO;

class ColisModel {

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllColis(): array {
        $stmt = $this->db->query(
            "SELECT * FROM liv_colis"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
