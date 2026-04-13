<?php
include 'config/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: services.php");
    exit();
}

try {
    
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();

    if (!$service) {
        echo "<div class='container section-padding'><h3>Service introuvable.</h3></div>";
        include 'includes/footer.php';
        exit();
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<link rel="stylesheet" href="assets/css/service-details.css">

<div class="service-detail-page section-padding">
    <div class="container">
        <a href="services.php" class="back-link"><i class="fas fa-chevron-left"></i> Retour aux services</a>
        
        <div class="detail-grid">
            <div class="detail-image">
                <img src="assets/img/<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>">
            </div>
            
            <div class="detail-content">
                <span class="category-tag">Soins Dentaires</span>
                <h1><?php echo htmlspecialchars($service['title']); ?></h1>
                <p class="description"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                
                <div class="service-info-cards">
                    <div class="info-card">
                        <i class="fas fa-clock"></i>
                        <span>Durée estimée</span>
                        <strong>45 - 60 min</strong>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-tag"></i>
                        <span>Tarif indicatif</span>
                        <strong>À partir de <?php echo $service['price']; ?> DH</strong>
                    </div>
                </div>

                <a href="appointment.php?service=<?php echo urlencode($service['title']); ?>" class="btn-primary">
                    Prendre rendez-vous pour ce soin
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>