<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Livraison</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Formulaire de Livraison</h1>
            <p>Gérez vos livraisons et affectez les ressources nécessaires</p>
        </div>
        
        <form class="form-container" action="/livraison/save" method="POST">
    <div class="form-group">
        <label for="id_livreur" class="required">Chauffeur</label>
        <select id="id_livreur" name="id_livreur" required>
            <option value="">Sélectionner un chauffeur</option>
            <?php foreach ($livreurs as $liv): ?>
                <option value="<?= $liv['id'] ?>">
                    <?= htmlspecialchars($liv['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <br>
        
        <label for="id_vehicule" class="required">Voiture</label>
        <select id="id_vehicule" name="id_vehicule" required>
            <option value="">Sélectionner un véhicule</option>
            <?php foreach ($voitures as $voiture): ?>
                <option value="<?= $voiture['id'] ?>">
                    <?= htmlspecialchars($voiture['ref']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <br>
        
        <label for="id_colis" class="required">Colis</label>
        <select id="id_colis" name="id_colis" required>
            <option value="">Sélectionner un colis</option>
            <?php foreach ($colis as $coli): ?>
                <option value="<?= $coli['id'] ?>">
                    <?= htmlspecialchars($coli['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label class="required">Adresses</label>
        <div class="address-row">
            <div>
                <label for="adresseDepart">Départ</label>
                <input type="text" id="adresseDepart" name="adresseDepart" 
                       placeholder="Adresse de départ" required>
            </div>
            <div>
                <label for="adresseDestination">Destination</label>
                <input type="text" id="adresseDestination" name="adresseDestination" 
                       placeholder="Adresse de destination" required>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label class="required">Date de livraison</label>
        <div class="date-row">
            <div>
                <input type="date" id="dateLivraison" name="dateLivraison" required>
                <span class="field-note">Date prévue</span>
            </div>
        </div>
    </div>

    <div class="form-divider"></div>

    <div class="form-group">
        <label for="montantTotal" class="required">Coût de revient (montant total)</label>
        <div class="cost-section">
            <label>Détails du coût - Véhicule</label>
            <div class="cost-inputs">
                <div>
                    <input type="number" id="essence" name="essence" 
                           min="0" step="0.01" placeholder="0.00" value="0">
                    <span class="field-note">Frais d'essence</span>
                </div>
                <div>
                    <input type="number" id="autres" name="autres" 
                           min="0" step="0.01" placeholder="0.00" value="0">
                    <span class="field-note">Autres frais</span>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-submit">Ajouter la livraison</button>
    </div>
</form>

        <div class="footer">
            <p>Tous les champs marqués d'une astérisque (*) sont obligatoires</p>
        </div>
    </div>
    <script>
        // Remplir la date d'aujourd'hui par défaut
        document.getElementById('dateLivraison').valueAsDate = new Date();
        </script>
</body>

</html>