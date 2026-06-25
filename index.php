<?php
    session_start();
    if(!isset($_SESSION["nom"])){
        header("Location:connexion.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>

    <!-- font awesome cdn link  -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/w3schools23.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="styles.css">

</head>
<body>

<header>

    <div id="menu-bar" class="fas fa-bars"></div>

    <a href="#" class="logo">nike</a>

    <nav class="navbar">
        <a href="#home">Accueil</a>
        <a href="#products">Nos Productions</a>
        <a href="#featured">Produits</a>
        <a href="#review">Nos Cients</a>
        <a href="Stock.php"> Stocks</a>
        <a href="Commande.php">Commander</a>
        <a href="dex.php"> Déconnexion </a>

    </nav>

    <div class="icons">
        <?php echo $_SESSION["nom"];?><?php echo': Connecté';?> 

       
    </div>

</header>

<!-- header section ends -->

<!-- home section starts  -->

<section class="home" id="home">

    <div class="slide-container active">
        <div class="slide">
            <div class="content">
                <span>nike red shoes</span>
                <h3>nike metcon shoes</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat maiores et eos eaque veritatis aut laboriosam earum dolorem iste </p>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="image">
                <img src="images/home-shoe-1.png" class="shoe" alt="">
                <img src="images/home-text-1.png" class="text" alt="">
            </div>
        </div>
    </div>

    <div class="slide-container">
        <div class="slide">
            <div class="content">
                <span>nike blue shoes</span>
                <h3>nike metcon shoes</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat maiores et eos eaque veritatis aut laboriosam earum dolorem iste atque.</p>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="image">
                <img src="images/home-shoe-2.png" class="shoe" alt="">
                <img src="images/home-text-2.png" class="text" alt="">
            </div>
        </div>
    </div>

    <div class="slide-container">
        <div class="slide">
            <div class="content">
                <span>nike yellow shoes</span>
                <h3>nike metcon shoes</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellat maiores et eos eaque veritatis aut laboriosam earum dolorem iste atque.</p>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="image">
                <img src="images/home-shoe-3.png" class="shoe" alt="">
                <img src="images/home-text-3.png" class="text" alt="">
            </div>
        </div>
    </div>

    <div id="prev" class="fas fa-chevron-left" onclick="prev()"></div>
    <div id="next" class="fas fa-chevron-right" onclick="next()"></div>

</section>

<!-- home section ends -->

<!-- service section starts  -->

<section class="service">

    <div class="box-container">

        <div class="box">
            <i class="fas fa-shipping-fast"></i>
            <h3>Livraison rapide</h3>
            <p>Nous effectuons vos livraisons dans les delais precis</p>
        </div>

        <div class="box">
            <i class="fas fa-undo"></i>
            <h3>Remplacements sous 10jours</h3>
            <p>Si vous n'etes pas satisfait de votre commande vous avez un delai de 10j pour effectuement un changement </p>
        </div>

        <div class="box">
            <i class="fas fa-headset"></i>
            <h3>Ouvert 24h/24h,7j/7j</h3>
            <p>Notre plateforme est ouvert en tout heure et disponible pour vos besoins.</p>
        </div>

    </div>

</section>

<!-- service section ends -->

<!-- products section starts  -->

<section class="products" id="products">

    <h1 class="heading"> Passer vos <span> Commandes</span> </h1>

    <div class="box-container">

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-1.png" alt="">
            <div class="content">
                <h3>nike Airmax</h3>
                <div class="price">10.000f <span> 13000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-2.png" alt="">
            <<div class="content">
                <h3>nike air force</h3>
                <div class="price">11.000f <span>13.000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-3.png" alt="">
            <div class="content">
                <h3>nike air simple</h3>
                <div class="price">11.000f <span> 13.000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-4.png" alt="">
            <div class="content">
                <h3>nike air vapor</h3>
                <div class="price">15.000f <span>20.000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-5.png" alt="">
            <div class="content">
                <h3>nike air universal</h3>
                <div class="price">10.000f <span>14.000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

        <div class="box">
            <div class="icons">
                <a href="#" class="fas fa-heart"></a>
                <a href="#" class="fas fa-share"></a>
                <a href="#" class="fas fa-eye"></a>
            </div>
            <img src="images/product-6.png" alt="">
            <div class="content">
                <h3>nike shoes</h3>
                <div class="price">15.000f <span>30.000f</span></div>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <a href="#" class="btn">Commander</a>
            </div>
        </div>

    </div>

</section>

<!-- products section ends -->

<!-- featured section starts  -->

<section class="featured" id="featured">

    <h1 class="heading"> <span> Produits </span> Populaires </h1>

    <div class="row">
        <div class="image-container">
            <div class="small-image">
                <img src="images/f-img-1.1.png" class="featured-image-1" alt="">
                <img src="images/f-img-1.2.png" class="featured-image-1" alt="">
                <img src="images/f-img-1.3.png" class="featured-image-1" alt="">
                <img src="images/f-img-1.4.png" class="featured-image-1" alt="">
            </div>
            <div class="big-image">
                <img src="images/f-img-1.1.png" class="big-image-1" alt="">
            </div>
        </div>
        <div class="content">
            <h3>Nouvelles chaussures Nike Airmax</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
            </div>
            <p>Voici l'une des chausssures de nike Airmax en theme noir le plus repandue sur la marcher.</p>
            <div class="price">10.000 fcfa <span>25.000 fcfa</span></div>
            <a href="#" class="btn">Ajouter au panier</a>
        </div>
    </div>

    <div class="row">
        <div class="image-container">
            <div class="small-image">
                <img src="images/f-img-2.1.png" class="featured-image-2" alt="">
                <img src="images/f-img-2.2.png" class="featured-image-2" alt="">
                <img src="images/f-img-2.3.png" class="featured-image-2" alt="">
                <img src="images/f-img-2.4.png" class="featured-image-2" alt="">
            </div>
            <div class="big-image">
                <img src="images/f-img-2.1.png" class="big-image-2" alt="">
            </div>
        </div>
        <div class="content">
            <h3>Nouvelles chaussures Nike Airmax Blanche</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
            </div>
            <p>Voici l'une des chausssures de nike Airmax en theme blanc le plus repandue sur la marcher.</p>
            <div class="price">15.000 fcfa <span>30.000 fcfa</span></div>
            <a href="#" class="btn">Ajouter au panier</a>
        </div>
    </div>

    <div class="row">
        <div class="image-container">
            <div class="small-image">
                <img src="images/f-img-3.1.png" class="featured-image-3" alt="">
                <img src="images/f-img-3.2.png" class="featured-image-3" alt="">
                <img src="images/f-img-3.3.png" class="featured-image-3" alt="">
                <img src="images/f-img-3.4.png" class="featured-image-3" alt="">
            </div>
            <div class="big-image">
                <img src="images/f-img-3.1.png" class="big-image-3" alt="">
            </div>
        </div>
        <div class="content">
            <h3>Nouvelles chaussures Nike Zoom</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
            </div>
            <p>Voici l'une des chausssures de nike Airmax le plus repandue sur la marcher actuellement.</p>
            <div class="price">9000 fcfa <span> 12.000 fcfa</span></div>
            <a href="#" class="btn">Ajouter au panier</a>
        </div>
    </div>

</section>

<!-- featured section ends -->

<!-- review section starts  -->

<section class="review" id="review">

    <h1 class="heading"> Nos <span>Clients</span> </h1>

    <div class="box-container">

        <div class="box">
            <img src="images/pic1.png" alt="">
            <h3>Alice Macalister</h3>
            <p>"Les chaussures Nike que j'ai achetées sont incroyablement confortables et stylées. Elles offrent un excellent soutien pour mes pieds tout en étant légères. Je suis très satisfait de mon achat et je les recommande vivement!"</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
            </div>
        </div>

        <div class="box">
            <img src="images/pic2.png" alt="">
            <h3>john Deo</h3>
            <p>"Je suis un grand fan des chaussures Nike, et celles-ci ne font pas exception. Elles ont un look moderne et sportif, et la qualité de fabrication est exceptionnelle. Elles sont parfaites pour mes entraînements et mes activités quotidiennes."
</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
        </div>

        <div class="box">
            <img src="images/pic3.png" alt="">
            <h3>Karl Johnson</h3>
            <p>"Les chaussures Nike que j'ai reçues dépassent mes attentes. Elles sont durables, confortables et offrent une adhérence exceptionnelle. Le design est élégant et elles sont idéales pour la course à pied ou tout simplement pour une journée décontractée."</p>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>

    </div>

</section>

<!-- review section ends -->

<!-- newsletter section starts  -->

<section class="newsletter">

    <div class="content">
        <h3>Actualiter mensuelles</h3>
        <p>Nos vous offrons sur le marcher nos meilleurs produits de chaussures en ce qui concerne les chausssures de marque.</p>
        <form action="">
            <input type="text" placeholder="Laisser une appreciation" class="box">
            <input type="submit" value="Envoyer" class="btn">
        </form>
    </div>

</section>

<!-- newsletter section ends -->

<!-- footer section  -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>Nos Magazins</h3>
            <a href="#">Senegal</a>
            <a href="#">USA</a>
            <a href="#">Cameroun</a>
            <a href="#">Paris</a>
        </div>

        <div class="box">
            <h3>Liens rapides</h3>
            <a href="#">Accueil</a>
            <a href="#">Nos Productions</a>
            <a href="#">Produits</a>
            <a href="#">Nos Clients</a>
        </div>

        <div class="box">
            <h3>Liens supplementaires</h3>
            <a href="#">Mon compte</a>
            <a href="#">Mon Preferé</a>
            <a href="#">Mes Commandes</a>
            <a href="#">Newsletter</a>
        </div>

        <div class="box">
            <h3>Suivez nous</h3>
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
            <a href="#">Linkedin</a>
        </div>

        <div class="credit">Crée par <span> Malino buisness</span> | uniquement resever</div>

    </div>

</section>

<!-- custom js file link  -->
<script src="script.js"></script>
    
</body>
</html>
