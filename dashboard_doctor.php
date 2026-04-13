<?php
session_start();
include 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: auth.php");
    exit();
}

$userId = $_SESSION['user_id'];
$doctorName = $_SESSION['name'];

try {

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor = ? AND status = 'En attente'");
    $stmt->execute([$doctorName]);
    $pendingCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor = ? AND status = 'Terminé'");
    $stmt->execute([$doctorName]);
    $doneCount = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE doctor = ? ORDER BY app_date ASC");
    $stmt->execute([$doctorName]);
    $myAppointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/doctor_dash.css">

<div class="doctor-dashboard section-padding">
    <div class="container">
        <div class="doc-hero">
            <div class="hero-content">
                <div class="badge-status">Espace médecin</div>
                <h1>Bienvenue, <span><?php echo htmlspecialchars($doctorName); ?></span></h1>
                <p>Gérez vos patients et validez vos actes médicaux terminés.</p>
            </div>
            <div class="hero-icon"><i class="fas fa-user-md"></i></div>
        </div>

        <div class="doc-stats-grid">
            <div class="stat-card">
                <div class="icon-box blue"><i class="fas fa-clipboard-list"></i></div>
                <div class="stat-info">
                    <h3><?php echo count($myAppointments); ?></h3>
                    <p>Total Planning</p>
                </div>
            </div>
            
            <div class="stat-card urgent">
                <div class="icon-box orange"><i class="fas fa-bell"></i></div>
                <div class="stat-info">
                    <h3><?php echo $pendingCount; ?></h3>
                    <p>En attente</p>
                </div>
            </div>

            <div class="stat-card done">
                <div class="icon-box green"><i class="fas fa-check-double"></i></div>
                <div class="stat-info">
                    <h3><?php echo $doneCount; ?></h3>
                    <p>Soins Terminés</p>
                </div>
            </div>
        </div>

        <div class="schedule-section">
            <div class="section-header">
                <h3><i class="fas fa-user-clock"></i> Planning des rendez-vous</h3>
            </div>

            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Service</th>
                            <th>Date & Heure</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($myAppointments)): ?>
                            <tr><td colspan="5" class="empty-msg">Aucun rendez-vous trouvé.</td></tr>
                        <?php else: foreach($myAppointments as $app): ?>
                        <tr>
                            <td data-label="Patient">
                                <div class="patient-cell">
                                    <div class="avatar-circle"><?php echo strtoupper(substr($app['fullname'], 0, 1)); ?></div>
                                    <strong><?php echo htmlspecialchars($app['fullname']); ?></strong>
                                </div>
                            </td>

                            <td data-label="Service">
                                <span class="service-label"><?php echo htmlspecialchars($app['service']); ?></span>
                            </td>

                            <td data-label="Date & Heure">
                                <div class="time-cell">
                                    <span class="date"><i class="far fa-calendar"></i> <?php echo date('d/m/Y', strtotime($app['app_date'])); ?></span>
                                    <span class="hour"><?php echo $app['app_time']; ?></span>
                                </div>
                            </td>

                            <td data-label="Statut">
                                <span class="status-pill <?php echo strtolower($app['status'] == 'Confirmé' ? 'confirmed' : ($app['status'] == 'Terminé' ? 'done' : 'pending')); ?>">
                                    <?php echo $app['status']; ?>
                                </span>
                            </td>

                            <td data-label="Actions">
                                <div class="action-buttons-group">
                                    <?php if($app['status'] == 'Confirmé'): ?>
                                        <a href="actions/update_status.php?id=<?php echo $app['id']; ?>&status=Terminé" class="btn-action done" title="Marquer comme Terminé">
                                            <i class="fas fa-check"></i> Terminé
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="delete_appointment.php?id=<?php echo $app['id']; ?>" class="btn-action delete" onclick="return confirm('Supprimer ce dossier ?')" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
