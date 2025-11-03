<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// connexion à la base de données
require_once 'bases_de_donnees/conf.php';

// vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

// récupérer les données du formulaire et sécuriser les entrées
   $produit = mysqli_real_escape_string($conn, $_POST['produit']);
   $poids = floatval($_POST['poids']);
   $prix = floatval($_POST['prix']);
   $total = $poids * $prix; // calculer le total
   $date = date('Y-m-d'); // date actuelle

    // préparer la requête SQL
    $requete = mysqli_query($conn, "INSERT INTO produits(nom, quantite,prix, total,date_achat) VALUES ('$produit', '$poids', '$prix', '$total', '$date')");
    // vérifier si la requête a réussi
    if ($requete) {
        echo "Produit ajouté avec succès.";
        // rediriger vers la page des stocks
        header("Location: stock.php");
    } else {
        echo "Erreur lors de l'ajout du produit: " . mysqli_error($conn);
    }

}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .form-container {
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
            color: #0d6efd;
            padding: 10px 0;
        }
    </style>
</head>
<body>
      <?php require_once 'bloc.php'; ?>
    <div class="container">
        <div class="form-container">
            <h1 class="text-center mb-4">Ajouter un produit au stock</h1>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="produit" class="form-label">Produit :</label>
                    <input type="text" class="form-control" name="produit" id="produit" required>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="poids" class="form-label">Poids (kg) :</label>
                        <input type="number" class="form-control" name="poids" id="poids" required>
                    </div>
                    <div class="col-md-6">
                        <label for="prix" class="form-label">Prix unitaire (FCFA) :</label>
                        <input type="number" class="form-control" name="prix" id="prix" step="0.01" required>
                    </div>
                </div>
                
                <div class="text-center mb-4">
                    <p id="total">Total à payer : 0 FCFA</p>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Ajouter au stock
                    </button>
                </div>
            </form>
        </div>
        <!--Afficher les alertes de stock-->
        <div class="mt-3 text-center">
        <a href="verification_stock.php" class="btn btn-secondary">verifier le stock</a>
    </div>
         <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>
        
    </div>

<script src="index.js"></script>
</body>
</html>