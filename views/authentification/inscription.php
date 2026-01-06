<?php 
require_once("../../config/config.php");
session_start();
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE;?></title>
</head>
<body>
    <h3>Page d inscription</h3>
    <form action="../../controller/traitementUser.php" method="POST">
        <label>Nom d'utilisateur</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Mot de passe</label><br>
        <input type="password" name="password" required><br><br>
        <!-- <label>Rôle</label>
            <select name="role" required>
                <option value="user">Utilisateur</option>
                <option value="admin">Administrateur</option>
            </select> -->
        <button type="submit" name="inscrire">
            S'inscrire
        </button>
    </form>

    <div class="login-link">
            <p>Déjà inscrit ? <a href="../../index.php">Connectez-vous</a></p>
        </div>
</body>