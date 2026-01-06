<?php 
require_once("../../config/config.php");
require_once("../../controller/traitementProduit.php");
session_start();

if(!isset($_SESSION['user_id'])) {
    header("location:../authentication/login.php");
    exit;
}

$produits = listerProduits();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo SITE_TITLE; ?> - Produits</title>
</head>
<body>
    <h1>Liste des Produits</h1>
    
    <p>Bienvenue <?php echo $_SESSION['username']; ?> | 
       <a href="../authentication/deconnexion.php">Déconnexion</a> | 
       <a href="../acceuil.php">Accueil</a>
    </p>
    
    <hr>
    
    <!-- Messages -->
    <?php if(isset($_SESSION['produitSuccess'])): ?>
        <p style="color:green"><?= $_SESSION['produitSuccess']; ?></p>
        <?php unset($_SESSION['produitSuccess']); ?>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['produitError'])): ?>
        <p style="color:red"><?= $_SESSION['produitError']; ?></p>
        <?php unset($_SESSION['produitError']); ?>
    <?php endif; ?>
    
    <a href="ajouterProduit.php">Ajouter un produit</a>
    
    <hr>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Créé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($produits) > 0): ?>
                <?php foreach($produits as $prod): ?>
                    <tr>
                        <td><?= $prod['id']; ?></td>
                        <td><?= $prod['name']; ?></td>
                        <td><?= $prod['description']; ?></td>
                        <td><?= number_format($prod['prix'], 2); ?> FCFA</td>
                        <td><?= $prod['quantite']; ?></td>
                        <td><?= $prod['categorie_name'] ?? 'Sans catégorie'; ?></td>
                        <td>
                            <a href="modifierProduit.php?id=<?= $prod['id']; ?>"> Modifier</a> |
                            <a href="../../controller/traitementProduit.php?supprimer=<?= $prod['id']; ?>" 
                               > Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Aucun produit trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>