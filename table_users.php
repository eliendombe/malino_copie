<?php
@$servername = "localhost";
@$username = "root";
@$password = "";
@$dbname = "COMMANDES";

// Create connection
@$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// sql to create table
$sql = "CREATE TABLE  if not exists users (
id int AUTO_INCREMENT PRIMARY KEY,
nom VARCHAR(30) NOT NULL,
localisation VARCHAR(30) NOT NULL,
email VARCHAR(50),
mot_de_passe VARCHAR(30) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "TABLE CREE AVEC SUCCES";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
