<?php
$host = 'localhost';
$dbname = 'dental-db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}


function addActivity($pdo, $msg, $icon, $color) {
    $stmt = $pdo->prepare("INSERT INTO admin_activities (msg, icon, color) VALUES (?, ?, ?)");
    $stmt->execute([$msg, $icon, $color]);
}
?>
