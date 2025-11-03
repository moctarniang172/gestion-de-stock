<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connexion à la base de données
require_once 'bases_de_donnees/conf.php';

// Récupérer la liste des produits pour l'affichage du formulaire
$produits = mysqli_query($conn, "SELECT id, nom FROM produits");

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sécuriser et récupérer les données du formulaire
    $produit_id = intval($_POST['produit']);
    $poids = floatval($_POST['poids']);
    $prix = floatval($_POST['prix']);
    $total = $poids * $prix;
    $nom_client = mysqli_real_escape_string($conn, $_POST['nom_client']);
    $date_vente = date('Y-m-d');

    // Vérifier si le produit existe dans la table produits
    $produit_check = mysqli_query($conn, "SELECT id FROM produits WHERE id = '$produit_id'");
    if (mysqli_num_rows($produit_check) == 0) {
        die("Erreur: Le produit n'existe pas dans la base de données.");
    }

    // Insérer la vente
    $requete = mysqli_query($conn, "INSERT INTO ventes (produit_id, poids, prix_unitaire, total, nom_client, date_vente) VALUES ('$produit_id', '$poids', '$prix', '$total', '$nom_client', '$date_vente')");

    // Mettre à jour la quantité du produit
    $update_quantite = mysqli_query($conn, "UPDATE produits SET quantite = quantite - '$poids' WHERE id = '$produit_id'");
    if (!$update_quantite) {
        die("Erreur lors de la mise à jour de la quantité du produit: " . mysqli_error($conn));
    }

    // Vérifier si la requête a réussi
    if ($requete) {
        echo "Vente enregistrée avec succès.";
        header("Location: ventes.php");
        exit;
    } else {
        echo "Erreur lors de l'enregistrement de la vente: " . mysqli_error($conn);
    }
}
?>
<?php require_once 'bloc.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventes</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        #total {
            font-weight: bold;
            font-size: 1.2rem;
            color: #0d6efd;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="form-container bg-white">
            <h1 class="text-center mb-4">Enregistrer une vente</h1>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="produit" class="form-label">Produit :</label>
                    <select class="form-select" name="produit" id="produit" required>
                        <option value="">-- Sélectionner --</option>
                        <?php while ($row = mysqli_fetch_assoc($produits)) { ?>
                            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nom']) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="poids" class="form-label">Poids (kg) :</label>
                        <input type="number" class="form-control" name="poids" id="poids" step="0.01" required>
                    </div>
                    <div class="col-md-6">
                        <label for="prix" class="form-label">Prix unitaire :</label>
                        <input type="number" class="form-control" name="prix" id="prix" step="0.01" required>
                    </div>
                </div>

                <div class="mb-3 text-center">
                    <p id="total">Total à payer : 0 FCFA</p>
                </div>

                <div class="mb-4">
                    <label for="nom_client" class="form-label">Nom du client :</label>
                    <input type="text" class="form-control" name="nom_client" id="nom_client" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Enregistrer la vente</button>
                </div>
            </form>
        </div>
         <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>
        
    </div>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script pour calculer le total en temps réel -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const poidsInput = document.getElementById('poids');
            const prixInput = document.getElementById('prix');
            const totalDisplay = document.getElementById('total');

            function updateTotal() {
                const poids = parseFloat(poidsInput.value) || 0;
                const prix = parseFloat(prixInput.value) || 0;
                const total = (poids * prix).toFixed(2);
                totalDisplay.textContent = `Total à payer : ${total} FCFA`;
            }

            poidsInput.addEventListener('input', updateTotal);
            prixInput.addEventListener('input', updateTotal);
        });
    </script>
</body>
</html>