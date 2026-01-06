<?php
function openConnexion() {
    $pdo = null;
    
    try {
        $user = "root";
        $pass = "";
        $serveur = "localhost";
        $bd = "bdl2iage2026";
        
        $pdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8", $user, $pass);
        
     
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        return $pdo;
        
    } catch (\Throwable $th) {
        // En cas d'erreur
        return false;
    }
}
?>