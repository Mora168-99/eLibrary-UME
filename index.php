
<?php require_once __DIR__ . '/Public/search.php'; ?>
<?php require_once __DIR__ . '/Public/categories.php'; ?>


<section class="px-8 py-3 overflow-hidden">
    <div class="flex justify-between  item-center mb-5">
        <h2 class="text-2xl font-bold text-amber-800 "> Recommend Books</h2>
        <a href="#" class="text-md text-amber-800 ">View All
            <i class="fa-solid fa-arrow-turn-down"></i>
        </a>
    </div>
    <?php require_once __DIR__ . '/Public/bookcard.php'; ?>

</section>




<?php require_once __DIR__ . '/includes/footer.php'; ?>