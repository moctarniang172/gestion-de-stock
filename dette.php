<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'bases_de_donnees/conf.php';

// Récupérer les produits pour le menu déroulant
$produits = mysqli_query($conn, "SELECT id, nom, prix, quantite FROM produits");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_client = mysqli_real_escape_string($conn, $_POST['nom_client']);
    $produit_id = intval($_POST['produit_id']);
    $poids = floatval($_POST['poids']);
    $prix = floatval($_POST['prix']);
    $total = $prix * $poids;
    $date = date('Y-m-d');

    // Vérifier le stock disponible
    if ($produit_id <= 0 || trim($nom_client) == "" || $poids <= 0 || $prix <= 0) {
        echo "<script>alert('Veuillez remplir correctement tous les champs');</script>";
        exit;
    }
    // Utiliser une requête préparée pour vérifier le stock
    $stmt = $conn->prepare("SELECT quantite FROM produits WHERE id = ?");
    $stmt->bind_param("i", $produit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produit = $result->fetch_assoc();
    $stmt->close();

    if ($produit && $produit['quantite'] >= $poids) {
        // Insérer la dette avec une requête préparée
        $stmt_insert = $conn->prepare("INSERT INTO dette (produit_id, nom_client, poids, prix, total, date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("isddds", $produit_id, $nom_client, $poids, $prix, $total, $date);
        $insert = $stmt_insert->execute();
        $stmt_insert->close();

        // Décrémenter la quantité en stock avec une requête préparée
        $stmt_update = $conn->prepare("UPDATE produits SET quantite = quantite - ? WHERE id = ?");
        $stmt_update->bind_param("di", $poids, $produit_id);
        $update_stock = $stmt_update->execute();
        $stmt_update->close();

        if ($insert && $update_stock) {
            echo "<script>alert('Dette ajoutée avec succès'); window.location='dette.php';</script>";
        } else {
            echo "<script>alert('Erreur lors de l\\'ajout');</script>";
        }
    } else {
        echo "<script>alert('Stock insuffisant ou produit introuvable');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Dette</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .debt-container {
            max-width: 700px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-top: 4px solid #dc3545;
        }
        .total-display {
            font-size: 1.3rem;
            background: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            margin: 1rem 0;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-light">
    <?php require_once 'bloc.php'; ?>
    <div class="container py-4">
        <div class="debt-container">
            <h1 class="text-center mb-4 text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> Ajouter une Dette
            </h1>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="nom_client" class="form-label">Nom Client :</label>
                    <input type="text" class="form-control form-control-lg" name="nom_client" required>
                </div>
                
                <div class="mb-4">
                    <label for="produit_id" class="form-label">Produit :</label>
                    <select class="form-select form-select-lg" name="produit_id" id="produit_id" required>
                        <option value="">-- Choisir un produit --</option>
                        <?php while ($prod = mysqli_fetch_assoc($produits)): ?>
                            <option value="<?= $prod['id']; ?>">
                                <?= $prod['nom'];?> 
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="poids" class="form-label">Poids (kg) :</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="poids" id="poids" step="0.01" required>
                            <span class="input-group-text">kg</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="prix" class="form-label">Prix Unitaire (FCFA) :</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="prix" id="prix" step="0.01" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                </div>
                
                <div class="total-display text-center mb-4">
                    <strong>Total :</strong> <span id="total">0</span> FCFA
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-danger btn-lg py-3">
                        <i class="bi bi-save-fill me-2"></i> Enregistrer une Dette
                    </button>
                </div>
            </form>
        </div>
         <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>
    </div>

    <!-- Bootstrap JS + Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="index.js"></script>
</body>
</html>
