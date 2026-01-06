<?php 
require_once("../../config/config.php");
require_once("../../controller/traitementProduit.php");
session_start();

if(!isset($_SESSION['user_id'])) {
    header("location:../authentication/login.php");
    exit;
}

$categories = getCategoriesPourSelect();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo SITE_TITLE; ?> - Ajouter Produit</title>
</head>
<body>
    <h1>Ajouter un Produit</h1>
    
    <p><a href="listeProduits.php">Retour à la liste</a></p>
    
    <hr>
    
    <form action="../../controller/traitementProduit.php" method="POST">
        <label>Nom du produit :</label><br>
        <input type="text" name="name" required><br><br>
        
        <label>Description :</label><br>
        <textarea name="description" rows="5" cols="50"></textarea><br><br>
        
        <label>Prix (FCFA) :</label><br>
        <input type="number" step="0.01" name="prix" required><br><br>
        
        <label>Quantité :</label><br>
        <input type="number" name="quantite" required><br><br>
        
        <label>Catégorie :</label><br>
        <select name="categorie_id" required>
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
            <?php endforeach; ?>
        </select><br><br>
        
        <button type="submit" name="ajouter">Ajouter</button>
    </form>
</body>
</html>