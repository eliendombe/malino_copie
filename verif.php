<?php
$serveur = 'localhost';
$utilisateur = 'root';
$mot_de_passe = '';
$base_de_donnees = 'COMMANDES';

// Connexion à la base de données
$connexion = new mysqli($serveur, $utilisateur, $mot_de_passe, $base_de_donnees);

// Vérifier la connexion
if ($connexion->connect_error) {
    die("Erreur de connexion : " . $connexion->connect_error);
}

// Produit à commander (par exemple: nom de l'article et quantité)
$produit_a_commander = $_POST['produit'];
$quantite_commandee = $_POST['quantite']; // Quantité variable

// Requête pour vérifier si le produit existe dans la base de données
$requete_produit = "SELECT prix FROM articles WHERE nom = '$produit_a_commander'";
$resultat_produit = $connexion->query($requete_produit);

if ($resultat_produit->num_rows > 0) {
    $donnees_produit = $resultat_produit->fetch_assoc();
    $prix_produit = $donnees_produit['prix'];

    // Calcul du prix total en fonction de la quantité commandée
    $prix_total = $prix_produit * $quantite_commandee;

    // Génération de la facture pour la quantité spécifiée
    $facture = "Facture pour $quantite_commandee x $produit_a_commander :<br>";
    $facture .= "Prix unitaire : $prix_produit $<br>";
    $facture .= "Quantité : $quantite_commandee<br>";
    $facture .= "Prix total : $prix_total $<br>";

    // Affichage de la facture
    echo $facture;
} else {
    echo "Le produit commandé n'existe pas dans la base de données.";
}

// Fermer la connexion à la base de données
$connexion->close();
?>