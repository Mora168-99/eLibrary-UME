
<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="bg-white border-b-4 py-3 border-amber-600 rounded-b-lg flex items-center justify-between px-6">
    <div class="text-center text-amber-700 px-4">
        <h1 class="text-2xl font-bold mb-4">Free Reading, Free Searching</h1>
        <h3 class="text-md">Books for students and teachers with thousand of titles</h3>
    </div>
    <div class="text-center text-amber-700">
        <form action="search.php" method="get" class="flex items-center gap-3 justify-center">
            <input type="text" name="search" placeholder="Search Now"
                class="w-64 sm:w-96 px-4 py-3 rounded-2xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            <button type="submit"
                class="bg-amber-700 text-white px-4 py-3 rounded-lg hover:bg-amber-800 transition">Search</button>
        </form>
    </div>
</div>
