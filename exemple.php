v<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'bases_de_donnees/conf.php';

$resultats = []; // Tableau pour stocker les résultats
$message = "";   // Message si aucune donnée

// afficher la totalite des ventes
$total_ventes = mysqli_query($conn, "SELECT SUM(total) AS total FROM ventes");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jours = isset($_POST['jours']) ? $_POST['jours'] : null;
    $mois = isset($_POST['mois']) ? intval($_POST['mois']) : null;
    $annee = isset($_POST['annee']) ? intval($_POST['annee']) : date('Y');

    // Requête dynamique selon le choix
    if ($jours) {
        $query = "SELECT v.*, p.nom AS produit
                  FROM ventes v 
                  JOIN produits p ON v.produit_id  = p.id 
                  WHERE DATE(v.date_vente) = '$jours'";
    } elseif ($mois) {
        $query = "SELECT v.*, p.nom AS produit
                  FROM ventes v 
                  JOIN produits p ON v.produit_id = p.id 
                  WHERE MONTH(v.date_vente) = '$mois' AND YEAR(v.date_vente) = '$annee'";
    } elseif ($annee) {
        $query = "SELECT v.*, p.nom AS produit
                  FROM ventes v 
                  JOIN produits p ON v.produit_id = p.id 
                  WHERE YEAR(v.date_vente) = '$annee'";
    } else {
        $query = null;
    }

    // Exécution de la requête
    if ($query) {
        $ventes_details = mysqli_query($conn, $query);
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
                    <input type="date" id="jours" name="jours" class="form-control">
                </div>
                <div class="col-md-4">
                    <label for="mois" class="form-label">Mois</label>
                    <select id="mois" name="mois" class="form-select">
                        <option value="">Sélectionner un mois</option>
                        <option value="1">Janvier</option>
                        <option value="2">Février</option>
                        <option value="3">Mars</option>
                        <option value="4">Avril</option>
                        <option value="5">Mai</option>
                        <option value="6">Juin</option>
                        <option value="7">Juillet</option>
                        <option value="8">Août</option>
                        <option value="9">Septembre</option>
                        <option value="10">Octobre</option>
                        <option value="11">Novembre</option>
                        <option value="12">Décembre</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="annee" class="form-label">Année</label>
                    <input type="number" id="annee" name="annee" value="<?php echo date('Y'); ?>" min="2000" max="<?php echo date('Y'); ?>" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100">Générer le rapport</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Résultats -->
    <?php if (!empty($message)) { ?>
        <div class="alert alert-warning text-center"><?= $message ?></div>
    <?php } elseif (!empty($resultats)) { ?>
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
                            <?php foreach ($resultats as $row) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nom_client']) ?></td>
                                <td><?= htmlspecialchars($row['produit']) ?></td>
                                <td><?= htmlspecialchars($row['poids']) ?></td>
                                <td><?= number_format($row['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= number_format($row['total'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= $row['date_vente'] ?></td>
                                

                            </tr>
                            
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } ?>
    <!-- Afficher le total des ventes -->
    <div class="mt-4 text-center">
        <h5>Total des ventes : <?= $total_ventes; ?> FCFA</h5>
    </div>
    <!-- Lien pour télécharger le rapport en PDF en js par navigateur-->
     
    <!-- générer le rapports en pdf avec des colonnes -->
    <div class="mt-4 text-center">
        <a href="generate_pdf.php" class="btn btn-success">Télécharger le rapport en PDF</a>
    </div>


    <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>
</div>

</body>
</html>
