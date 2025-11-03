<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'bases_de_donnees/conf.php';

//verifier si le formulair e a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les données du formulaire
    $motif = $_POST['motif'];
    $montant = $_POST['montant'];
    $date = date('Y-m-d');
     
    // Préparer la requête SQL pour insérer les données
    $requete = mysqli_query($conn, "INSERT INTO decaissement(motif, montant, date) VALUES ('$motif', '$montant', '$date')");
    if($requete){
        echo "<script>alert('Décaissement ajouté avec succès');</script>";
    }
    else {
        echo "<script>alert('Erreur lors de l\'ajout du décaissement');</script>";
    }
}
?>

    <?php require_once 'bloc.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Décaissement</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .disbursement-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-top: 4px solid #fd7e14;
        }
        .form-header {
            border-bottom: 2px solid #fd7e14;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="disbursement-container">
            <div class="form-header">
                <h1 class="text-center text-warning">
                    <i class="bi bi-cash-stack me-2"></i> Ajouter un décaissement
                </h1>
            </div>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="motif" class="form-label fw-bold">Motif :</label>
                    <input type="text" class="form-control form-control-lg" name="motif" id="motif" placeholder="Ex: Achat de fournitures" required>
                </div>
                
                <div class="mb-4">
                    <label for="montant" class="form-label fw-bold">Montant (FCFA) :</label>
                    <div class="input-group">
                        <input type="number" class="form-control form-control-lg" name="montant" id="montant" step="0.01" required>
                        <span class="input-group-text bg-warning text-white">FCFA</span>
                    </div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-warning btn-lg py-3 text-white">
                        <i class="bi bi-save-fill me-2"></i> Enregistrer le décaissement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>