<?php
require_once 'bases_de_donnees/conf.php';

//recuperer et afficher les decaissements
$rquete = mysqli_query($conn, "SELECT * FROM decaissement");
if (!$rquete) {
    die("Erreur SQL : " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Décaissements</title>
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
    <h1>Liste des Décaissements</h1>
    <table>
        <thead>
            <tr>
                <th>Motif</th>
                <th>Montant</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($rquete)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['motif']); ?></td>
                    <td><?php echo htmlspecialchars($row['montant']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>