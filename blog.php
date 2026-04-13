<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll();
?>

<link rel="stylesheet" href="assets/css/blog.css">

<div class="page-banner">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h1>Blog Santé & Conseils</h1>
        <p>Votre guide pour une hygiène dentaire au quotidien.</p>
    </div>
</div>

<section class="blog-section">
    <div class="container">
        
        <div class="blog-grid">
            <?php foreach($articles as $art): ?>
            <div class="blog-card">
                <div class="blog-image">
                    <img src="<?php echo htmlspecialchars($art['image']); ?>" alt="Article image">
                    <span class="blog-category">Conseil</span>
                </div>
                <div class="blog-body">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($art['created_at'])); ?></span>
                        <span><i class="far fa-user"></i> <?php echo htmlspecialchars($art['author']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($art['title']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($art['content']), 0, 110); ?>...</p>
                    
                    <a href="<?php echo htmlspecialchars($art['source_url']); ?>" target="_blank" class="btn-read-more">
                        Voir plus sur la source <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>