<?php 
namespace app\controllers;

use app\models\AffectationModel;
use Flight;
use app\models\LivraisonModel;

class LivraisonController {

    public static function form()
    {
        Flight::render('addLivraison', [
            'livreurs' => (new \app\models\LivreurModel(Flight::db()))->getAllLivreurs(),
            'voitures' => (new \app\models\VoitureModel(Flight::db()))->getAllVoitures(),
            'colis'    => (new \app\models\ColisModel(Flight::db()))->getAllColis(),
        ]);
    }

    public static function save()
    {
 

        $data = Flight::request()->data->getData();

        // Validation minimale
        if (empty($data['id_livreur']) || empty($data['id_vehicule'])) {
            Flight::halt(400, 'Données invalides');
        }

        $affectation = new AffectationModel(Flight::db());
        $idAff = $affectation->saveAffectation($data);

        echo $idAff;

        $livraisonModel = new LivraisonModel(Flight::db());
        echo $livraisonModel->saveLivraison($data , $idAff);

        Flight::redirect('/livraison/form?success=1');
    }
}
