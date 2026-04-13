<?php
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

include 'config/db.php'; 
include 'includes/header.php'; 


try {
    $doctors = $pdo->query("SELECT * FROM doctors ORDER BY name ASC")->fetchAll();
    $services = $pdo->query("SELECT * FROM services ORDER BY title ASC")->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$whereClauses = [];
$params = [];

if (!empty($_GET['doctor']) && $_GET['doctor'] !== 'all') {
    $whereClauses[] = "doctor = :doctor";
    $params[':doctor'] = $_GET['doctor'];
}

if (!empty($_GET['service']) && $_GET['service'] !== 'all') {
    $whereClauses[] = "service = :service";
    $params[':service'] = $_GET['service'];
}

if (!empty($_GET['status']) && $_GET['status'] !== 'all') {
    $whereClauses[] = "status = :status";
    $params[':status'] = $_GET['status'];
}

if (!empty($_GET['sex']) && $_GET['sex'] !== 'all') {
    $whereClauses[] = "sex = :sex";
    $params[':sex'] = $_GET['sex'];
}

$sql = "SELECT * FROM appointments";

if (count($whereClauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

$sql .= " ORDER BY created_at DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}

$f_doctor  = $_GET['doctor'] ?? 'all';
$f_service = $_GET['service'] ?? 'all';
$f_status  = $_GET['status'] ?? 'all';
$f_sex     = $_GET['sex'] ?? 'all';

?>

<link rel="stylesheet" href="assets/css/manage_appointment.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="manage-layout">
    
    <div class="page-header">
        <div class="header-content">
            <a href="dashboard_admin.php" class="btn-back"><i class="fas fa-arrow-left"></i> Retour au Dashboard</a>
            <h1>Gestion des Rendez-vous</h1>
            <p>Visualisez, filtrez et gérez l'ensemble des consultations.</p>
        </div>
        <div class="header-stats">
            <div class="mini-stat">
                <span>Total</span>
                <strong><?php echo count($appointments); ?></strong>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <form method="GET" action="manage_appointments.php" class="filter-form">
            
            <div class="filter-group">
                <label><i class="fas fa-user-md"></i> Docteur</label>
                <select name="doctor">
                    <option value="all">Tous les docteurs</option>
                    <?php foreach($doctors as $d): ?>
                        <option value="<?php echo htmlspecialchars($d['name']); ?>" <?php echo $f_doctor == $d['name'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($d['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-tooth"></i> Service</label>
                <select name="service">
                    <option value="all">Tous les services</option>
                    <?php foreach($services as $s): ?>
                        <option value="<?php echo htmlspecialchars($s['title']); ?>" <?php echo $f_service == $s['title'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($s['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-info-circle"></i> Statut</label>
                <select name="status">
                    <option value="all" <?php echo $f_status == 'all' ? 'selected' : ''; ?>>Tous les statuts</option>
                    <option value="En attente" <?php echo $f_status == 'En attente' ? 'selected' : ''; ?>>En attente</option>
                    <option value="Confirmé" <?php echo $f_status == 'Confirmé' ? 'selected' : ''; ?>>Confirmé</option>
                    <option value="Terminé" <?php echo $f_status == 'Terminé' ? 'selected' : ''; ?>>Terminé</option>
                    <option value="Annulé" <?php echo $f_status == 'Annulé' ? 'selected' : ''; ?>>Annulé</option>
                </select>
            </div>

            <div class="filter-group">
                <label><i class="fas fa-venus-mars"></i> Sexe</label>
                <select name="sex">
                    <option value="all" <?php echo $f_sex == 'all' ? 'selected' : ''; ?>>Tous</option>
                    <option value="Homme" <?php echo $f_sex == 'Homme' ? 'selected' : ''; ?>>Homme</option>
                    <option value="Femme" <?php echo $f_sex == 'Femme' ? 'selected' : ''; ?>>Femme</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Filtrer</button>
                <a href="manage_appointments.php" class="btn-reset"><i class="fas fa-undo"></i> Reset</a>
            </div>
        </form>
    </div>

    <div class="table-wrapper">
        <?php if(count($appointments) > 0): ?>
            <table class="full-table">
                <thead>
                    <tr>
                        <th>Date & Heure</th>
                        <th>Patient</th>
                        <th>Détails</th>
                        <th>Contact</th>
                        <th>Consultation</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($appointments as $app): ?>
                    <tr>
                        <td>
                            <div class="dt-box">
                                <strong><?php echo date('d/m/Y', strtotime($app['app_date'])); ?></strong>
                                <span><?php echo $app['app_time']; ?></span>
                            </div>
                        </td>

                        <td>
                            <div class="pat-box">
                                <strong><?php echo htmlspecialchars($app['fullname']); ?></strong>
                            </div>
                        </td>

                        <td>
                            <?php if(!empty($app['age'])): ?>
                                <span class="meta-tag"><?php echo htmlspecialchars($app['age']); ?> ans</span>
                            <?php endif; ?>
                            
                            <?php if(!empty($app['sex'])): ?>
                                <span class="meta-tag <?php echo strtolower($app['sex']) == 'femme' ? 'pink' : 'blue'; ?>">
                                    <?php echo htmlspecialchars($app['sex']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <?php if(empty($app['age']) && empty($app['sex'])) echo '<span class="no-data">-</span>'; ?>
                        </td>

                        <td>
                            <a href="tel:<?php echo htmlspecialchars($app['phone']); ?>" class="phone-link">
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($app['phone']); ?>
                            </a>
                        </td>

                        <td>
                            <div class="consult-box">
                                <span class="service-badge"><?php echo htmlspecialchars($app['service']); ?></span>
                                <small><?php echo htmlspecialchars($app['doctor']); ?></small>
                            </div>
                        </td>

                        <td>
                            <?php 
                                $badgeClass = 'badge-info';
                                if($app['status'] == 'En attente') $badgeClass = 'badge-warning';
                                if($app['status'] == 'Confirmé') $badgeClass = 'badge-success';
                                if($app['status'] == 'Terminé') $badgeClass = 'badge-done';
                                if($app['status'] == 'Annulé') $badgeClass = 'badge-urgent';
                            ?>
                            <span class="badge <?php echo $badgeClass; ?>"><?php echo $app['status']; ?></span>
                        </td>

                        <td>
                            <div class="action-flex">
                                <a href="actions/update_status.php?id=<?php echo $app['id']; ?>&status=Confirmé" class="btn-icon btn-ok" title="Confirmer"><i class="fas fa-check"></i></a>
                                <a href="actions/update_status.php?id=<?php echo $app['id']; ?>&status=Terminé" class="btn-icon btn-finish" title="Terminer"><i class="fas fa-flag-checkered"></i></a>
                                <a href="delete_appointment.php?id=<?php echo $app['id']; ?>" class="btn-icon btn-del" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?');"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-result">
                <i class="fas fa-search"></i>
                <h3>Aucun résultat</h3>
                <p>Aucun rendez-vous ne correspond à vos filtres.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>