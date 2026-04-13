<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Accès refusé');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($id == $_SESSION['user_id']) {
        header("Location: ../manage_users.php?error=self_delete");
        exit();
    }

    try {
        $stmtName = $pdo->prepare("SELECT name FROM users WHERE id = ?");
        $stmtName->execute([$id]);
        $userName = $stmtName->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        $msg = "Alerte : Le compte de " . ($userName ? $userName : "ID #".$id) . " a été supprimé";
        addActivity($pdo, $msg, "fa-trash-alt", "red");

        header("Location: ../manage_users.php?msg=user_deleted");
        exit();

    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}