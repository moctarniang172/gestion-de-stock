<?php
// afficher tout les produits du stock
require_once 'bases_de_donnees/conf.php';
// Requête pour récupérer les produits
$requete = mysqli_query($conn, "SELECT * FROM produits");
if (!$requete) {
    die("Erreur SQL : " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>          
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Vérification du Stock</title>
</head>
<body class="bg-light">

<div class="container py-4">
    <!-- Titre -->
    <h1 class="text-center mb-4 text-primary">Vérification du Stock</h1>

    <!-- Carte contenant le tableau -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            Liste des Produits
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Nom du Produit</th>
                            <th>Quantité</th>   
                            <th>Prix Unitaire (FCFA)</th>
                            <th>Total (FCFA)</th>
                            <th>Date d'Achat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($requete)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                                <td><?php echo htmlspecialchars($row['quantite']); ?></td>
                                <td><?php echo number_format($row['prix'], 0, ',', ' '); ?></td>      
                                <td><?php echo number_format($row['total'], 0, ',', ' '); ?></td>
                                <td><?php echo htmlspecialchars($row['date_achat']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bouton retour -->
    <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle"></i> Retour à l'accueil
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Fermer la connexion à la base de données
mysqli_close($conn);
?>
