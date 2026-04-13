<?php
session_start(); 
include '../config/db.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth.php?error=unauthorized");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $description = $_POST['description'];
    
    $target_dir = "../assets/img/";
    $file_name = time() . "_" . basename($_FILES["doc_image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["doc_image"]["tmp_name"], $target_file)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO doctors (name, specialty, description, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $specialty, $description, $file_name]);
            
            header("Location: ../dashboard_admin.php?msg=doc_added");
            exit();
        } catch (PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }
    } else {
        echo "Erreur lors du téléchargement de l'image.";
    }
}
?>