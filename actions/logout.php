<?php
session_start();
session_destroy();
header("Location: ../index.php"); // On revient à l'accueil
exit();
?>