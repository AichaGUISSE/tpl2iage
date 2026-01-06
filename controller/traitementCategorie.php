<?php
require_once(__DIR__ . "/../model/connexion.php");


function ajouterCategorie($name, $description, $user_id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "INSERT INTO categories (name, description, user_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$name, $description, $user_id]);
            return $ok ? 1 : 0;
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}

// ========== FONCTION LISTER CATÉGORIES ==========
function listerCategories() {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT *
                FROM categories ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    return [];
}

// ========== FONCTION RÉCUPÉRER UNE CATÉGORIE ==========
function getCategorieById($id) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        
        return $stmt->fetch();
    }
    return null;
}

// ========== FONCTION MODIFIER CATÉGORIE ==========
function modifierCategorie($id, $name, $description) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$name, $description, $id]);
            return $ok ? 1 : 0;
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}

// ========== FONCTION SUPPRIMER CATÉGORIE ==========
function supprimerCategorie($id) {
    $conn = openConnexion();
    
    if($conn) {
        // Vérifier si la catégorie a des produits
        $sqlCheck = "SELECT COUNT(*) as nb FROM produits WHERE categorie_id = ?";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->execute([$id]);
        $result = $stmtCheck->fetch();
        
        if($result['nb'] > 0) {
            return -1; // Catégorie a des produits
        }
        
        $sql = "DELETE FROM categories WHERE id = ?";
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

if(isset($_POST['ajouter'])) {
    session_start();
    
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $user_id = $_SESSION['user_id'];
    
    $ok = ajouterCategorie($name, $description, $user_id);
    
    if($ok == 1) {
        $_SESSION['categorieSuccess'] = "Catégorie ajoutée avec succès";
    } else {
        $_SESSION['categorieError'] = "Erreur lors de l'ajout";
    }
    
    header("location:../views/categorie/listeCategories.php");
}