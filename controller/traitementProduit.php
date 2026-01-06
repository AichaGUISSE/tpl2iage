<?php
require_once(__DIR__ . "/../model/connexion.php");
function ajouterProduit($name, $description, $prix, $quantite, $categorie_id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "INSERT INTO produits (name, description, prix, quantite, categorie_id) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$name, $description, $prix, $quantite, $categorie_id]);
            return $ok ? 1 : 0;
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}
function listerProduits() {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT * from produits";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    return [];
}

function getProduitById($id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT * FROM produits WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    return null;
}

function modifierProduit($id, $name, $description, $prix, $quantite, $categorie_id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "UPDATE produits 
                SET name = ?, description = ?, prix = ?, quantite = ?, categorie_id = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$name, $description, $prix, $quantite, $categorie_id, $id]);
            return $ok ? 1 : 0;
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}

function supprimerProduit($id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "DELETE FROM produits WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$id]);
            return $ok ? 1 : 0;
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}
function getCategoriesPourSelect() {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT id, name FROM categories ORDER BY name";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    return [];
}
if(isset($_POST['ajouter'])) {
    session_start();
    
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $prix = htmlspecialchars($_POST['prix']);
    $quantite = htmlspecialchars($_POST['quantite']);
    $categorie_id = htmlspecialchars($_POST['categorie_id']);
    $user_id = $_SESSION['user_id'];
    
    $ok = ajouterProduit($name, $description, $prix, $quantite, $categorie_id, $user_id);
    
    if($ok == 1) {
        $_SESSION['produitSuccess'] = "Produit ajouté avec succès";
    } else {
        $_SESSION['produitError'] = "Erreur lors de l'ajout";
    }
    
    header("location:../views/produit/listeProduits.php");
}
if(isset($_POST['modifier'])) {
    session_start();
    
    $id = htmlspecialchars($_POST['id']);
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $prix = htmlspecialchars($_POST['prix']);
    $quantite = htmlspecialchars($_POST['quantite']);
    $categorie_id = htmlspecialchars($_POST['categorie_id']);
    
    $ok = modifierProduit($id, $name, $description, $prix, $quantite, $categorie_id);
    
    if($ok == 1) {
        $_SESSION['produitSuccess'] = "Produit modifié avec succès";
    } else {
        $_SESSION['produitError'] = "Erreur lors de la modification";
    }
    
    header("location:../views/produit/listeProduits.php");
}
if(isset($_GET['supprimer'])) {
    session_start();
    
    $id = htmlspecialchars($_GET['supprimer']);
    
    $ok = supprimerProduit($id);
    
    if($ok == 1) {
        $_SESSION['produitSuccess'] = "Produit supprimé avec succès";
    } else {
        $_SESSION['produitError'] = "Erreur lors de la suppression";
    }
    
    header("location:../views/produit/listeProduits.php");
}
?>