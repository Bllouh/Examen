<?php 
namespace app\models;

use PDO;

class LivraisonModel {

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function saveLivraison(array $data, $id_affectation): bool
    {
        $charges = ($data['essence'] ?? 0) + ($data['autres'] ?? 0);

        $sql = "
            INSERT INTO liv_livraisons 
            (id_colis, id_statut, adresse_depart, adresse_destination, id_affectation, cout_revient)
            VALUES (".$data['id_colis'].", 1,".$data['adresseDepart'].", ".$data['adresseDestination'].", ".$id_affectation.", ".$charges.")
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute();
    }
}
