<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentalCare Project</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header class="main-header">
    <nav class="navbar container">
        
        <div class="header-left">
            <a href="index.php" class="logo-img-wrapper">
                <img src="assets/img/logo_cabent.png" alt="Logo Cabinet" class="custom-logo">
            </a>
        </div>

        <div class="hamburger-menu" id="hamburgerBtn">
            <i class="fas fa-bars"></i>
        </div>

        <div class="nav-menu-wrapper" id="navMenu">
            
            <div class="menu-app-header mobile-only">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="menu-profile-info">
                        <div class="menu-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="menu-user-details">
                            <h3><?php echo htmlspecialchars(trim($_SESSION['name'])); ?></h3>
                            <span><?php echo ucfirst($_SESSION['role']); ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="menu-guest-info">
                        <img src="assets/img/favicon.png" alt="Logo DentalCare" class="menu-big-icon" style="width: 100px; height: 100px; object-fit: contain; display: block; margin: 0 auto -25px auto;">
                        <h3>Bienvenue !</h3>
                        <span>DentalCare Center</span>
                    </div>
                <?php endif; ?>
            </div>

            <ul class="nav-links">
                <li><a href="index.php"></i> Accueil</a></li>
                <li><a href="doctors.php"> Docteurs</a></li>
                <li><a href="services.php"></i> Nos Services</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="index.php#about"> À Propos</a></li>
            </ul>

            <div class="header-right menu-actions">
                <?php if(isset($_SESSION['user_id'])): ?>
                    
                    <a href="dashboard_<?php echo $_SESSION['role']; ?>.php" class="btn-profile btn-menu-primary">
                        <i class="fas fa-user-circle"></i> 
                        Mon espace 
                    </a>


                    <a href="actions/logout.php" class="logout-icon btn-menu-danger" title="Se déconnecter">
                        <i class="fas fa-sign-out-alt"></i> <span class="mobile-only-text">Déconnexion</span>
                    </a>

                <?php else: ?>
                    
                    <a href="auth.php" class="btn-login btn-menu-primary">Connexion</a>
                    <a href="auth.php?mode=register" class="btn-outline btn-menu-secondary mobile-only">S'inscrire</a>
                    
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<script src="assets/js/script.js" defer></script>
<main>