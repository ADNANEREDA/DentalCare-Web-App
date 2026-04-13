<?php 
session_start();
include 'config/db.php';
include 'includes/header.php'; 

// Sécurité : Uniquement l'admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$sql = "SELECT * FROM users";
$params = [];

if ($role_filter != '') {
    $sql .= " WHERE role = :role";
    $params[':role'] = $role_filter;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<link rel="stylesheet" href="assets/css/manage_users.css">

<div class="container section-padding">

    <div class="alert-container">
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'user_deleted'): ?>
            <div class="alert-modern alert-success">
                <i class="fas fa-check-circle"></i> 
                L'utilisateur a été supprimé avec succès !
                <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error']) && $_GET['error'] == 'self_delete'): ?>
            <div class="alert-modern alert-error">
                <i class="fas fa-exclamation-triangle"></i> 
                Erreur : Vous ne pouvez pas supprimer votre propre compte !
            </div>
        <?php endif; ?>
    </div>

    <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1><i class="fas fa-users-cog"></i> Gestion des Comptes</h1>
        
        <form method="GET" action="manage_users.php" class="filter-form">
            <select name="role" onchange="this.form.submit()">
                <option value="">Tous les rôles</option>
                <option value="admin" <?php if($role_filter == 'admin') echo 'selected'; ?>>Administrateurs</option>
                <option value="doctor" <?php if($role_filter == 'doctor') echo 'selected'; ?>>Docteurs</option>
                <option value="patient" <?php if($role_filter == 'patient') echo 'selected'; ?>>Patients</option>
            </select>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom d'utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date d'inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <span class="badge <?php echo ($user['role'] == 'admin') ? 'badge-red' : 'badge-blue'; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                    <td class="action-btns">
                        <a href="actions/delete_user.php?id=<?php echo $user['id']; ?>" class="btn-del" onclick="return confirm('Supprimer définitivement ce compte ?')">
                            <i class="fas fa-user-minus"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>