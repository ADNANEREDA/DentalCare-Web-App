<?php 
include 'config/db.php'; 
include 'includes/header.php'; 
?>
<link rel="stylesheet" href="assets/css/doctors.css">
<link rel="stylesheet" href="assets/css/footer.css">

<section class="page-header">
    <div class="container">
        <h1>Nos Spécialistes</h1>
        <p>Une équipe d'experts dévoués à votre santé bucco-dentaire et à votre confort.</p>
    </div>
</section>

<section class="doctors-section">
    <div class="container">
        <div class="doctors-grid">
            <?php
           
            $stmt = $pdo->query("SELECT * FROM doctors");
            $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($doctors as $doc): 
            ?>
            <div class="doctor-card">
                <div class="doc-image">
                    <img src="<?php echo htmlspecialchars($doc['image']); ?>" alt="<?php echo htmlspecialchars($doc['name']); ?>">
                    
                    <div class="doc-socials">
                        <?php if(!empty($doc['linkedin'])): ?>
                            <a href="<?php echo $doc['linkedin']; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        
                        <?php if(!empty($doc['facebook'])): ?>
                            <a href="<?php echo $doc['facebook']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        
                        <?php if(!empty($doc['instagram'])): ?>
                            <a href="<?php echo $doc['instagram']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="doc-info">
                    <h3><?php echo htmlspecialchars($doc['name']); ?></h3>
                    <span class="specialty"><?php echo htmlspecialchars($doc['specialty']); ?></span>
                    <p><?php echo htmlspecialchars($doc['description'] ?? 'Expert dévoué à votre santé dentaire.'); ?></p>
                    <a href="appointment.php" class="btn-book-doc">Prendre RDV</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>