<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

requireLogin();
requireRule('Admin');

header('Content-Type: application/json');

function respond(bool $success, string $message, ?string $csrf = null): void
{
    echo json_encode(['success' => $success, 'message' => $message, 'csrf' => $csrf]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request.');
}

if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
    respond(false, 'Invalid form request. Please refresh the page.');
}

$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$role      = trim($_POST['role'] ?? '');

if ($full_name === '') {
    respond(false, 'Full name is required.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.');
}
if (strlen($password) < 8) {
    respond(false, 'Password must be at least 8 characters.');
}
if (!in_array($role, ['Admin', 'Librarian', 'Student'], true)) {
    respond(false, 'Please select a valid role.');
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
if (!$check) {
    respond(false, 'Database error. Please try again.');
}
$check->bind_param("s", $email);
$check->execute();
$check->store_result();
$exists = $check->num_rows > 0;
$check->close();

if ($exists) {
    respond(false, 'This email is already registered.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, password, `rule`) VALUES (?, ?, ?, ?)"
);
if (!$stmt) {
    respond(false, 'Unable to prepare the database query.');
}

$stmt->bind_param("ssss", $full_name, $email, $hash, $role);

if ($stmt->execute()) {
    $stmt->close();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    respond(true, 'User created successfully!', $_SESSION['csrf']);
}

$stmt->close();
respond(false, 'Unable to create user. Please try again.');