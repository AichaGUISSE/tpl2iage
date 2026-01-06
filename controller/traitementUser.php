<?php
require_once("../model/connexion.php");

if(isset($_POST['seconnecter'])) {
    if(empty($_POST['email']) || empty($_POST['password'])) {
        session_start();
        $_SESSION['loginError'] = "Veuillez remplir tous les champs !";
        header("location:../index.php");
        exit();
    }
    
    $email = htmlspecialchars(($_POST['email']));
    $password = htmlspecialchars(($_POST['password']));
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        session_start();
        $_SESSION['loginError'] = "Format d'email invalide !";
        header("location:../index.php");
        exit();
    }
    
    session_start();
    
    $user = seConnecter($email, $password);
    
    if($user != null) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        header("location:../views/acceuil.php");
        exit();
        
    } else {
        $_SESSION['loginError'] = "Email ou mot de passe incorrect.";
        header("location:../index.php");
        exit();
    }
}

function seConnecter($email, $password) {
    $conn = openConnexion();
    
    if($conn) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);
        
        $user = $stmt->fetch();
        
        if($user && password_verify($password, $user['password'])) {
            return $user;
        }
        //  if($user && $user['password'] === $password) {
        //     return $user;
        // }
    }
    return null;
}


function inscrireUtilisateur($username, $email, $password) {
    $conn = openConnexion();
    
    if($conn) {
        // Hash du mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        try {
            $ok = $stmt->execute([$username, $email, $hashedPassword]);
            return $ok ? 1 : 0;
            
        } catch (\Throwable $th) {
            return 0;
        }
    }
    return 0;
}

if(isset($_POST['inscrire'])) {
    if(empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
        session_start();
        $_SESSION['inscriptionError'] = " Veuillez remplir tous les champs !";
        header("location:../views/authentification/inscription.php");
        exit();
    }
    
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    
    
    // Validation de l'email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        session_start();
        $_SESSION['inscriptionError'] = "Format d'email invalide !";
        header("location:../views/authentification/inscription.php");
        exit();
    }
    
    session_start();
    
    $ok = inscrireUtilisateur($username, $email, $password, $role);
    
    if($ok == 1) {
        $_SESSION['inscriptionSuccess'] = " Inscription réussie ! Vous pouvez maintenant vous connecter.";
        header("location:../index.php");
    } else {
        $_SESSION['inscriptionError'] = " Erreur : Email déjà utilisé ou problème de connexion.";
        header("location:../views/authentification/inscription.php");
    }
    exit();
}
