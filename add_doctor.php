<?php 
session_start();
include 'includes/header.php'; 
?>
<link rel="stylesheet" href="assets/css/add_doctor.css">

<section class="admin-add-section">
    <div class="container">
        <div class="admin-header">
            <h1><i class="fas fa-user-plus"></i> Ajouter un Spécialiste</h1>
            <a href="dashboard_admin.php" class="btn-back">
               <i class="fas fa-arrow-left"></i> Retour au Dashboard
            </a>
        </div>

        <div class="admin-card">
            <form action="actions/process_add_doctor.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nom complet du Docteur</label>
                    <input type="text" name="name" class="form-control" placeholder="Ex: Dr. Sarah Benali" required>
                </div>

                <div class="form-group">
                    <label>Spécialité</label>
                    <select name="specialty" class="form-control">
                        <option value="Chirurgien Dentiste">Chirurgien Dentiste</option>
                        <option value="Orthodontiste">Orthodontiste</option>
                        <option value="Pédodontiste">Pédodontiste</option>
                        <option value="Dentiste Esthétique">Dentiste Esthétique</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description / Bio</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Bref résumé de l'expérience..."></textarea>
                </div>

                <div class="form-group">
                    <label>Photo de profil</label>
                    <input type="file" name="doc_image" class="form-control" style="padding: 8px;" required>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-check-circle"></i> Enregistrer le profil
                </button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>