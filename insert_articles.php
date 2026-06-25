<?php
// Informations de connexion à la base de données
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

// Requête d'insertion avec les valeurs directement spécifiées
$requete_insert = "INSERT INTO articles (nom, prix) VALUES
                    ('Air nike ', 10000 ),
                    ('Balenciaga', 6000 ),
                    ('Easy', 8000 ),
                    ('Air force', 12000 ),
                    ('alexander makuin',9000  ),
                    ('Jordan',5000 ),
                    ('Jerusalem',2500 ),
                    ('la sebago',8500 )";

                    // Exécuter la requête d'insertion
if ($connexion->query($requete_insert) === TRUE) {
    echo "Données insérées avec succès !";
} else {
    echo "Erreur d'insertion : " . $connexion->error;
}

// Fermer la connexion
$connexion->close();
?>