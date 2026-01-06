<?php 
require_once("../config/config.php");
session_start();

if(!isset($_SESSION['user_id'])) {
    header("location:authentication/login.php");
    exit;
}
?>
<h1>BIENVENU CONNEXION REUSSIE!</h1><a href="./authentification/deconnexion.php">Deconnexion</a>
<p>Bienvenue <strong><?php echo $_SESSION['username']; ?></strong> !</p>

<h3>Menu</h3>
    <ul>
        <li><a href="./produit/listeProduits.php">Gérer les Produits </a></li>
        <li><a href="./categorie/listeCategories.php">Gérer les Catégories </a></li>
    </ul>