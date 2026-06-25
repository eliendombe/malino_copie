<?php
$host = 'localhost';
$dbname = 'COMMANDES';
$username = 'root';
$password = '';

if(isset($_POST['go'])){

  try {
  // se connecter à mysql
  $pdo = new PDO("mysql:host=$host;dbname=$dbname","$username","$password");
  } catch (PDOException $exc) {
    echo $exc->getMessage();
    exit();
  }
// récupérer les valeurs 
$nom = $_POST['nom'];
$produit = $_POST['produit'];
$date_in = $_POST['date_in'];
$quantite = $_POST['quantite'];


// Requête mysql pour insérer des données
$sql = "INSERT INTO `commande`(`nom`,`produit`,`date_in`,`quantite`) VALUES (:nom,:produit,:date_in,:quantite)";
$res = $pdo->prepare($sql);
$exec = $res->execute(array(":nom"=>$nom,":produit"=>$produit,":date_in"=>$date_in,":quantite"=>$quantite));

// vérifier si la requête d'insertion a réussi
if($exec){
  echo 'Données insérées';
  header("Location:index.php");
}else{
  echo "Échec de l'opération d'insertion";
}
}
?>
