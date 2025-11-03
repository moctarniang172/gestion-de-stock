<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'bases_de_donnees/conf.php';
// Requête pour récupérer les paiements de dettes
$requete = mysqli_query($conn, "SELECT d.produit_id, d.nom_client, d.poids, d.prix, d.total, d.date FROM dette d
JOIN produits p ON d.produit_id = p.id");
if (!$requete) {
    die("Erreur SQL : " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Paiements de Dettes</title>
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
    <h1>Liste des Paiements de Dettes</h1>
    <table>
        <thead>
            <tr>
                <th>Nom client</th>
                <th>Produit</th>
                <th>Poids</th>
                <th>Prix</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($requete)): ?>
                <tr>
                     <td><?php echo htmlspecialchars($row['nom_client']); ?></td>
                    <td><?php echo htmlspecialchars($row['produit_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['poids']); ?></td>
                    <td><?php echo htmlspecialchars($row['prix']); ?></td>
                    <td><?php echo htmlspecialchars($row['total']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>