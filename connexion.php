<?php
    session_start();
    if(isset($_SESSION["nom"])){
        header("Location:index.php");
        exit();
    }
?>
<?php
// Informations de connexion à la base de données
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'COMMANDES';

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $password = $_POST['password'];

    // Vérification des identifiants dans la base de données
    $sql = "SELECT * FROM users WHERE nom='$nom' AND mot_de_passe ='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['nom'] = $nom ;
  // Authentification réussie, rediriger vers la page index.php
        header("Location: index.php");
        exit();
    } else {
  // Identifiants incorrects, afficher un message d'erreur
        echo "Identifiants incorrects. Veuillez réessayer.";
        
    }
  
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
 <style>   
    body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
}

.login-form {
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #333;
}

form label {
    display: block;
    margin-top: 10px;
}

form input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

form input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    cursor: pointer;
}

form input[type="submit"]:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
    <div class="login-form">
        <h2>CONNEXION</h2>
        <form action="#" method="POST">
            <label for="Nom">Nom:</label>
            <input type="text" id="Nom" name="nom" required>
           
            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
           
            <input type="submit" value="ENVOYER">
               <center><a href="contact.php">Inscrivez vous si vous n'avez pas de compte</a></center>
        </form>
    </div>
</body>
</html>