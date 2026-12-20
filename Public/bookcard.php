<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/../config/database.php';
$sql = "SELECT id,title,categories,image,file_pdf,description, from books  ORDER BY created_at DESC";

$sql = "SELECT id, title, categories, image, file_pdf, description
        FROM books ORDER BY created_at DESC";
try {
    $result = $conn->query($sql);
} catch (mysqli_sql_exception $e) {
    $result = false;   // falls through to the "No book data" message
    error_log($e->getMessage());
}// $books = [
//     [
//         'title' => 'C Programming Language',
//          'categories' => 'IT',
//         'image' => 'https://images-na.ssl-images-amazon.com/images/I/41as+WafrFL._SX258_BO1,204,203,200_.jpg',
//         'description' => 'A comprehensive guide to C programming'
//     ],
//     [
//         'title' => 'Python Programming',
//         'categories' => 'Accounting',
//         'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQzID36ID1dcxP0no04r9CHX0l0vWt1bOuuEiyEFgXEnQ&s=10',
//         'description' => 'Learn Python programming from scratch'
//     ],
//     [
//         'title' => 'JavaScript: The Good Parts',
//         'categories' => 'Khner',
//         'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTX06P6zaYpzFzT2_2waF_DlrbiNQCIaETKK7P8-lKPrOtGmXeAIOuZC1U&s=10',
//         'description' => 'A deep dive into the best features of JavaScript'
//     ],
//     [
//         'title' => 'Clean Code',
//         'categories' => 'English',
//         'image' => 'https://images-na.ssl-images-amazon.com/images/I/41xShlnTZTL._SX258_BO1,204,203,200_.jpg',
//         'description' => 'A handbook of agile software craftsmanship'
//     ],

// ];

?>
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-5">

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($book = $result->fetch_assoc()): ?>
            <?php
            $img = $book['image'] ?? '';
            if ($img !== '' && !preg_match('#^https?://#', $img)) {
                $img = '/eLibrary-UME/' . ltrim($img, '/');
            }
            ?>
            <img src="<?= htmlspecialchars($img) ?>" class="w-full h-72 object-cover rounded-sm"
                alt="<?= htmlspecialchars($book['title']) ?>">
            <div
                class="bg-amber-700 border border-amber-800 rounded-t-sm  overflow-hidden  hover:-translate-y-2 transition-all duration-300 hover:scale-101">
                <!-- Cover -->
                <div class="bg-gray-100 p-1">


                    <img src="<?= htmlspecialchars($book['image'] ?? '');
                    if ($img = '')
                    ?>" class="w-full h-72 object-cover rounded-sm" alt="<?= htmlspecialchars($book['title']); ?>">

                </div>
                <!-- Detail -->
                <div class="p-1 text-center">
                    <!-- <span class="text-xs bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                    <?= htmlspecialchars($book['categories']); ?>
                </span> -->
                    <h3 class="text-white  text-lg font-bold">
                        <?= htmlspecialchars($book['title']); ?>
                    </h3>
                    <p class="text-white/70 text-sm mt-1 line-clamp-2">
                        <?= htmlspecialchars($book['description'] ?? ''); ?>

                    </p>
                    <?php if (!empty($book['pdf_file'])): ?>
                        <a href="/eLibrary-UME/<?= htmlspecialchars($book['file_pdf']) ?>" target="_blank" rel="noopener"
                            class="..."></a>
                        <!-- <a href="#" class="block text-center mt-1 bg-white/20 backdrop-blur-xl border border-white/30 text-amber-900 py-2 rounded-lg hover:bg-amber-800 hover:text-white/70 hover:border-none transition"> -->
                        <i class="fa-solid fa-book-open mt-1"></i>
                        Read Now
                        </a>
                    <?php else: ?>
                        <span class="block text-center mt-1 py-2 text-white/50 text-sm">No PDF yet</span>
                    <?php endif; ?>
                </div>
            </div>

        <?php endwhile; ?>
    <?php else: ?>
        <p class="col-span-full text-amber-900">No book data yet. Please hold on with us. Thank you!</p>
    <?php endif ?>
</div>