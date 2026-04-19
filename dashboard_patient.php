<?php
session_start();
include 'config/db.php';
include 'includes/header.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header("Location: auth.php");
    exit();
}

// On utilise l'ID unique de l'utilisateur
$userId = $_SESSION['user_id']; 

try {
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY app_date DESC");
    $stmt->execute([$userId]);
    $myHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/patient_dash.css">

<style>
    .status-done {
        background-color: #e0f2fe; /* Bleu très clair */
        color: #0284c7;           /* Bleu foncé */
        border: 1px solid #bae6fd;
    }
</style>

<div class="patient-dashboard section-padding">
    <div class="container">
        <div class="welcome-card">
            <div class="welcome-text">
                <h1>Bonjour 👋, <span><?php echo htmlspecialchars($_SESSION['name']); ?></span> !</h1>
                <p>Heureux de vous revoir. Retrouvez ici le suivi de vos soins et vos prochains rendez-vous.</p>
                <a href="appointment.php" class="btn-new"><i class="fas fa-plus"></i> Prendre un nouveau rendez-vous</a>
            </div>
            <div class="welcome-img">
                <img src="assets/img/patient_dash.png" alt="Health">
            </div>
        </div>

        <div class="history-section">
            <div class="section-header">
                <h3><i class="fas fa-calendar-alt"></i> Mes Rendez-vous</h3>
                <span class="count-badge"><?php echo count($myHistory); ?> Soins</span>
            </div>
            
            <?php if(empty($myHistory)): ?>
                <div class="empty-state-card">
                    <div class="empty-icon"><i class="fas fa-calendar-day"></i></div>
                    <h4>Aucun rendez-vous planifié</h4>
                    <p>Vous n'avez pas encore de rendez-vous enregistré dans notre cabinet.</p>
                    <a href="appointment.php" class="btn-primary">Réserver ma première consultation</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Spécialiste</th>
                                <th>Type de soin</th>
                                <th>Date & Heure</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($myHistory as $row): ?>
                            <tr>
                                <td data-label="Patient">
                                    <strong><?php echo htmlspecialchars($row['fullname']); ?></strong>
                                </td>
                                
                                <td data-label="Spécialiste">
                                    <div class="doc-info">
                                        <span><?php echo ucfirst($row['doctor']); ?></span>
                                    </div>
                                </td>
                                
                                <td data-label="Type de Soin">
                                    <span class="service-tag"><?php echo ucfirst($row['service']); ?></span>
                                </td>
                                
                                <td data-label="Date & Heure">
                                    <div class="date-box">
                                        <strong><?php echo date('d M Y', strtotime($row['app_date'])); ?></strong>
                                        <small><i class="far fa-clock"></i> <?php echo $row['app_time']; ?></small>
                                    </div>
                                </td>
                                
                                <td data-label="Statut">
                                    <?php 
                                        
                                        $statusClass = 'status-pending'; 
                                        $icon = 'fa-clock';
                                        
                                        if ($row['status'] == 'Confirmé') {
                                            $statusClass = 'status-confirmed';
                                            $icon = 'fa-check-circle';
                                        } elseif ($row['status'] == 'Terminé') {
                                            $statusClass = 'status-done'; 
                                            $icon = 'fa-flag-checkered';  
                                        } elseif ($row['status'] == 'Annulé') {
                                            $statusClass = 'status-cancelled'; 
                                            $icon = 'fa-times-circle';
                                        }
                                    ?>
                                    <span class="status-pill <?php echo $statusClass; ?>">
                                        <i class="fas <?php echo $icon; ?>"></i> <?php echo $row['status']; ?>
                                    </span>
                                </td>

                                <td data-label="Actions">
                                <?php if(strtolower($row['status']) == 'en attente'): ?>
                              <div class="actions-container">
                            <a href="edit_appointment.php?id=<?php echo $row['id']; ?>"class="btn-action btn-edit">
                           <i class="fas fa-edit"></i> Modifier </a>
        
        <form action="actions/cancel_rdv.php" method="POST"
              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?');"
              style="margin: 0;">
              
            <input type="hidden" name="rdv_id" value="<?php echo $row['id']; ?>">
            
            <button type="submit" class="btn-action btn-cancel">
                <i class="fas fa-times"></i> Annuler
            </button>
        </form>

    </div>
  <?php else: ?>
    <span class="locked-text">
        <i class="fas fa-lock"></i> Verrouillé
    </span>
 <?php endif; ?>
</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>