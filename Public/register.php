<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
$errors = [];
$success = false;

require_once __DIR__ . '/../backend/regist.php';
require_once __DIR__ . '/../includes/auth.php';
requireGuest();
require_once __DIR__ . '/../includes/header.php';
?>

<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../backend/regist.php';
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


<section class="min-h-[70vh] grid grid-cols-1 md:grid-cols-2 bg-amber-50">
    <!-- Left: welcome and bookshelf -->
    <div class="bg-amber-700 text-white flex flex-col justify-between gap-5 p-8 lg:p-14">
        <h1 class="text-4xl text-center lg:text-5xl font-bold leading-tight">
            Welcome new users to your library
        </h1>

        <div>
            <div class="border-b-8 border-white">
                <img src="https://about.jstor.org/wp-content/uploads/2025/11/Publiclibraries_hero.jpg"
                    alt="Library bookshelves" class="w-full h-full object-cover rounded-t-lg">
            </div>
            <p class="mt-4 text-sm">New accounts are approved by the librarian.</p>
        </div>
    </div>

    <!-- Right: register form -->
    <div class="flex items-center justify-center p-8">
        <div class="w-full max-w-sm rounded-2xl border border-white/30 bg-amber-700 p-7 shadow-xl shadow-amber-950/20">

            <h2 class="text-3xl font-bold text-white text-center">Register</h2>

            <p class="mt-2 text-white/80 text-center">
                Have an account?
                <a href="login.php"
                    class="font-semibold text-amber-200 underline underline-offset-4 hover:text-white transition">Log
                    in</a>
            </p>


            <?php if (!empty($errors)): ?>
                <script>
                    UMEAlert.fire({
                        icon: 'error',
                        title: 'Registration Failed!',
                        text: <?= json_encode(implode(' ', $errors)) ?>,
                        confirmButtonText: 'Try Again'
                    });
                </script>
            <?php endif; ?>

            <?php if ($success): ?>
                <script>
                    UMEAlert.fire({
                        icon: 'success',
                        title: 'Account Created!',
                        text: 'Welcome to UME E-Library. Your account has been registered successfully.',
                        confirmButtonText: 'Continue'
                    });
                </script>
            <?php endif; ?>


            <form action="/eLibrary-UME/backend/regist.php" method="post" class="mt-8 space-y-5">
                <input type="hidden" name="csrf"
       value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?? '' ?>">

                <div>
                    <label for="full_name" class="mb-2 block text-sm font-semibold text-white">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required autocomplete="name"
                        class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 text-white outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">
                </div>

                <div>
                    <label for="register_id" class="mb-2 block text-sm font-semibold text-white">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email"
                        class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 text-white outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">
                </div>

                <div class="relative">
                    <label for="password" class="mb-2 block text-sm font-semibold text-white">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password"
                        class="w-full rounded-xl border border-amber-200
                   bg-white/70 backdrop-blur-md p-3 pr-12 
                   outline-none focus:ring-2 focus:ring-amber-500">

                    <button type="button" onclick="togglePassword()" class="absolute mt-3 right-3 top-1/2 -translate-y-1/2
                   text-gray-500 hover:text-amber-700">

                        <i id="eyeIcon" class="fa-solid fa-eye"></i>

                    </button>
                </div>

                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-white">Select Role</label>
                    <select id="role" name="role" required
                        class="w-full text-center rounded-xl border border-white/20 bg-amber-950/30 py-3.5 font-semibold text-white shadow-lg backdrop-blur-xl transition duration-300 hover:bg-amber-950/50 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        <option value="">Select your role</option>
                        <option value="Librarian">Librarian</option>
                        <option value="Student">Student</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full rounded-xl border border-white/20 bg-amber-950/30 py-3.5 font-semibold text-white shadow-lg transition duration-300 hover:bg-amber-950/50 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    Register
            </form>

        </div>
        <!-- <p class="mt-5 text-center text-sm text-white/70">Forgot password? Ask your librarian.</p> -->
    </div>
</section>
<?php if (!empty($errors)): ?>
    <script>
        UMEAlert.fire({
            icon: 'error',
            title: 'Registration Failed!',
            text: <?= json_encode(implode(' ', $errors)) ?>,
            confirmButtonText: 'Try Again'
        });
    </script>
<?php endif; ?>

<?php if ($success): ?>
    <script>
        UMEAlert.fire({
            icon: 'success',
            title: 'Account Created!',
            text: 'Welcome to UME E-Library. Your account has been registered successfully.',
            confirmButtonText: 'Continue'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../index.php';
            }
        });
    </script>
<?php endif; ?>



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