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
$localisation = $_POST['localisation'];
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];


// Requête mysql pour insérer des données
$sql = "INSERT INTO `users`(`nom`,`localisation`,`email`,`mot_de_passe`) VALUES (:nom,:localisation,:email,:mot_de_passe)";
$res = $pdo->prepare($sql);
$exec = $res->execute(array(":nom"=>$nom,":localisation"=>$localisation,":email"=>$email,":mot_de_passe"=>$mot_de_passe));

// vérifier si la requête d'insertion a réussi
if($exec){
  echo 'Compte crée avec success';
  header("Location:index.php");
}else{
  echo "Échec de l'opération ";
}
}
?>
