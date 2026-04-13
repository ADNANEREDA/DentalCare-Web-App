<?php 
session_start();
include 'includes/header.php'; 


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}
?>

<link rel="stylesheet" href="assets/css/admin.css">

<section class="admin-wrapper section-padding">
    <div class="container">
        <div class="admin-header" style="text-align: center; margin-bottom: 40px;">
            <h1><i class="fas fa-edit"></i> Publier un Nouvel Article</h1>
            <a href="dashboard_admin.php" class="btn-pro" style="background: #64748b; font-size: 0.8rem; padding: 8px 15px;">
                <i class="fas fa-arrow-left"></i> Retour Dashboard
            </a>
        </div>

        <div class="admin-card" style="max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <form action="actions/process_add_article.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Titre de l'article</label>
                    <input type="text" name="title" class="form-control" placeholder="Ex: Les bienfaits du détartrage" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Auteur / Source</label>
                        <input type="text" name="author" class="form-control" placeholder="Ex: Santé Magazine" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                    </div>
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Lien de la source (URL)</label>
                        <input type="url" name="source_url" class="form-control" placeholder="https://..." required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Contenu (Résumé)</label>
                    <textarea name="content" class="form-control" rows="5" placeholder="Écrivez un court résumé de l'article..." required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Image d'illustration</label>
                    <input type="file" name="article_image" class="form-control" required style="width: 100%; padding: 10px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px;">
                </div>

                <button type="submit" class="btn-save" style="width: 100%; background: #00d2d3; color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;">
                    <i class="fas fa-paper-plane"></i> Publier l'article sur le Blog
                </button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>