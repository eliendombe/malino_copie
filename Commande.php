<?php
    require('insert_commande.php');
?>
<?php
   require('verif.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Formulaire de Commande</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
}

.order-form {
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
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
form input[type="reset"] {
    background-color: red !important ;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    cursor: pointer;
}
form input[type="submit"]:hover {
    background-color: #0056b3;
}
 
form input[type="reset"]:hover {
    background-color: #0056b3;
}</style>
</head>
<body>
    <div class="order-form">
        <h2>Passer une Commande</h2>
        <form action="" method="POST">

            <label for="produit">Nom Client:</label>
            <input type="text" id="name" name="nom" required>
           

            <label for="produit">Produit à Commander :</label>
            <input type="text" id="produit" name="produit" required>
           
            <label for="date">Date de Commande :</label>
            <input type="date" id="date" name="date_in" required>
           
            <label for="quantite">Quantité :</label>
            <input type="number" id="quantite" name="quantite" required>
           
            <input type="submit" value="Commander" name="go">
            <input type="reset" value="Annuler" >
        </form>
    </div>
    <!-- code js-->
    <script type="text/javascript">
        alert("Veillez consulter la page du stock avant de passer la commande d'un article");
    </script>
</body>
</html>