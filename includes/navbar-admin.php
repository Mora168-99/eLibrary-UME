<?php
$adminPageTitle = $adminPageTitle ?? 'Admin Dashboard';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($adminPageTitle) ?></title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link href="https://fonts.googleapis.com/css2?family=Koulen&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        @font-face {
            font-family: 'GCVenscaMono';
            src: url('YOUR_HOSTED_FONT_URL') format('woff2');
            font-display: swap;
        }

        html {
            scroll-behavior: smooth;
        }

        .font-vensca {
            font-family: 'GCVenscaMono', monospace;
        }

        .Kh-Koulen {
            font-family: 'Koulen', sans-serif;
        }

        .poppins-medium {
            font-family: "Poppins", sans-serif;
        }
    </style>
</head>

<body class="bg-amber-700 poppins-medium">

    <!-- ADMIN NAVBAR TITLE -->
    <!-- ADMIN NAVBAR TITLE (sticky) -->
    <nav class="sticky top-0 z-50 w-full overflow-hidden bg-amber-900/50 backdrop-blur-md px-7">

        <div class="relative flex items-end w-full" id="h">

            <div class="relative z-10  px-7 py-3 py-3
                text-white text-3xl font-bold whitespace-nowrap"
                style="clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%); padding-right: 65px;">

                Admin Dashboard

            </div>
        </div>
    </nav>



    <!-- MAIN ADMIN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)]
        gap-6 px-7 py-4 w-full">


        <!-- LEFT PROFILE AND MENU -->
        <div class="w-full border border-amber-700 
            rounded-2xl overflow-hidden  bg-amber-900/50 backdrop-blur-md shadow-amber-900 shadow-xl self-start overflow-hidden">

            <!-- PROFILE -->
            <div class="text-center p-6">

                <i class="fa-solid fa-circle-user text-6xl text-white"></i>

                <h1 class="mt-4 text-3xl font-bold text-white">
                    My Profile
                </h1>

                <p class="text-gray-300 font-medium">
                    Admin UME E-Library.
                </p>

            </div>

            <hr class="border border-amber-700 w-full">

            <!-- MENU -->
            <div class="w-full mt-2 flex flex-col gap-3 overflow-hidden
                bg-amber-900/60 backdrop-blur-2xl
                border border-amber-700 rounded-xl shadow-xl">

                <a href="/eLibrary-UME/Public/admin/dashboard.php" class="w-full flex items-center justify-start text-white
    px-4 py-3 text-left transition
    <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php'
        ? 'bg-amber-950 border-l-4 border-yellow-400'
        : 'bg-amber-900 hover:bg-amber-950' ?>">

                    <i class="fa-solid fa-house w-7"></i>
                    Home
                </a>

                <a href="/eLibrary-UME/index.php" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-globe w-7"></i>
                    Visit Website
                </a>

                <a href="/eLibrary-UME/Public/admin/add-user.php" class="w-full flex items-center justify-start text-white
    px-4 py-3 text-left transition
    <?= basename($_SERVER['PHP_SELF']) === 'add-user.php'
        ? 'bg-amber-950 border-l-4 border-yellow-400'
        : 'bg-amber-900 hover:bg-amber-950' ?>">

                    <i class="fa-solid fa-user-plus w-7"></i>
                    Add User
                </a>

                <a href="#book" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-book-open w-7"></i>
                    Book
                </a>

                <a href="#categories" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-table-list w-7"></i>
                    Categories
                </a>

                <a href="#borrowing" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-bookmark w-7"></i>
                    Borrowing
                </a>

                <a href="#analytics" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-arrow-trend-up w-7"></i>
                    Analytics
                </a>

                <a href="#notifications" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-bell w-7"></i>
                    Notifications
                </a>

                <a href="#settings" class="w-full flex items-center justify-start bg-amber-900 text-white
                    px-4 py-3 text-left hover:bg-amber-950 transition">

                    <i class="fa-solid fa-gear w-7"></i>
                    System Setting
                </a>

                <a href="/eLibrary-UME/Public/logout.php" class="w-full flex items-center justify-center bg-amber-900 text-white
                    px-4 py-3 text-center border-t border-white/20
                    hover:bg-red-800 transition">

                    <i class="fa-solid fa-right-from-bracket mr-3"></i>
                    Logout
                </a>

            </div>
        </div>


        <!-- RIGHT DASHBOARD CONTENT -->
        <main id="home" class=" min-w-0 w-full">

            <?= $pageContent ?? '' ?>


        </main>

    </div>

</body>

</html>