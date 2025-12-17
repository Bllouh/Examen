<?php
namespace app\models;

use PDO;
use Flight;

class AffectationModel {

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function saveAffectation(array $data): int{
        
        $sql = "
        INSERT INTO liv_affectations (id_livreur,id_vehicule, daty)
        VALUES (:id_livr, :id_vehcl, :daty)
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        'id_livr' => $data['id_livreur'],
        'id_vehcl'    => $data['id_vehicule'],
        'daty'    => $data['dateLivraison']
    ]);    
   
    return (int) $this->getLastIdInsere();
    }

    public function getLastIdInsere(){
        $stmt = $this->db->query("SELECT id FROM liv_affectations ORDER BY id DESC LIMIT 1");

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row['id'];
    }
    
}
