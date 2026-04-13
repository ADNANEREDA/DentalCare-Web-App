<?php 
include 'config/db.php'; 
include 'includes/header.php'; 


try {
    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY date_published DESC LIMIT 3");
    $annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $annonces = []; 
}
?>

<link rel="stylesheet" href="assets/css/home.css">
<link rel="stylesheet" href="assets/css/admin.css"> 

<section class="hero-section">
    <div class="container hero-container">
        <div class="hero-content">
            <h1 class="hero-title">
                Votre <span class="highlight">Sourire</span>, 
                Notre <span class="highlight">Passion</span>.
            </h1>
            <p class="hero-desc">
                Des soins dentaires d'excellence avec une technologie de pointe. 
                Prenez rendez-vous dès aujourd'hui.
            </p>
            <div class="hero-buttons">
                <a href="doctors.php" class="btn btn-white">Trouver un Docteur</a>
                <a href="services.php" class="btn btn-outline-white">Nos Services</a>
            </div>
        </div>
    </div>

    <div class="dynamic-bar-wrapper">
        <div class="container">
            <div class="dynamic-bar">
                <div class="dynamic-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                
                <div class="dynamic-content">
                    <span id="changing-text">Bienvenue chez DentalCare</span>
                </div>

                <div class="progress-line"></div>
            </div>
        </div>
    </div>
</section>


<section id="about" class="about-section">
    <div class="container">
        <div class="section-header text-center">
            <h4 class="sub-title">Qui Sommes-Nous ?</h4>
            <h2 class="section-title">Des Soins d'Exception pour toute la Famille.</h2>
        </div>

        <div class="about-grid">
            <div class="about-image">
    <div class="about-slider">
        <img src="assets/img/hero_2.jpg" class="active" alt="Clinique vue 1">
        <img src="assets/img/backgrounds//about-2.jpg"  alt="Clinique vue 2">
        <img src="assets/img/backgrounds//about-enfant.jpg"  alt="Clinique vue 3">    
        <img src="assets/img/backgrounds//about_4.jpg" alt="Clinique vue 4">
        <img src="assets/img/about_3.jpg" alt="Clinique vue 5">
        <img src="assets/img/clinique_interieur.jpg"  alt="Clinique vue 6">
        <img src="assets/img/about_2.jpg" alt="Clinique vue 7">
        
        
    </div>
    
    
    <div class="exp-badge">
        <div class="badge-content default-content">
            <span class="num">10</span>
            <span class="txt">Ans d'Expérience</span>
        </div>
        <div class="badge-content hover-content">
            <span class="num">1500+</span> <span class="txt">Sourires Créés</span>
        </div>
    </div>
</div>

            <div class="about-content">
                <p class="section-desc">
                    Chez Dental Care Center, nous croyons qu'une visite chez le dentiste devrait être une expérience positive. 
                    Notre équipe passionnée utilise les dernières technologies pour garantir des soins précis, 
                    rapides et sans douleur.
                </p>
                <ul class="about-features">
                   <li><i class="fas fa-user-md"></i> Équipe médicale hautement qualifiée</li>
                   <li><i class="fas fa-smile-beam"></i> Technologies de pointe pour un confort maximal</li>
                   <li><i class="fas fa-hands-helping"></i> Approche centrée sur le patient</li>

                </ul>
                <a href="appointment.php" class="btn-primary">Prendre Rendez-vous</a>
            </div>
        </div>
    </div>
</section>




<section id="annonces" class="annonces-section">
    <div class="container">
        <div class="section-header text-center" style="margin-bottom: 50px;">
            <h2 class="section-title">ACTUALITÉS & ANNONCES</h2>
            <p class="section-subtitle">Restez informé des dernières nouvelles de votre centre DentalCare.</p>
        </div>

        <div class="annonces-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php if (count($annonces) > 0): ?>
                <?php foreach($annonces as $an): ?>
                <div class="annonce-card">
                    <div class="annonce-badge <?php echo $an['category']; ?>">
                        <?php 
                            if($an['category'] == 'news') echo 'Nouveauté';
                            elseif($an['category'] == 'event') echo 'Événement';
                            else echo 'Information';
                        ?>
                    </div>
                    <div class="annonce-content">
                        <span class="annonce-date">
                            <i class="far fa-calendar-alt"></i> <?php echo date('d/m/Y', strtotime($an['date_published'])); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($an['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($an['content'])); ?></p>
                        <a href="blog.php" class="read-more">En savoir plus <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1 / -1; color: #64748b;">Aucune annonce publiée pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

</body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="assets/js/main.js"></script>

<?php include 'includes/footer.php'; ?>