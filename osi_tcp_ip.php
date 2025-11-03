<?php
// osi_tcp_ip.php

// Simple HTML page describing OSI and TCP/IP models

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modèles OSI et TCP/IP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 60%; margin-bottom: 30px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        h2 { color: #2c3e50; }
    </style>
</head>
<body>
    <h1>Comparaison des modèles OSI et TCP/IP</h1>
    <table>
        <tr>
            <th>Couche OSI</th>
            <th>Couche TCP/IP</th>
            <th>Fonction</th>
        </tr>
        <tr>
            <td>7. Application</td>
            <td rowspan="3">Application</td>
            <td rowspan="3">Interface utilisateur, gestion des données, présentation et communication</td>
        </tr>
        <tr>
            <td>6. Présentation</td>
        </tr>
        <tr>
            <td>5. Session</td>
        </tr>
        <tr>
            <td>4. Transport</td>
            <td>Transport</td>
            <td>Transmission fiable des données</td>
        </tr>
        <tr>
            <td>3. Réseau</td>
            <td>Internet</td>
            <td>Adressage et routage des paquets</td>
        </tr>
        <tr>
            <td>2. Liaison de données</td>
            <td rowspan="2">Accès réseau</td>
            <td rowspan="2">Transmission physique et contrôle d'accès au média</td>
        </tr>
        <tr>
            <td>1. Physique</td>
        </tr>
    </table>
    <h2>Résumé</h2>
    <ul>
        <li>Le modèle OSI comporte 7 couches, tandis que le modèle TCP/IP en a 4.</li>
        <li>Le modèle TCP/IP est utilisé pour l'Internet.</li>
        <li>Chaque couche a un rôle spécifique dans la communication réseau.</li>
    </ul>
</body>
</html></ul>