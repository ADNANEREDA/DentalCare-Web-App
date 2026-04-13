<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] === 'admin') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $source_url = $_POST['source_url'];
    $content = $_POST['content'];

    $target_dir = "../assets/img/blog/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = time() . "_" . basename($_FILES["article_image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["article_image"]["tmp_name"], $target_file)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO articles (title, content, source_url, image, author, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$title, $content, $source_url, $target_file, $author]);

            addActivity($pdo, "Nouveau blog : " . $title, "fa-newspaper", "orange");
            header("Location: ../blog.php?msg=success");
            exit();
        } catch (PDOException $e) {
            die("Erreur base de données : " . $e->getMessage());
        }
    } else {
        die("Erreur lors du téléchargement de l'image.");
    }
}
?>