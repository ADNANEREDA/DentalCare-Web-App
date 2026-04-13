<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: auth.php"); 
    exit(); 
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $date = $_POST['date_published'];

    $stmt = $pdo->prepare("INSERT INTO announcements (title, content, category, date_published) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$title, $content, $category, $date])) {
        header("Location: dashboard_admin.php?msg=announcement_added");
        exit();
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/admin.css">
<link rel="stylesheet" href="assets/css/announcement.css"> 

<div class="admin-wrapper section-padding">
    <div class="container">
        <a href="dashboard_admin.php" class="btn-back"><i class="fas fa-arrow-left"></i> Retour au tableau de bord</a>

        <div class="admin-card">
            <div class="card-header">
                <div class="icon-circle"><i class="fas fa-bullhorn"></i></div>
                <h2>Publier une annonce</h2>
                <p>Diffusez une information importante sur la page d'accueil</p>
            </div>

            <form method="POST" class="modern-form">
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Titre de l'annonce</label>
                    <input type="text" name="title" class="form-control" required placeholder="Titre de l'annonce
">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Catégorie</label>
                        <select name="category" class="custom-select">
                            <option value="news">Nouveauté (Bleu)</option>
                            <option value="event">Événement (Rouge)</option>
                            <option value="alert">Information (Orange)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-day"></i> Date de publication</label>
                        <input type="date" name="date_published" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Contenu du message</label>
                    <textarea name="content" class="form-control" rows="5" required placeholder="Décrivez votre annonce ici..."></textarea>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-paper-plane"></i> Diffuser l'annonce
                </button>
                
                <a href="dashboard_admin.php" class="btn-cancel">Annuler</a>
            </form>
        </div>
    </div>
</div>