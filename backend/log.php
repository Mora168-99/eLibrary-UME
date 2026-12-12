<?php

session_start();
require_once __DIR__ . '/../config/database.php';
$error = '';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = 'Plase try again!' ;
    } else {
        $check = $conn->prepare(
    'SELECT id, full_name, email, password, `rule`
     FROM users
     WHERE email = ?'
);
        $check -> bind_param ('s',$email);
        $check->execute();
        $result = $check -> get_result();
        $user = $result -> fetch_assoc ();
        $check->close();
        
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['eamail'] = $user['email'];
            $_SESSION['rule'] = $user['rule'];
            header('Location: /eLibrary-UME/index.php');
        exit;
           
        }
        echo "<script>
    alert('Wrong email or password!');
    window.location.href = 'login.php';
</script>";
        exit;
    }

}
?>