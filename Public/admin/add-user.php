<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();
requireRule('Admin');

$adminPageTitle = 'Add User';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

ob_start();
?>

<div class="m-0">

    <div class="mb-7">
        <h1 class="text-3xl font-bold text-white">Add User</h1>
        <p class="text-amber-100 mt-2">Create a new account.</p>
    </div>

    <div class="bg-amber-900/75 rounded-2xl shadow-xl p-7">

        <div class="flex items-center gap-5 mb-2">
            <i class="fa-solid fa-user-plus text-white text-xl"></i>
            <h2 class="text-2xl font-bold text-white">User Information</h2>
        </div>

        <p class="block text-sm text-amber-100">Enter new user details</p>

        <form id="addUserForm" action="/eLibrary-UME/backend/admin-add-user.php"
            method="post" class="mt-8 space-y-5" autocomplete="off">

            <input type="hidden" name="csrf"
                value="<?= htmlspecialchars($_SESSION['csrf'] ?? '') ?>">

            <div>
                <label for="full_name" class="mb-2 block text-sm font-semibold text-white">Full Name</label>
                <input type="text" id="full_name" name="full_name" required
                    autocomplete="off" placeholder="Enter Full Name"
                    class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 text-white outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-white">Email Address</label>
                <input type="email" id="email" name="email" required
                    autocomplete="off" placeholder="Enter email"
                    class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 text-white outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">
            </div>

            <div class="relative">
                <label for="password" class="mb-2 block text-sm font-semibold text-white">Password</label>
                <input type="password" id="password" name="password" required
                    autocomplete="new-password" placeholder="Enter password"
                    class="w-full rounded-xl border border-white/30 bg-white/15 px-4 py-3 pr-12 text-white outline-none transition duration-300 focus:border-amber-200 focus:bg-white/20 focus:ring-2 focus:ring-amber-200/40">

                <button type="button" onclick="togglePassword()"
                    class="absolute right-3 top-[2.6rem] text-white hover:text-amber-200">
                    <i id="eyeIcon" class="fa-solid fa-eye"></i>
                </button>
            </div>

            <div>
                <label for="role" class="mb-2 block text-sm font-semibold text-white">Select Role</label>
                <select id="role" name="role" required
                    class="w-full text-center rounded-xl border border-white/20 bg-amber-950/30 py-3.5 font-semibold text-white shadow-lg transition duration-300 hover:bg-amber-950/50 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">Create Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Librarian">Librarian</option>
                    <option value="Student">Student</option>
                </select>
            </div>

            <div class="flex flex-wrap justify-between gap-3 mt-8">

                <button type="button" onclick="clearForm()"
                    class="rounded-xl border border-white/20 bg-amber-950/70 px-6 py-3.5 font-semibold text-white shadow-lg transition duration-300 hover:bg-amber-950/50 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    Clear Form
                </button>

                <button type="submit"
                    class="rounded-xl border border-white/20 bg-amber-950 px-6 py-3.5 font-semibold text-white shadow-lg transition duration-300 hover:bg-amber-800 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    Create User
                </button>

            </div>
        </form>
    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
}

function clearForm() {
    ['full_name', 'email', 'password'].forEach(id => {
        document.getElementById(id).value = '';
    });

    document.getElementById('role').selectedIndex = 0;
    document.getElementById('password').type = 'password';
    document.getElementById('eyeIcon').className = 'fa-solid fa-eye';
    document.getElementById('full_name').focus();
}

document.getElementById('addUserForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const form = this;
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form)
        });
        const data = await res.json();

        await Swal.fire({
            icon: data.success ? 'success' : 'error',
            title: data.success ? 'Success' : 'Error',
            text: data.message,
            confirmButtonColor: '#b45309'
        });

        if (data.success) {
            clearForm();
            if (data.csrf) {
                form.querySelector('input[name="csrf"]').value = data.csrf;
            }
        }
    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong. Please try again.',
            confirmButtonColor: '#b45309'
        });
    } finally {
        btn.disabled = false;
    }
});
</script>

<?php
$pageContent = ob_get_clean();
require_once __DIR__ . '/../../includes/navbar-admin.php';