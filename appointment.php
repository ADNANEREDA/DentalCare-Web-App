<?php 
session_start();
include 'config/db.php'; 
include 'includes/header.php'; 

try {
    // Récupération des services
    $stmtServices = $pdo->query("SELECT * FROM services ORDER BY title ASC");
    $services = $stmtServices->fetchAll(PDO::FETCH_ASSOC);

    // Récupération des docteurs
    $stmtDocs = $pdo->query("SELECT * FROM doctors ORDER BY name ASC");
    $doctors = $stmtDocs->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

$selectedService = isset($_GET['service']) ? $_GET['service'] : '';
?>

<?php
// Vérification de connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?msg=login_required");
    exit(); 
}
?>

<?php if(isset($_GET['success'])): ?>
    <div class="container" style="margin-top: 20px;">
        <div class="alert-success-premium">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-text">
                <strong>Félicitations !</strong>
                <p>Votre demande de rendez-vous a été envoyée. Notre équipe vous contactera par téléphone pour confirmer l'heure exacte.</p>
            </div>
            <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
    </div>
<?php endif; ?>

<?php if(isset($_GET['error']) && $_GET['error'] == 'taken'): ?>
    <div class="container" style="margin-top: 20px;">
        <div class="alert-success-premium" style="border-left-color: #ef4444; box-shadow: 0 10px 25px rgba(239, 68, 68, 0.1);">
            <div class="alert-icon" style="color: #ef4444;"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="alert-text">
                <strong style="color: #7f1d1d;">Créneau indisponible</strong>
                <p style="color: #991b1b;">Désolé, ce docteur a déjà un rendez-vous à cette heure-là. Veuillez choisir un autre horaire ou un autre docteur.</p>
            </div>
            <button class="close-alert" onclick="this.parentElement.style.display='none';" style="color: #f87171;">&times;</button>
        </div>
    </div>
<?php endif; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/appointment.css">

<div class="appointment-page">
    <div class="container">
        
        <div class="appointment-hero">
            <div class="hero-content">
                <h1>Réservez votre <span>Sourire</span></h1>
                <p>Planifiez votre consultation en moins de 2 minutes. Notre équipe vous contactera pour confirmer l'horaire exact.</p>
            </div>
            <div class="hero-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>

        <div class="appointment-grid">
            <div class="form-container">
                <form action="actions/process_appointment.php" method="POST" class="modern-form">
                    
                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-user"></i> Nom Complet</label>
                            <input type="text" name="fullname" value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>"  required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-phone"></i> Téléphone</label>
                            <input type="tel" name="phone"  required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-birthday-cake"></i> Votre Âge</label>
                            <input type="number" name="age" min="1" max="120" required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-venus-mars"></i> Sexe</label>
                            <select name="sex" required>
                                <option value="" disabled selected>Choisir...</option>
                                <option value="Homme">Homme</option>
                                <option value="Femme">Femme</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-tooth"></i> Service souhaité</label>
                            <select name="service" required>
                                <option value="">Choisir un soin...</option>
                                <?php foreach($services as $s): ?>
                                    <option value="<?php echo htmlspecialchars($s['title']); ?>" <?php echo ($selectedService == $s['title']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-user-md"></i> Docteur préféré</label>
                            <select name="doctor">
                                <option value="any">Peu importe</option>
                                <?php foreach($doctors as $d): ?>
                                    <option value="<?php echo htmlspecialchars($d['name']); ?>">
                                         <?php echo htmlspecialchars($d['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-calendar-day"></i> Date souhaitée</label>
                            <input type="date" name="app_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-clock"></i> Heure souhaitée</label>
                            <input type="time" name="app_time" required>
                        </div>
                    </div>

                    <div class="input-group full-width">
                        <label><i class="fas fa-comment-medical"></i> Message ou précisions</label>
                        <textarea name="message" rows="4" placeholder="Décrivez votre besoin ou vos symptômes..."></textarea>
                    </div>

                    <button type="submit" class="btn-gradient">
                        Confirmer mon rendez-vous <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

            <aside class="appointment-sidebar">
                <div class="info-box dark-card">
                    <h3>Une Question ?</h3>
                    <p>Besoin d'une assistance immédiate ?</p>
                    <div class="contact-item">
                        <div class="c-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="c-text">
                            <span>Urgence 24/7</span>
                            <strong>+212 5 22 00 00 00</strong>
                        </div>
                    </div>
                </div>

                <div class="info-box border-card">
                    <h4><i class="fas fa-clock"></i> Nos Horaires</h4>
                    <ul>
                        <li><span>Lun - Ven</span> <strong>09h - 19h</strong></li>
                        <li><span>Samedi</span> <strong>09h - 13h</strong></li>
                        <li class="closed"><span>Dimanche</span> <strong>Urgences uniquement</strong></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>