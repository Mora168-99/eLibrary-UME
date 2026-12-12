
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get logged-in user's profile
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    'SELECT id, full_name, email, `rule`, created_at
     FROM users
     WHERE id = ?'
);

$stmt->bind_param('i', $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    die('Profile not found.');
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="min-h-[70vh] bg-amber-50 p-8">

    <div class="max-w-2xl mx-auto rounded-2xl bg-white p-8 shadow-lg">

        <div class="text-center mb-8">
            <i class="fa-solid fa-circle-user text-7xl text-amber-700"></i>

            <h1 class="mt-4 text-3xl font-bold text-amber-800">
                My Profile
            </h1>

            <p class="text-gray-500">
                Welcome to your UME E-Library account.
            </p>
        </div>

        <div class="space-y-5">

            <div>
                <label class="font-semibold text-gray-500">User ID</label>
                <p class="rounded-lg bg-amber-50 p-3">
                    <?= htmlspecialchars($user['id']) ?>
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-500">Full Name</label>
                <p class="rounded-lg bg-amber-50 p-3">
                    <?= htmlspecialchars($user['full_name']) ?>
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-500">Email</label>
                <p class="rounded-lg bg-amber-50 p-3">
                    <?= htmlspecialchars($user['email']) ?>
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-500">Role</label>
                <p class="rounded-lg bg-amber-50 p-3">
                    <?= htmlspecialchars($user['rule']) ?>
                </p>
            </div>

            <div>
                <label class="font-semibold text-gray-500">Registered Date</label>
                <p class="rounded-lg bg-amber-50 p-3">
                    <?= htmlspecialchars($user['created_at']) ?>
                </p>
            </div>

        </div>

    </div>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
