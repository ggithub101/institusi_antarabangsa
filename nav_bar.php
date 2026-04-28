<?php
    function nav_bar() {
    ob_start(); // Start output buffering
?>

    <link rel="stylesheet" href="css/nav_bar_style.css?v=<?php echo filemtime('css/nav_bar_style.css'); ?>">  

    <header>
    <nav>
        <ul class="nav-list"> 
            <li class="nav-left">
                <a href="index.php"><img class="logo" src="assets/new_logo_kpt_black.svg" alt="logo""></a>
            </li>
            <li class="nav-right">
                <button class="hamburger">☰ Menu</button> <!--hamburger icon-->
                <ul class="nav-right-list">
                    <li><a href="index.php"><h3>Utama</h3></a></li>
                    <li><a href="#"><h3>Penajaan</h3></a></li>
                    <li><a href="#"><h3>Kami</h3></a></li>
                    <li><a href="#"><h3>Hubungi Kami</h3></a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <script> //hamburger activated
        document.addEventListener('DOMContentLoaded', () => {
            const hamburger = document.querySelector('.hamburger');
            const navList = document.querySelector('.nav-right-list');
            if (hamburger && navList) {
                hamburger.addEventListener('click', () => {
                    navList.classList.toggle('active');
                });
            }
        });
    </script>
</header>

<?php
    return ob_get_clean(); // Return the buffered output
    }
?>