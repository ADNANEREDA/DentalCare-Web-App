<?php
session_start();

include '../config/db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $phone    = trim($_POST['phone']);
    $age      = $_POST['age'];      
    $sex      = $_POST['sex'];      
    $service  = $_POST['service'];
    $doctor   = $_POST['doctor'];
    $app_date = $_POST['app_date'];
    $app_time = $_POST['app_time'];
    $message  = trim($_POST['message']);

    if (empty($fullname) || empty($phone) || empty($age) || empty($sex) || empty($service) || empty($app_date) || empty($app_time)) {
        header("Location: ../appointment.php?error=missing_fields");
        exit();
    }

    try {
        if ($doctor !== 'any') {
            $checkSql = "SELECT COUNT(*) FROM appointments 
                         WHERE doctor = :doctor 
                         AND app_date = :app_date 
                         AND app_time = :app_time 
                         AND status != 'Annulé'";
            
            $stmtCheck = $pdo->prepare($checkSql);
            $stmtCheck->execute([
                ':doctor'   => $doctor,
                ':app_date' => $app_date,
                ':app_time' => $app_time
            ]);

            $alreadyBooked = $stmtCheck->fetchColumn();

            if ($alreadyBooked > 0) {
                header("Location: ../appointment.php?error=taken");
                exit();
            }
        }

    
        $sql = "INSERT INTO appointments (fullname, phone, age, sex, service, doctor, app_date, app_time, message, user_id, status, created_at) 
                VALUES (:fullname, :phone, :age, :sex, :service, :doctor, :app_date, :app_time, :message, :user_id, 'En attente', NOW())";
        
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':fullname' => $fullname,
            ':phone'    => $phone,
            ':age'      => $age,      
            ':sex'      => $sex,      
            ':service'  => $service,
            ':doctor'   => $doctor,
            ':app_date' => $app_date,
            ':app_time' => $app_time,
            ':message'  => $message,
            ':user_id'  => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null
        ]);

        $msgActivity = "Nouveau RDV : " . $fullname . " (" . $age . " ans) pour " . $service;

        if (function_exists('addActivity')) {
            addActivity($pdo, $msgActivity, "fa-calendar-plus", "cyan");
        }

        // Redirection succès
        header("Location: ../appointment.php?success=1");
        exit();

    } catch (PDOException $e) {
        header("Location: ../appointment.php?error=db_error");
        exit();
    }

} else {
    header("Location: ../appointment.php");
    exit();
}
?>