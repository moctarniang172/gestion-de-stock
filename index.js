
let prix_unitaire = document.getElementById('prix');
let poids = document.getElementById('poids');
let affichageTotal = document.getElementById('total');

// Fonction pour calculer et afficher le total
function calculerTotal() {
    let prix = parseFloat(prix_unitaire.value) || 0;
    let pds = parseFloat(poids.value) || 0;
    let total = prix * pds;
    affichageTotal.textContent = 'Total à payer: ' + total.toFixed(2) + ' FCFA'; // Met à jour le texte
}

// Mettre à jour à chaque changement
prix_unitaire.addEventListener("input", calculerTotal);
poids.addEventListener("input", calculerTotal);






