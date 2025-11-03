<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <title>Document</title>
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
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="sidebar p-3">
        <div class="text-center mb-4">
            <h4><i class="bi bi-box-seam"></i> StockManager</h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="accueil.php">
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
            <!--liste des dettes-->
             <li class="nav-item">
                <a class="nav-link" href="affiche_paiement_dette.php">
                    <i class="bi bi-credit-card me-2"></i> liste des Dettes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="decaissement.php">
                    <i class="bi bi-arrow-up-circle me-2"></i> Décaissements
                </a>
            </li>
            <!--afficher les decaissements-->
            <li class="nav-item">
                <a class="nav-link" href="affiche_decaissement.php">
                    <i class="bi bi-arrow-up-circle me-2"></i> liste des Décaissements
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="rapport.php">
                    <i class="bi bi-graph-up me-2"></i> Rapports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="exemple.php">
                    <i class="bi bi-gear-wide me-2"></i> exemple
                </a>
            </li>
        </ul>
    </div>
</body>
</html>