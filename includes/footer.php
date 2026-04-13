<link rel="stylesheet" href="assets/css/footer.css">

<footer class="main-footer">
    <div class="footer-gradient-border"></div>

    <div class="container">
        <div class="footer-grid">
            
            <div class="footer-col about-col">
                <a href="index.php" class="footer-logo">
                    <img src="assets/img/logo_cabent.png" alt="DentalCare Logo">
                </a>
                <p class="footer-desc">
                    Votre sourire est notre priorité. Une technologie de pointe pour des soins sans douleur et durables.
                </p>
                <div class="social-links">
                    <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Navigation</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="services.php">Nos Services</a></li>
                    <li><a href="doctors.php">Nos Docteurs</a></li>
                    <li><a href="index.php#annonces">Dernières Actus</a></li>
                    <li><a href="auth.php">Mon Espace</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Nous Trouver</h3>
                <ul class="contact-info">
                    <li>
                        <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
                        <span>123 Rue de la Santé,<br>Casablanca, Maroc</span>
                    </li>
                    <li>
                        <div class="icon-circle"><i class="fas fa-phone-alt"></i></div>
                        <span>+212 5 22 00 00 00</span>
                    </li>
                    <li>
                        <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                        <span>contact@dentalcare.ma</span>
                    </li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Horaires</h3>
                <ul class="hours-list">
                    <li>
                        <span class="day">Lun - Ven</span>
                        <span class="time">09h - 19h</span>
                    </li>
                    <li>
                        <span class="day">Samedi</span>
                        <span class="time">09h - 13h</span>
                    </li>
                    <li>
                        <span class="day">Dimanche</span>
                        <span class="closed">Fermé</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> DentalCare Center,Tous droits réservés.</p>
        </div>
    </div>

    <button id="scrollTopBtn" title="Retour en haut">
        <i class="fas fa-arrow-up"></i>
    </button>
</footer>

<script>
    // On récupère le bouton
    let mybutton = document.getElementById("scrollTopBtn");

    // Quand on scrolle de 200px, on affiche le bouton
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
            mybutton.classList.add("show");
        } else {
            mybutton.classList.remove("show");
        }
    }

    // Quand on clique, on remonte en haut en douceur
    mybutton.addEventListener('click', function() {
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
</script>