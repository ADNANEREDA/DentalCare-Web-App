<?php 
session_start();
include 'includes/header.php'; 

// Sécurité : Uniquement pour l'Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}
?>

<link rel="stylesheet" href="assets/css/add_service.css">

<section class="admin-add-section">
    <div class="container">
        <div class="admin-header">
            <h1><i class="fas fa-plus-circle"></i> Nouveau Service</h1>
            <a href="dashboard_admin.php" class="btn-back">
               <i class="fas fa-arrow-left"></i> Retour au Dashboard
            </a>
        </div>

        <div class="admin-card">
            <form action="actions/process_add_service.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Titre du Service</label>
                    <input type="text" name="title" class="form-control" placeholder="Ex: Blanchiment Laser" required>
                </div>

                <div class="form-group">
                    <label>Image du service (JPG, PNG)</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <small style="color: #64748b;">L'image sera affichée sur la page d'accueil.</small>
                </div>

                <div class="form-row" style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Prix (DHS)</label>
                        <input type="number" name="price" class="form-control" placeholder="Ex: 500" required>
                    </div>

                    <div class="form-group" style="flex: 1;">
                        <label>Badge (Optionnel)</label>
                        <input type="text" name="badge" class="form-control" placeholder="Ex: Populaire, Promo -20%...">
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Description complète du soin..." required></textarea>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-check"></i> Enregistrer le Service
                </button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>