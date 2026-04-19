<?php
session_start();
require 'config/db.php';

$error = "";
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['password'] === $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'admin') {
                header("Location: dashboard_admin.php");
            } elseif ($user['role'] === 'doctor') {
                header("Location: dashboard_doctor.php");
            } else {
                header("Location: dashboard_patient.php");
            }
            exit();
        } else {
            $error = "Email ou mot de passe incorrect !";
        }
    } elseif (isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = 'patient';

        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $role]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['role'] = 'patient';
            $_SESSION['name'] = $name; 

            
            if(function_exists('addActivity')) {
                addActivity($pdo, "Nouveau patient inscrit : " . $name, "fa-user-plus", "blue");
            }

            header("Location: dashboard_patient.php");
            exit();
        } catch (PDOException $e) {
            $error = "Cet email est déjà utilisé ou une erreur est survenue !";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $mode === 'login' ? 'Connexion' : 'Inscription' ?> - DentalCare</title>
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<div class="auth-container">
    <div class="auth-visual">
        <div class="visual-content">
            <h1>Soignez votre sourire avec <br><span>Notre Cabinet</span></h1>
            <p>La technologie au service de votre santé bucco-dentaire.</p>
        </div>
    </div>

    <div class="auth-form-side">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Accueil</a>
                <div class="logo">
                    <a href="index.php">
                        <img src="assets/img/logo_cabent.png" alt="DentalCare Logo" class="auth-logo-img">
                    </a>
                </div>
                <h2><?= $mode === 'login' ? 'Bon retour !' : 'Bienvenue !' ?></h2>
                <p><?= $mode === 'login' ? 'Veuillez entrer vos accès pour continuer.' : 'Créez votre profil patient en quelques secondes.' ?></p>
            </div>

            <?php if($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="modern-form">
                <?php if ($mode === 'register'): ?>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" placeholder="Nom Complet" required>
                    </div>
                <?php endif; ?>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email professionnel" required>
                </div>

                <div class="input-group password-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="passwordInput" placeholder="Mot de passe" required>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <button type="submit" name="<?= $mode === 'login' ? 'login' : 'register' ?>" class="btn-auth">
                    <?= $mode === 'login' ? 'Se connecter' : 'Créer un compte' ?>
                </button>
            </form>

            <div class="auth-footer">
                <?php if ($mode === 'login'): ?>
                    <span>Pas encore membre ?</span>
                    <a href="?mode=register">Créer un compte patient</a>
                <?php else: ?>
                    <span>Déjà inscrit ?</span>
                    <a href="?mode=login">Se connecter</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#passwordInput');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye');        
        this.classList.toggle('fa-eye-slash');  
    });
</script>

</body>
</html>