<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'bases_de_donnees/conf.php';

// Requête avec jointure pour avoir le nom du produit
$sql = "
    SELECT v.id, p.nom AS nom_produit, v.poids, v.prix_unitaire, v.total, v.nom_client, v.date_vente
    FROM ventes v
    JOIN produits p ON v.produit_id = p.id
";

$requete = mysqli_query($conn, $sql);

if (!$requete) {
    die("Erreur SQL : " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Ventes</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Liste des Ventes</h1>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Poids (kg)</th>
                <th>Prix Unitaire</th>
                <th>Total</th>
                <th>Nom Client</th>
                <th>Date Vente</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($requete)): ?>
                <tr>
                    <td><?php echo $row['nom_produit']; ?></td>
                    <td><?php echo $row['poids']; ?></td>
                    <td><?php echo $row['prix_unitaire']; ?></td>
                    <td><?php echo $row['total']; ?></td>
                    <td><?php echo $row['nom_client']; ?></td>
                    <td><?php echo $row['date_vente']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
