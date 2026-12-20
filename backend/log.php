
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get form data
    $email = trim($_POST['email'] ?? $_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    // 2. CSRF validation
    if (
        empty($_SESSION['csrf']) ||
        !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')
    ) {
        $_SESSION['login_error'] = 'Invalid request. Please refresh the page.';
        header('Location: /eLibrary-UME/Public/login.php');
        exit;
    }

    // 3. Validate input
    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = 'Please enter your email and password.';
        header('Location: /eLibrary-UME/Public/login.php');
        exit;
    }

    // 4. Find user by email
    $stmt = $conn->prepare(
        'SELECT id, full_name, email, password, `rule`
         FROM users
         WHERE email = ?
         LIMIT 1'
    );

    if (!$stmt) {
        error_log('Login query error: ' . $conn->error);

        $_SESSION['login_error'] = 'Something went wrong. Please try again.';
        header('Location: /eLibrary-UME/Public/login.php');
        exit;
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    $stmt->close();

    // 5. Verify password
    if ($user && password_verify($password, $user['password'])) {

        // Regenerate session ID
        session_regenerate_id(true);

        // Store user information
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['rule'] = $user['rule'];

        // 6. Redirect based on role
        if ($user['rule'] === 'Admin') {

            header('Location: /eLibrary-UME/Public/admin/dashboard.php');

        } elseif ($user['rule'] === 'Librarian') {

            header('Location: /eLibrary-UME/Public/librarian/dashboard.php');

        } else {

            header('Location: /eLibrary-UME/Public/index.php');

        }

        exit;

    } else {

        // Incorrect email or password
        $_SESSION['login_error'] = 'Incorrect email or password.';
        header('Location: /eLibrary-UME/Public/login.php');
        exit;

    }

} else {

    // Reject requests that are not POST
    header('Location: /eLibrary-UME/Public/login.php');
    exit;

}
