<?php 
session_start();
include 'config/db.php'; 
include 'includes/header.php'; 

// 1. Vérification de connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php?msg=login_required");
    exit(); 
}

$rdvId = $_GET['id'] ?? null;
$userId = $_SESSION['user_id'];

try {
    // 2. Récupération des infos actuelles du RDV (pour pré-remplir)
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ? AND user_id = ? AND status = 'En attente'");
    $stmt->execute([$rdvId, $userId]);
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$appointment) {
        header("Location: dashboard_patient.php");
        exit();
    }

    // 3. Récupération des listes dynamiques (Services et Docteurs)
    $services = $pdo->query("SELECT * FROM services ORDER BY title ASC")->fetchAll(PDO::FETCH_ASSOC);
    $doctors = $pdo->query("SELECT * FROM doctors ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

// 4. Traitement de la modification (Action du formulaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $update = $pdo->prepare("UPDATE appointments SET 
            fullname = ?, phone = ?, age = ?, sex = ?, 
            service = ?, doctor = ?, app_date = ?, 
            app_time = ?, message = ? 
            WHERE id = ? AND user_id = ?");
        
        $update->execute([
            $_POST['fullname'], $_POST['phone'], $_POST['age'], $_POST['sex'],
            $_POST['service'], $_POST['doctor'], $_POST['app_date'],
            $_POST['app_time'], $_POST['message'], $rdvId, $userId
        ]);

        echo "
    <script>
    Swal.fire({
        title: 'Félicitations !',
        text: 'Votre rendez-vous a été modifié avec succès.',
        icon: 'success',
        confirmButtonColor: '#0284c7',
        confirmButtonText: 'Ok !'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'dashboard_patient.php';
        }
    });
    </script>";
        exit();
    } catch (PDOException $e) {
        $error = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/appointment.css">

<div class="appointment-page">
    <div class="container">
        
        <div class="appointment-hero" style="background: linear-gradient(135deg, #fbc531, #f0932b);">
            <div class="hero-content">
                <h1>Modifier votre <span>Rendez-vous</span></h1>
                <p>Vous pouvez modifier les détails de votre consultation tant qu'elle n'est pas encore confirmée.</p>
            </div>
            <div class="hero-icon">
                <i class="fas fa-edit"></i>
            </div>
        </div>

        <div class="appointment-grid">
            <div class="form-container">
                <form method="POST" class="modern-form">
                    
                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-user"></i> Nom Complet</label>
                            <input type="text" name="fullname" value="<?php echo htmlspecialchars($appointment['fullname']); ?>" required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-phone"></i> Téléphone</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($appointment['phone'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-birthday-cake"></i> Votre Âge</label>
                            <input type="number" name="age" value="<?php echo $appointment['age'] ?? ''; ?>" min="1" max="120" required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-venus-mars"></i> Sexe</label>
                            <select name="sex" required>
                                <option value="Homme" <?php echo ($appointment['sex'] == 'Homme') ? 'selected' : ''; ?>>Homme</option>
                                <option value="Femme" <?php echo ($appointment['sex'] == 'Femme') ? 'selected' : ''; ?>>Femme</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-tooth"></i> Service souhaité</label>
                            <select name="service" required>
                                <?php foreach($services as $s): ?>
                                    <option value="<?php echo $s['title']; ?>" <?php echo ($appointment['service'] == $s['title']) ? 'selected' : ''; ?>>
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
                                    <option value="<?php echo $d['name']; ?>" <?php echo ($appointment['doctor'] == $d['name']) ? 'selected' : ''; ?>>
                                         <?php echo htmlspecialchars($d['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="input-group">
                            <label><i class="fas fa-calendar-day"></i> Date souhaitée</label>
                            <input type="date" name="app_date" value="<?php echo $appointment['app_date']; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="input-group">
                            <label><i class="fas fa-clock"></i> Heure souhaitée</label>
                            <input type="time" name="app_time" value="<?php echo $appointment['app_time']; ?>" required>
                        </div>
                    </div>

                    <div class="input-group full-width">
                        <label><i class="fas fa-comment-medical"></i> Message ou précisions</label>
                        <textarea name="message" rows="4"><?php echo htmlspecialchars($appointment['message'] ?? ''); ?></textarea>
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
    
    <button type="submit" class="btn-gradient" style="width: auto; padding: 12px 30px; border-radius: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 10px;">
        Enregistrer <i class="fas fa-save"></i>
    </button>
    
    <a href="dashboard_patient.php" class="btn-gradient" style="width: auto; background: #636e72; text-decoration: none; padding: 12px 30px; border-radius: 12px; text-align: center; color: white; font-weight: 600; display: flex; align-items: center;">
        Annuler
    </a>

</div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>