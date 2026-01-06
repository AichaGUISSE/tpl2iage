<?php
require_once("./config/config.php");
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE;?></title>
</head>
<body>
    <h3>Page de connexion</h3>
        <?php if(isset($_SESSION['logoutSuccess'])): ?>
        <div class="success">
            <?= $_SESSION['logoutSuccess']; ?>
        </div>
        <?php unset($_SESSION['logoutSuccess']); ?>
    <?php endif; ?>
     <!-- MESSAGE D'ERREUR DE CONNEXION -->
        <?php if(isset($_SESSION['loginError'])): ?>
            <div class="error">
                <?= $_SESSION['loginError']; ?>
            </div>
            <?php unset($_SESSION['loginError']); ?>
        <?php endif; ?>
    <form action="./controller/traitementUser.php" method="post">
        <label for="">Saisir Votre Email</label></br>
        <input type="text" name="email"></br></br>
        <label for="">Mots de passe </label></br>
        <input type="text" name="password"></br></br>
        <button type="submit" name="seconnecter">se connecter</button>
        <a href="./views/authentification/inscription.php">S inscrire</a>
    </form>
</body>
</html>