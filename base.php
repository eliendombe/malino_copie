<?php
// connection au serveur
@$servername = "localhost";
@$username = "root";
@$password = "";

// Create connection
@$conn = new mysqli(@$servername, @$username, @$password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Create database
$sql = "CREATE DATABASE  if not exists COMMANDES";

if ($conn->query($sql) === TRUE) {
    echo "Base de donnée cree avec success";
} else {
    echo "Une erreur s'est produite: " . $conn->error;
}
 // close connection
$conn->close();