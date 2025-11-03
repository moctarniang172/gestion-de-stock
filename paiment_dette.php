<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

 require_once 'bases_de_donnees/conf.php';
// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sécuriser et récupérer les données du formulaire
    $nom_client = mysqli_real_escape_string($conn, $_POST['nom_client']);
    $nom_produit = mysqli_real_escape_string($conn, $_POST['nom_produit']);
    $poids = floatval($_POST['poids']);
    $prix = floatval($_POST['prix']);
    $total = $prix * $poids; // Calculer le total
    $date = date('Y-m-d');      
    // Préparer la requête SQL pour insérer les données
    $requete = mysqli_query($conn, "INSERT INTO paiment_client(nom, nom_produit, poids, prix_unitaire, montant, date) VALUES ('$nom_client', '$nom_produit', '$poids', '$prix', '$total', '$date')");
    if ($requete) {
        echo "<script>alert('Paiement de la dette ajouté avec succès');</script>";
    } else {
        echo "<script>alert('Erreur lors de l\'ajout du paiement de la dette');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement de Dette</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .payment-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        #total {
            font-size: 1.2rem;
            font-weight: bold;
            color: #dc3545; /* Rouge pour dette */
            padding: 10px 0;
            background-color: #f8d7da;
            border-radius: 5px;
            text-align: center;
        }
        .form-header {
            border-bottom: 2px solid #dc3545;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <?php require_once 'bloc.php'; ?>
    <div class="container">
        <div class="payment-container">
            <div class="form-header">
                <h1 class="text-center"><i class="bi bi-credit-card me-2"></i>Paiement de Dette</h1>
            </div>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nom_client" class="form-label">Nom du Client :</label>
                    <input type="text" class="form-control" name="nom_client" id="nom_client" required>
                </div>
                
                <div class="mb-3">
                    <label for="nom_produit" class="form-label">Nom du Produit :</label>
                    <input type="text" class="form-control" name="nom_produit" id="nom_produit" required>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="prix" class="form-label">Prix unitaire (FCFA) :</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="prix" id="prix" step="0.01" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="poids" class="form-label">Poids (kg) :</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="poids" id="poids" step="0.01" required>
                            <span class="input-group-text">kg</span>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <p id="total">Montant total: 0 €</p>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-cash-coin me-2"></i>Enregistrer Paiement
                    </button>
                </div>
            </form>
        </div>
    </div>
     <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>

    <!-- Bootstrap JS + Calcul dynamique -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="index.js"></script>
</body>
</html> 