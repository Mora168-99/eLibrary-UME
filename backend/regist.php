
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

$errors = [];
$success = false;

// Generate CSRF token
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rule = trim($_POST['role'] ?? '');

    // Validate CSRF token
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid request. Please reload the page.';
    }

    // Validate full name
    if ($full_name === '') {
        $errors[] = 'Please input your name.';
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Validate password
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    // Continue if there are no validation errors
    if (empty($errors)) {

        // Check whether email already exists
        $check = $conn->prepare(
            'SELECT id FROM users WHERE email = ?'
        );

        $check->bind_param('s', $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $errors[] = 'This email is already registered.';

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $conn->prepare(
                'INSERT INTO users (full_name, email, password, `rule`, created_at)
                 VALUES (?, ?, ?, ?, NOW())'
            );

            $stmt->bind_param(
                'ssss',
                $full_name,
                $email,
                $hashed_password,
                $rule
            );

           if ($stmt->execute()) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                $_SESSION['rule'] = $rule;

                $_SESSION['csrf'] = bin2hex(random_bytes(32));

                header('Location: /eLibrary-UME/Public/librarain/dashboard.php');
                exit;


            } else {

                $errors[] = 'Registration failed. Please try again.';

            }

            $stmt->close();
        }

        $check->close();
    }
    if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;

    header('Location: /eLibrary-UME/Public/register.php');
    exit;
}

}

?>
