<?php
// require_once __DIR__ . '/includes/header.php'; 
// require_once __DIR__ . ';
?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full max-w-full px-2 py-2">
    <div id="categoryDropdown" class="relative w-full inline-block ">
        <button type="button" onclick="toggleCategory()" class="flex w-full items-center justify-center gap-2
                bg-amber-700 text-white px-3 py-3 rounded-full
                whitespace-nowrap text-sm md:text-base
                hover:bg-amber-800 transition-all duration-300">
            <span class="text-center px-4 ">Master's Degree Categories
                <i id="categoryArrow" class="fa-solid fa-angle-down px-3 hover:text-amber-800"></i>
            </span>

        </button>
        <div id="categoryMenu" class=" hidden absolute left-0 top-full mt-2 w-full
           bg-amber-800/60 backdrop-blur-2xl
           border border-white/30
           rounded-xl shadow-xl item-center 
           overflow-hidden z-50">
            <a href="#"
                class="block w-full px-5 m-2 text-sm text-white group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Management</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Public Administration</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Accounting and Finance</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Educational Science</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Information Technology Science</a>
        </div>
    </div>
    <div id="categoryDropdown1" class="relative w-full inline-block ">
        <button type="button" onclick="toggleCategory1()" class="flex w-full items-center justify-center gap-2
                bg-amber-700 text-white px-3 py-3 rounded-full
                whitespace-nowrap text-sm md:text-base
                hover:bg-amber-800 transition-all duration-300">
            <span class="text-center px-4 ">Bachelor's Degree Categories
                <i id="categoryArrow1" class="fa-solid fa-angle-down px-3 hover:text-amber-800"></i>
            </span>

        </button>
        <div id="categoryMenu1" class=" hidden absolute left-0 top-full mt-2 w-full
           bg-amber-800/60 backdrop-blur-2xl
           border border-white/30
           rounded-xl shadow-xl item-center 
           overflow-hidden z-50">
            <a href="#"
                class="block w-full px-5 m-2 text-sm text-white group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Tourism Management</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Economics</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Human Resource Management</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Accounting</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Banking and Finance</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Marketing</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Law</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Information Technology</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Khmer Literature</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Mathematics</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">English Education</a>
        </div>
    </div>
    <div id="categoryDropdown2" class="relative w-full inline-block ">
        <button type="button" onclick="toggleCategory2()" class="flex w-full items-center justify-center gap-2
                bg-amber-700 text-white px-3 py-3 rounded-full
                whitespace-nowrap text-sm md:text-base
                hover:bg-amber-800 transition-all duration-300">
            <span class="text-center px-4 ">Associate's Degree Categories
                <i id="categoryArrow2" class="fa-solid fa-angle-down px-3 hover:text-amber-800"></i>
            </span>

        </button>
        <div id="categoryMenu2" class=" hidden absolute left-0 top-full mt-2 w-full
           bg-amber-800/60 backdrop-blur-2xl
           border border-white/30
           rounded-xl shadow-xl item-center 
           overflow-hidden z-50">
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Management</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Law</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Accounting and Finance</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">English Education</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Information Technology</a>
        </div>
    </div>
    <div id="categoryDropdown3" class="relative w-full inline-block ">
        <button type="button" onclick="toggleCategory3()" class="flex w-full items-center justify-center gap-2 bg-amber-700 text-white px-3 py-3
            whitespace-nowrap text-sm md:text-base
            hover:bg-amber-800 rounded-full transition-all duration-300">
            <span class="text-center px-4 ">General Categories
                <i id="categoryArrow3" class="fa-solid fa-angle-down px-3 hover:text-amber-800"></i>
            </span>

        </button>
        <div id="categoryMenu3" class=" hidden absolute left-0 top-full mt-2 w-full
           bg-amber-800/60 backdrop-blur-2xl
           border border-white/30
           rounded-xl shadow-xl item-center 
           overflow-hidden z-50">
            <a href="#"
                class="block w-full px-5 m-2 text-sm text-white group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">IT</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Accounting</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Khmer
                Literature</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Finance
                Banking</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Marketing
                Management</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Human
                Resources</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">English
                Literature</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Public</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Economics</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Law</a>
            <a href="#"
                class="block w-full px-5 m-2 text-white text-sm text-amber-800 group-hover:text-white hover:bg-white hover:text-amber-700 transition-all  cursor-pointer hover:font-bold transition-colors">Mathematic</a>
        </div>
    </div>
</div>



<script>
    function toggleCategory() {
        const menu = document.getElementById('categoryMenu');
        const arrow = document.getElementById('categoryArrow');
        menu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById('categoryDropdown');
        const menu = document.getElementById('categoryMenu');
        const arrow = document.getElementById('categoryArrow');
        if (!dropdown.contains(event.target)) {
            menu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    });


    function toggleCategory1() {
        const menu = document.getElementById('categoryMenu1');
        const arrow = document.getElementById('categoryArrow1');
        menu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById('categoryDropdown1');
        const menu = document.getElementById('categoryMenu1');
        const arrow = document.getElementById('categoryArrow1');
        if (!dropdown.contains(event.target)) {
            menu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    });
    function toggleCategory2() {
        const menu = document.getElementById('categoryMenu2');
        const arrow = document.getElementById('categoryArrow2');
        menu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById('categoryDropdown2');
        const menu = document.getElementById('categoryMenu2');
        const arrow = document.getElementById('categoryArrow2');
        if (!dropdown.contains(event.target)) {
            menu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    });
    function toggleCategory3() {
        const menu = document.getElementById('categoryMenu3');
        const arrow = document.getElementById('categoryArrow3');
        menu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById('categoryDropdown3');
        const menu = document.getElementById('categoryMenu3');
        const arrow = document.getElementById('categoryArrow3');
        if (!dropdown.contains(event.target)) {
            menu.classList.add('hidden');
            arrow.classList.remove('rotate-180');
        }
    });
</script>