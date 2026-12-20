<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();
requireRule('Admin');

// Initialize dashboard values
$totalUsers = 0;
$totalBooks = 0;
$totalCategories = 0;
$totalBorrowings = 0;

// Count users
$sql = "SELECT COUNT(*) AS total FROM users";
$result = $conn->query($sql);

if ($result) {
    $totalUsers = (int) $result->fetch_assoc()['total'];
}

// Load admin layout
// require_once __DIR__ . '/../../includes/navbar-admin.php';

?>


<?php ob_start(); ?>
<!-- FOUR DASHBOARD COLUMNS -->
<div class="m-0">
    <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
    <p class="text-amber-100 mt-2">Welcome to eLibrary UME Admin Panel.</p>
</div>
<div class="
            grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 w-full mt-6">


    <!-- TOTAL USERS -->
    <div class="min-w-0 overflow-hidden bg-amber-900/50 backdrop-blur-md border border-amber-600
                    rounded-2xl p-5 shadow-md hover:shadow-md transition">

        <div class="flex items-center justify-between gap-2">

            <p class="text-white font-medium">
                Total Users
            </p>

            <div class="bg-amber-700 p-3 rounded-xl shrink-0">
                <i class="fa-solid fa-users text-xl text-white"></i>
            </div>

        </div>

        <h2 class="text-3xl font-bold text-white mt-5">
            <?= number_format($totalUsers ?? 0) ?>
        </h2>

        <p class="text-sm text-white/75 mt-2">
            Registered accounts
        </p>

    </div>


    <!-- TOTAL BOOKS -->
    <div class="min-w-0 overflow-hidden bg-amber-900/50 backdrop-blur-md border border-amber-600
                    rounded-2xl p-5 shadow-md hover:shadow-md transition">

        <div class="flex items-center justify-between gap-2">

            <p class="text-white font-medium">
                Total Books
            </p>

            <div class="bg-amber-700 p-3 rounded-xl shrink-0">
                <i class="fa-solid fa-book-open text-xl text-white"></i>
            </div>

        </div>

        <h2 class="text-3xl font-bold text-white mt-5">
            <?= number_format($totalBooks ?? 0) ?>
        </h2>

        <p class="text-sm text-white/75 mt-2">
            Books in library
        </p>

    </div>


    <!-- CATEGORIES -->
    <div class="min-w-0 overflow-hidden bg-amber-900/50 backdrop-blur-md border border-amber-600
                    rounded-2xl p-5 shadow-md hover:shadow-md transition">

        <div class="flex items-center justify-between gap-2">

            <p class="text-white font-medium">
                Categories
            </p>

            <div class="bg-amber-700 p-3 rounded-xl shrink-0">
                <i class="fa-solid fa-layer-group text-xl text-white"></i>
            </div>

        </div>

        <h2 class="text-3xl font-bold text-white mt-5">
            <?= number_format($totalCategories ?? 0) ?>
        </h2>

        <p class="text-sm text-white/75 mt-2">
            Book categories
        </p>

    </div>


    <!-- BORROWED BOOKS -->
    <div class="min-w-0 overflow-hidden bg-amber-900/50 backdrop-blur-md border border-amber-600
                    rounded-2xl p-5 shadow-md hover:shadow-md transition">

        <div class="flex items-center justify-between gap-2">

            <p class="text-white font-medium">
                Borrowed Books
            </p>

            <div class="bg-amber-700 p-3 rounded-xl shrink-0">
                <i class="fa-solid fa-book-bookmark text-xl text-white"></i>
            </div>

        </div>

        <h2 class="text-3xl font-bold text-white mt-5">
            <?= number_format($totalBorrowings ?? 0) ?>
        </h2>

        <p class="text-sm text-white/75 mt-2">
            Borrowing records
        </p>

    </div>

</div>


<!-- RECENT ACTIVITIES -->
<div class="mt-5 min-w-0 overflow-hidden bg-amber-900/50 backdrop-blur-md border border-amber-600
                    rounded-2xl p-5 shadow-md hover:shadow-md transition">

    <h2 class="text-xl font-bold text-white mb-4">

        <i class="fa-solid fa-clock-rotate-left mr-2"></i>
        Recent Activities

    </h2>

    <p class="text-white">
        Recent library activities will appear here.
    </p>

</div>
<?php
$pageContent = ob_get_clean();
require_once __DIR__ . '/../../includes/navbar-admin.php';