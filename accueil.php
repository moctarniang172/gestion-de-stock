<?php
// Activer l’affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connexion base de données
require_once 'bases_de_donnees/conf.php';

// 1. Récupérer les stats du jour
$produits = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produits WHERE DATE(date_achat) = CURDATE()");
$ventes = mysqli_query($conn, "SELECT COUNT(*) AS nb, SUM(total) AS chiffre FROM ventes WHERE DATE(date_vente) = CURDATE()");
$dettes = mysqli_query($conn, "SELECT SUM(total) AS total FROM dette WHERE DATE(date) = CURDATE()");
$decaissements = mysqli_query($conn, "SELECT SUM(montant) AS total FROM decaissement WHERE DATE(date) = CURDATE()");

// Extraire les valeurs
$produit_count = mysqli_fetch_assoc($produits)['total'] ?? 0;
$vente_count = mysqli_fetch_assoc($ventes)['nb'] ?? 0;
$vente_chiffre = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) AS chiffre FROM ventes WHERE DATE(date_vente) = CURDATE()"))['chiffre'] ?? 0;
$dette_count = mysqli_fetch_assoc($dettes)['total'] ?? 0;
$decaissement_count = mysqli_fetch_assoc($decaissements)['total'] ?? 0;

// 2. Produits en alerte (quantité sous seuil)
$alertes_stock = mysqli_query($conn, "
    SELECT nom, quantite, seuil_alerte 
    FROM produits 
    WHERE quantite <= seuil_alerte 
    ORDER BY quantite ASC 
    LIMIT 5
");

// 3. Dernières ventes (activité récente)
$ventes_recents = mysqli_query($conn, "
    SELECT p.id, p.nom, v.date_vente, v.total
    FROM ventes v
    JOIN produits p ON v.produit_id = p.id
    ORDER BY v.date_vente DESC  
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | Gestion de Stock</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
        }
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: var(--primary-color);
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .dashboard-card {
            border-radius: 10px;
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .card-product {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
        }
        .card-sales {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }
        .card-debt {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        .card-disbursement {
            background: linear-gradient(135deg, #f39c12, #d35400);
            color: white;
        }
        .quick-action-btn {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 5px;
            margin-bottom: 5px;
        }
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3">
        <div class="text-center mb-4">
            <h4><i class="bi bi-box-seam"></i> StockManager</h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
                    <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="stock.php">
                    <i class="bi bi-box me-2"></i> Produits
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="ventes.php">
                    <i class="bi bi-cash-stack me-2"></i> Ventes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="dette.php">
                    <i class="bi bi-credit-card me-2"></i> Dettes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="decaissement.php">
                    <i class="bi bi-arrow-up-circle me-2"></i> Décaissements
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="rapport.php">
                    <i class="bi bi-graph-up me-2"></i> Rapports
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-grow-1">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="bi bi-speedometer2 me-2"></i> Tableau de bord</h2>
                <div class="text-muted"><?= date('d/m/Y'); ?></div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <!-- Produits -->
                <div class="col-md-3 mb-3">
                    <div class="card dashboard-card card-product text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Produits</h5>
                                    <h2 class="mb-0"><?= $produit_count ?></h2>
                                </div>
                                <div class="icon-big">
                                    <i class="bi bi-box"></i>
                                </div>
                            </div>
                            <p class="mt-3 mb-0">Ajoutés aujourd'hui</p>
                        </div>
                    </div>
                </div>

                <!-- Ventes -->
                <div class="col-md-3 mb-3">
                    <div class="card dashboard-card card-sales text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Ventes</h5>
                                    <h2 class="mb-0"><?= $vente_count ?></h2>
                                </div>
                                <div class="icon-big">
                                    <i class="bi bi-cash-stack"></i>
                                </div>
                            </div>
                            <p class="mt-3 mb-0"><?= number_format($vente_chiffre, 0, ',', ' ') ?> FCFA</p>
                        </div>
                    </div>
                </div>

                <!-- Dettes -->
                <div class="col-md-3 mb-3">
                    <div class="card dashboard-card card-debt text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Dettes</h5>
                                    <h2 class="mb-0"><?= number_format($dette_count, 0, ',', ' ') ?></h2>
                                </div>
                                <div class="icon-big">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                            </div>
                            <p class="mt-3 mb-0">FCFA à recouvrer</p>
                        </div>
                    </div>
                </div>

                <!-- Décaissements -->
                <div class="col-md-3 mb-3">
                    <div class="card dashboard-card card-disbursement text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Dépenses</h5>
                                    <h2 class="mb-0"><?= number_format($decaissement_count, 0, ',', ' ') ?></h2>
                                </div>
                                <div class="icon-big">
                                    <i class="bi bi-arrow-up-circle"></i>
                                </div>
                            </div>
                            <p class="mt-3 mb-0">FCFA aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4"><i class="bi bi-lightning-fill text-warning me-2"></i>Actions rapides</h5>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <a href="stock.php" class="btn btn-outline-primary quick-action-btn">
                                            <i class="bi bi-plus-circle me-2"></i> Ajouter produit
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="ventes.php" class="btn btn-outline-success quick-action-btn">
                                            <i class="bi bi-cart-plus me-2"></i> Nouvelle vente
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="dette.php" class="btn btn-outline-danger quick-action-btn">
                                            <i class="bi bi-credit-card me-2"></i> Enregistrer dette
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <a href="decaissement.php" class="btn btn-outline-warning quick-action-btn">
                                            <i class="bi bi-cash-coin me-2"></i> Ajouter dépense
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Recent Activity + Alerts -->
            <div class="row">
                <!-- Activité récente -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-clock-history text-primary me-2"></i>Activité récente</h5>
                            <div class="list-group list-group-flush">
                                <?php while($vente = mysqli_fetch_assoc($ventes_recents)): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <span>
                                                <i class="bi bi-cart-check text-success me-2"></i>
                                                Vente <?= $vente['nom'] ?>
                                            </span>
                                            <small class="text-muted"><?= date('H:i', strtotime($vente['date_vente'])) ?></small>
                                        </div>
                                        <small><?= number_format($vente['total'], 0, ',', ' ') ?> FCFA</small>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertes stock -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Alertes stock</h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Produit</th>
                                            <th>Quantité</th>
                                            <th>Seuil</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($produit = mysqli_fetch_assoc($alertes_stock)): ?>
                                            <tr class="<?= ($produit['quantite'] < $produit['seuil_alerte']/2) ? 'table-danger' : 'table-warning' ?>">
                                                <td><?= htmlspecialchars($produit['nom']) ?></td>
                                                <td><?= $produit['quantite'] ?></td>
                                                <td><?= $produit['seuil_alerte'] ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
