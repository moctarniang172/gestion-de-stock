<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'bases_de_donnees/conf.php';

$resultats = []; // Tableau pour stocker les résultats
$message = "";   // Message si aucune donnée
$total_ventes = 0; // Initialisation du total des ventes

// Récupérer le total des ventes
$total_query = mysqli_query($conn, "SELECT SUM(total) AS total FROM ventes");
if ($total_query) {
    $total_row = mysqli_fetch_assoc($total_query);
    $total_ventes = $total_row['total'] ?? 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jours = isset($_POST['jours']) ? $_POST['jours'] : null;
    $mois = isset($_POST['mois']) ? intval($_POST['mois']) : null;
    $annee = isset($_POST['annee']) ? intval($_POST['annee']) : date('Y');

    // Validation des entrées
    if ($jours && !DateTime::createFromFormat('Y-m-d', $jours)) {
        $message = "Format de date invalide";
    } else {
        // Requête dynamique selon le choix
        if ($jours) {
            $query = "SELECT v.*, p.nom AS produit
                      FROM ventes v 
                      JOIN produits p ON v.produit_id = p.id 
                      WHERE DATE(v.date_vente) = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "s", $jours);
        } elseif ($mois) {
            $query = "SELECT v.*, p.nom AS produit
                      FROM ventes v 
                      JOIN produits p ON v.produit_id = p.id 
                      WHERE MONTH(v.date_vente) = ? AND YEAR(v.date_vente) = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ii", $mois, $annee);
        } elseif ($annee) {
            $query = "SELECT v.*, p.nom AS produit
                      FROM ventes v 
                      JOIN produits p ON v.produit_id = p.id 
                      WHERE YEAR(v.date_vente) = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "i", $annee);
        } else {
            $query = null;
        }

        // Exécution de la requête
        if ($query) {
            mysqli_stmt_execute($stmt);
            $ventes_details = mysqli_stmt_get_result($stmt);
            
            if ($ventes_details && mysqli_num_rows($ventes_details) > 0) {
                while ($row = mysqli_fetch_assoc($ventes_details)) {
                    $resultats[] = $row;
                }
            } else {
                $message = "Aucune donnée disponible pour le rapport demandé.";
            }
        } else {
            $message = "Veuillez sélectionner une date, un mois ou une année.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Ventes</title>        
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="mb-4 text-center">Rapport de Ventes</h1>

    <!-- Formulaire -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="POST" action="rapport.php" class="row g-3">
                <div class="col-md-4">
                    <label for="jours" class="form-label">Jour</label>
                    <input type="date" id="jours" name="jours" class="form-control" max="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label for="mois" class="form-label">Mois</label>
                    <select id="mois" name="mois" class="form-select">
                        <option value="">Sélectionner un mois</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= ($mois ?? '') == $i ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="annee" class="form-label">Année</label>
                    <input type="number" id="annee" name="annee" value="<?= $annee ?? date('Y') ?>" min="2000" max="<?= date('Y') ?>" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100">Générer le rapport</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Résultats -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-warning text-center"><?= htmlspecialchars($message) ?></div>
    <?php elseif (!empty($resultats)): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Détails des ventes
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Client</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultats as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nom_client']) ?></td>
                                <td><?= htmlspecialchars($row['produit']) ?></td>
                                <td><?= htmlspecialchars($row['poids']) ?></td>
                                <td><?= number_format($row['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= number_format($row['total'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= date('d/m/Y H:i', strtotime($row['date_vente'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Total des ventes pour la période sélectionnée -->
        <?php 
            $total_periode = array_sum(array_column($resultats, 'total'));
        ?>
        <div class="mt-3 alert alert-info">
            <strong>Total pour la période sélectionnée :</strong> 
            <?= number_format($total_periode, 0, ',', ' ') ?> FCFA
        </div>
    <?php endif; ?>
    
    <!-- Boutons d'action -->
    <div class="d-flex justify-content-between mt-4">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
        <?php if (!empty($resultats)): ?>
            <a href="generate_pdf.php?<?= http_build_query($_POST) ?>" class="btn btn-success">
                Télécharger le rapport en PDF
            </a>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>