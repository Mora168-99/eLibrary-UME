<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<body id="home" class="bg-white poppins-medium text-gray-800">

    <header class="bg-amber-700 text-white sticky top-0 z-50 shadow-md">

        <nav class="max-w-7xl mx-auto px-8 py-3 flex items-center justify-between">

            <!-- Logo -->
            <a href="/eLibrary-UME/public/index.php" class="flex items-center gap-3">

                <img src="/eLibrary-UME/image/logo1.png" alt="E-Library Logo" class="w-16 h-16 object-contain">

                <div class="Kh-Koulen text-sm tracking-tight">
                    <h3>សាកលវិទ្យាល័យគ្រប់គ្រង និង សេដ្ឋកិច្ច ខេត្តក្រចេះ</h3>
                    <span class="block mt-1 text-amber-300">
                        UME E-Library
                    </span>
                </div>
            </a>

            <!-- Navigation Menu -->
            <div class="flex items-center gap-6 text-sm font-medium">

                <a href="#home" class="hover:text-amber-300 transition">
                    <i class="fa-solid fa-house mr-1"></i> Home
                </a>

                <a href="/eLibrary-UME/public/browse.php" class="hover:text-amber-300 transition">
                    <i class="fa-solid fa-book mr-1"></i> Browse
                </a>

                <a href="/eLibrary-UME/public/my-library.php" class="hover:text-amber-300 transition">
                    <i class="fa-solid fa-bookmark mr-1"></i> My Library
                </a>

                <a href="/eLibrary-UME/public/request.php" class="hover:text-amber-300 transition">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Request
                </a>

            </div>

            <!-- Language -->
            <div class="flex items-center gap-2 text-sm">

                <a href="?lang=en" class="hover:text-amber-300 transition">
                    EN
                </a>

                <span>|</span>

                <a href="?lang=kh" class="hover:text-amber-300 transition">
                    ខ្មែរ
                </a>

            </div>

            <!-- Login / Register -->
            <div class="flex items-center gap-3 text-sm">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/eLibrary-UME/public/profile.php" class="px-4 py-2 rounded hover:bg-amber-800 transition">
                        <i class="fa-solid fa-circle-user mr-1"></i>
                        <?= htmlspecialchars($_SESSION['full_name'] ?? 'My Account') ?>
                    </a>

                    <a href="/eLibrary-UME/public/logout.php"
                        class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i>
                        Sign Out
                    </a>
                <?php else: ?>
                    <a href="/eLibrary-UME/public/login.php" class="px-4 py-2 rounded hover:bg-amber-800 transition">
                        <i class="fa-solid fa-right-to-bracket mr-1"></i>
                        Login
                    </a>

                    <a href="/eLibrary-UME/public/register.php"
                        class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition">
                        Register
                    </a>
                <?php endif; ?>
            </div>

        </nav>

    </header>

    <main class="flex-1">

        <?php
        require_once __DIR__ . '/../config/database.php';
        ?>