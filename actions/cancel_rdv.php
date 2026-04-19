<?php
session_start();
include '../config/db.php'; // On remonte d'un dossier pour trouver la config

// 1. Vérification de sécurité (Auth)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../auth.php");
    exit();
}

// 2. Vérification de la réception de l'ID
if (isset($_POST['rdv_id']) && !empty($_POST['rdv_id'])) {
    $rdvId = $_POST['rdv_id'];
    $userId = $_SESSION['user_id'];

    try {
        // 3. Sécurité : On vérifie que le RDV appartient au patient ET qu'il est en attente
        $check = $pdo->prepare("SELECT id FROM appointments WHERE id = ? AND user_id = ? AND status = 'En attente'");
        $check->execute([$rdvId, $userId]);
        
        if ($check->rowCount() > 0) {
            // 4. Exécution de l'annulation
            $update = $pdo->prepare("UPDATE appointments SET status = 'Annulé' WHERE id = ?");
            $update->execute([$rdvId]);

            // Optionnel : Ajouter une activité dans l'historique si votre fonction est prête
            if (function_exists('addActivity')) {
                include_once '../includes/functions.php'; // Si besoin
                addActivity($pdo, $_SESSION['name'] . " annulé un rendez-vous", "fa-times-circle", "red");
            }

            $_SESSION['msg_success'] = "Le rendez-vous a été annulé avec succès.";
        } else {
            $_SESSION['msg_error'] = "Impossible d'annuler ce rendez-vous (déjà confirmé ou introuvable).";
        }

    } catch (PDOException $e) {
        $_SESSION['msg_error'] = "Erreur technique lors de l'annulation.";
    }
}

// 5. Retour au tableau de bord
header("Location: ../dashboard_patient.php");
exit();