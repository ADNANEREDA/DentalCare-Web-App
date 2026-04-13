<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $badge = $_POST['badge'];

    $target_dir = "../assets/img/services/";
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $filename = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $filename;
    
    $db_image_path = "services/" . $filename; 

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
        try {
            $sql = "INSERT INTO services (title, description, image, price, badge) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $db_image_path, $price, $badge]);

            header("Location: ../dashboard_admin.php?success=service_added");
            exit();

        } catch (PDOException $e) {
            echo "Erreur BDD : " . $e->getMessage();
        }

    } else {
        echo "Désolé, une erreur est survenue lors de l'upload de l'image.";
    }

} else {
    header("Location: ../add_service.php");
    exit();
}
?>
