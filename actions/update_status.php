<?php
session_start();

include '../config/db.php'; 

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'doctor')) {
    exit('Accès refusé : Vous n\'avez pas les permissions nécessaires.');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $newStatus = isset($_GET['status']) ? $_GET['status'] : 'Confirmé';

    try {
        $stmtName = $pdo->prepare("SELECT fullname FROM appointments WHERE id = ?");
        $stmtName->execute([$id]);
        $patient = $stmtName->fetchColumn();

        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $id]);
        
        $icon = ($newStatus === 'Confirmé') ? 'fa-check-circle' : 'fa-check-double';
        $color = ($newStatus === 'Confirmé') ? 'blue' : 'green';
        
        $msgActivity = "Statut RDV : " . ($patient ? $patient : "Patient #".$id) . " passé à " . $newStatus;
        
        addActivity($pdo, $msgActivity, $icon, $color);

        
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../dashboard_admin.php?msg=confirmed");
        } else {
            header("Location: ../dashboard_doctor.php?msg=done");
        }
        exit();
        
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}
?>