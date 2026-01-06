<?php
session_start();
session_destroy();
session_start();
$_SESSION['logoutSuccess'] = " Vous avez été déconnecté avec succès !";
header("location:../../index.php");

exit();
?>