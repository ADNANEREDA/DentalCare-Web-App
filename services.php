<?php 

include 'config/db.php'; 
include 'includes/header.php'; 

try {
    // On récupère les services depuis la table 'services'
    $stmt = $pdo->query("SELECT * FROM services");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<link rel="stylesheet" href="assets/css/services.css">

<div class="page-banner">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h1>Nos Services</h1>
        <p>Une expertise dentaire au service de votre confort.</p>
    </div>
</div>

<section id="services" class="services-section">
    <div class="container">
        
        <div class="services-grid">
            <?php foreach($services as $service): ?>
            <div class="shop-card">
                <div class="card-image">
                    <?php if(!empty($service['badge'])): ?>
                        <span class="badge"><?php echo htmlspecialchars($service['badge']); ?></span>
                    <?php endif; ?>
                    <img src="assets/img/<?php echo $service['image']; ?>" alt="Service">
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                    <div class="card-footer">
                        <a href="appointment.php?service=<?php echo urlencode($service['title']); ?>" class="btn-book">Prendre RDV</a>
                        <a href="service-details.php?id=<?php echo $service['id']; ?>" class="btn-more">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>