<?php 
require_once("../../config/config.php");
session_start();

if(!isset($_SESSION['user_id'])) {
    header("location:../authentication/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo SITE_TITLE; ?>  Ajouter Catégorie</title>
</head>
<body>
    <h1>Ajouter une Catégorie</h1>
    
    <p><a href="listeCategories.php"> Retour à la liste</a></p>
    
    <hr>
    
    <form action="../../controller/traitementCategorie.php" method="POST">
        <label>Nom de la catégorie :</label><br>
        <input type="text" name="name" required><br><br>
        
        <label>Description :</label><br>
        <textarea name="description" rows="5" cols="50"></textarea><br><br>
        
        <button type="submit" name="ajouter">Ajouter</button>
    </form>
</body>
</html>