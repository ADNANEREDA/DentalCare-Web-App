<?php
session_start();

// SÉCURITÉ : Accès Admin uniquement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

// 1. FORCE LE FUSEAU HORAIRE pour que PHP et SQL soient d'accord

date_default_timezone_set('Africa/Casablanca'); 

include 'config/db.php'; 
include 'includes/header.php'; 

$toValidate = 0; $revenueEstimed = 0; $totalDocs = 0; $totalUsers = 0; $revenueRealMonth = 0;
$appointments = []; $activities = [];

try {
    // 1. À Valider
    $toValidate = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'En attente'")->fetchColumn();

    // 2. Revenus Estimés (Confirmés)
    $revenueEstimed = $pdo->query("SELECT SUM(s.price) FROM appointments a 
                                   JOIN services s ON a.service = s.title 
                                   WHERE a.status = 'Confirmé'")->fetchColumn() ?: 0;

    // 3. SOLUTION REVENUS RÉELS (MOIS) : Calculé sur 'Terminé' + Mois Actuel
    // 3. REVENUS RÉELS (MOIS) : Correction pour accepter tous les services
// TEST : Somme de TOUS les terminés sans limite de date
$revenueRealMonth = $pdo->query("SELECT SUM(s.price) 
                                 FROM appointments a 
                                 JOIN services s ON TRIM(LOWER(a.service)) = TRIM(LOWER(s.title)) 
                                 WHERE a.status = 'Terminé'")->fetchColumn() ?: 0;

                                 
    // 4. Spécialistes
    $totalDocs = $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();

    // 5. Inscrits (Patients)
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'patient'")->fetchColumn();

    
    
    // 6. Données du Tableau
    $appointments = $pdo->query("SELECT * FROM appointments ORDER BY created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
    $activities = $pdo->query("SELECT * FROM admin_activities ORDER BY created_at DESC LIMIT 6")->fetchAll();

} catch (PDOException $e) {
    error_log("Erreur Dashboard : " . $e->getMessage());
}
?>

<link rel="stylesheet" href="assets/css/admin_dash.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="assets/img/logo_cabent.png" alt="Logo" class="admin-logo-img">
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard_admin.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="#appointments-section"><i class="fas fa-calendar-check"></i> Rendez-vous</a>
            <a href="add_announcement.php"><i class="fas fa-bullhorn"></i> Ajouter announce</a>
            <a href="add_doctor.php"><i class="fas fa-user-md"></i> Ajouter docteurs</a>
            <a href="add_service.php"><i class="fas fa-concierge-bell"></i> Ajouter services</a>
             <a href="add_article.php"><i class="fas fa-pen-nib"></i> Ajouter Article</a>
            <a href="manage_users.php"><i class="fas fa-users"></i> Utilisateurs</a>
            <a href="actions/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <div class="page-title">
                <h1>Tableau de Bord</h1>
                <p>Gestion globale du cabinet 🦷</p>
            </div>
            <div class="admin-profile">
                <div class="profile-info"><strong>Administration</strong></div>
                <img src="assets/img/logo_cabent.png" alt="Avatar">
            </div>
        </header>

        <div class="dashboard-body">

            <?php if(isset($_GET['msg'])): ?>
                <div class="alert-msg">
                    <?php 
                        if($_GET['msg'] == 'confirmed') echo "✅ Le rendez-vous a été marqué comme <strong>Confirmé</strong> !";
                        if($_GET['msg'] == 'deleted') echo "🗑️ Le rendez-vous a été <strong>Supprimé</strong> avec succès.";
                    ?>
                </div>
            <?php endif; ?>

            <div class="stats-grid-modern">
                <div class="stat-card-m">
                    <div class="s-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="s-data"><span class="s-label">À Valider</span><h3 class="s-value"><?php echo $toValidate; ?></h3></div>
                </div>

                <div class="stat-card-m">
                    <div class="s-icon green"><i class="fas fa-hand-holding-usd"></i></div>
                    <div class="s-data"><span class="s-label">Revenus Estimés <h5>(RDV confirme)</h5></span><h3 class="s-value"><?php echo number_format($revenueEstimed, 2); ?> DH</h3></div>
                </div>

                <div class="stat-card-m">
                    <div class="s-icon blue-light"><i class="fas fa-cash-register"></i></div>
                    <div class="s-data"><span class="s-label">Revenus Réels <h5>(Soins Terminé)</h5> </span><h3 class="s-value"><?php echo number_format($revenueRealMonth, 2); ?> DH</h3></div>
                </div>

                <div class="stat-card-m">
                    <div class="s-icon cyan"><i class="fas fa-user-md"></i></div>
                    <div class="s-data"><span class="s-label">Spécialistes</span><h3 class="s-value"><?php echo $totalDocs; ?></h3></div>
                </div>

                <div class="stat-card-m">
                    <div class="s-icon purple"><i class="fas fa-users"></i></div>
                    <div class="s-data"><span class="s-label">Inscrits</span><h3 class="s-value"><?php echo $totalUsers; ?></h3></div>
                </div>
            </div>

            <div class="dashboard-main-grid">
                <div class="table-container-modern">
              <div class="table-header-m " id="appointments-section"><h3> <i class="fa-solid fa-file-circle-plus"></i>  Dernières Demandes</h3>
                   <a href="manage_appointments.php" class="btn-view-all">Voir tout</a></div>
                    <div class="table-responsive">
                        <table>
    <thead>
        <tr>
            <th>Patient</th>
            <th>Service</th>
            <th>Statut</th>
             <th>Heure</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($appointments as $app): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($app['fullname']); ?></strong></td>
            <td><?php echo ucfirst($app['service']); ?></td>
            
            <td>
                <?php if($app['status'] == 'En attente'): ?>
                    <span class="badge badge-warning">En attente</span>
                <?php elseif($app['status'] == 'Confirmé'): ?>
                    <span class="badge badge-success"> Confirmé</span>
                <?php else: ?>
                    <span class="badge badge-info"><?php echo $app['status']; ?></span>
                <?php endif; ?>
            </td>

            <td><?php echo $app['app_time']; ?></td>
            <td class="action-btns">
               
              <a href="actions/update_status.php?id=<?php echo $app['id']; ?>" class="btn-s btn-check"><i class="fas fa-check"></i></a>
              <a href="delete_appointment.php?id=<?php echo $app['id']; ?>" class="btn-s btn-del"><i class="fas fa-trash"></i></a>
                                    
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
                    </div>
                </div>

                <aside class="activity-widget">
                    <h3><i class="fas fa-bolt"></i> Activité Récente</h3>
                    <div class="activity-list">
                        <?php foreach($activities as $act): ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo $act['color']; ?>"><i class="fas <?php echo $act['icon']; ?>"></i></div>
                            <div class="activity-info"><p><?php echo htmlspecialchars($act['msg']); ?></p><span><?php echo date('H:i', strtotime($act['created_at'])); ?></span></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</div>