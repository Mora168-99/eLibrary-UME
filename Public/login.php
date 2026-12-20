
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Authentication
require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
requireGuest();

// Generate CSRF token
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// Load header after PHP processing
require_once __DIR__ . '/../includes/header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const UMEAlert = Swal.mixin({
    customClass: {
        popup: 'rounded-2xl',
        confirmButton: 'rounded-xl px-6 py-3 font-semibold'
    },
    buttonsStyling: true,
    confirmButtonColor: '#b45309',
    background: '#fffbeb',
    color: '#78350f'
});
</script>

<?php if (!empty($_SESSION['login_error'])): ?>
<script>
    UMEAlert.fire({
        icon: 'error',
        title: 'Login Failed!',
        text: <?= json_encode($_SESSION['login_error']) ?>,
        confirmButtonText: 'Try Again'
    });
</script>
<?php unset($_SESSION['login_error']); ?>
<?php endif; ?>

<section class="min-h-[70vh] grid grid-cols-1 md:grid-cols-2 bg-amber-50">

    <!-- Left: Welcome and bookshelf -->
    <div class="bg-amber-700 text-white flex flex-col justify-between gap-5 p-8 lg:p-14">

        <h1 class="text-4xl text-center lg:text-5xl font-bold leading-tight">
            Welcome back to your library
        </h1>

        <div>
            <div class="border-b-8 border-white">
                <img
                    src="https://about.jstor.org/wp-content/uploads/2025/11/Publiclibraries_hero.jpg"
                    alt="UME library"
                    class="w-full h-full object-cover rounded-t-lg">
            </div>

            <p class="mt-4 text-sm">
                New accounts are approved by the librarian.
            </p>
        </div>

    </div>

    <!-- Right: Login form -->
    <div class="flex items-center justify-center p-8">

        <div class="w-full max-w-sm rounded-2xl border border-white/30
                    bg-amber-700 p-7 shadow-xl shadow-amber-950/20
                    backdrop-blur-2xl">

            <h2 class="text-3xl font-bold text-white text-center">
                Log in
            </h2>

            <p class="mt-2 text-white/80 text-center">
                New here?

                <a href="register.php"
                   class="font-semibold text-amber-200 underline underline-offset-4 hover:text-white transition">
                    Register
                </a>
            </p>

            <form action="../backend/log.php" method="POST" class="mt-8 space-y-5">

                <!-- CSRF Token -->
                <input
                    type="hidden"
                    name="csrf"
                    value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">

                <!-- Email -->
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-semibold text-white">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="Enter your email"
                        class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 text-white placeholder-white/50 backdrop-blur-xl outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">
                </div>

                <!-- Password -->
                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-semibold text-white">
                        Password
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full rounded-xl border border-amber-200 bg-white/70 backdrop-blur-md p-3 pr-12 outline-none focus:ring-2 focus:ring-amber-500">

                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-amber-700">

                            <i id="eyeIcon" class="fa-solid fa-eye"></i>

                        </button>

                    </div>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full rounded-xl border border-white/20 bg-amber-950/30 py-3.5 font-semibold text-white shadow-lg backdrop-blur-xl transition duration-300 hover:bg-amber-950/50 focus:outline-none focus:ring-2 focus:ring-amber-200">

                    Log in

                </button>

            </form>

            <p class="mt-5 text-center text-sm text-white/70">
                Forgot password? Ask your librarian.
            </p>

        </div>
    </div>

</section>

<script>
function togglePassword() {

    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (password.type === 'password') {

        password.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');

    } else {

        password.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');

    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
