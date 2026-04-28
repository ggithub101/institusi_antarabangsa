<?php
  
  // Disable caching
  header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
  header("Expires: Wed, 11 Jan 1984 05:00:00 GMT");
  header("Pragma: no-cache");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/web-icon.png" type="image/png">
    <title>KPT - Institusi Antarabangsa</title>
    <link rel="stylesheet" href="css/index_style.css?v=<?php echo filemtime('css/index_style.css'); ?>">
    <link rel="stylesheet" href="css/loading_screen.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">  
</head>

<body>
    
    <!-- Navigation Bar -->
    <?php
      include('nav_bar.php');
      echo nav_bar();
    ?>

    <!-- Slider -->
    <div class="div-slider">
        <img class="img-slider active" src="assets/bangunan kpt.jpg" alt="Image 1">
        <img class="img-slider" src="assets/image2.jpg" alt="Image 2">
        <img class="img-slider" src="assets/image3.jpg" alt="Image 3">
        <img class="img-slider" src="assets/image4.jpg" alt="Image 4">
        <img class="img-slider" src="assets/image5.jpg" alt="Image 5">

        <div class="slider-dots">
            <span class="dot active" onclick="goToSlide(0)"></span>
            <span class="dot" onclick="goToSlide(1)"></span>
            <span class="dot" onclick="goToSlide(2)"></span>
            <span class="dot" onclick="goToSlide(3)"></span>
            <span class="dot" onclick="goToSlide(4)"></span>
        </div>
    </div>

    <div class="div-container">

        <!-- Main Tab -->
        <div class="div-main-tab">
            <div class="box-tab" data-section="pelajar_antarabangsa"> <!-- Pelajar Antarabangsa -->
                <div class="box-name">Bilangan Pelajar Antarabangsa Di Dalam Negara</div>
                <div class="box-number"><h1>1000</h1></div>
                <div class="box-arrow">&#x276F;</div>
            </div>
            <div class="box-tab" data-section="pelajar_malaysia"> <!-- Pelajar Malaysia -->
                <div class="box-name">Bilangan Pelajar Malaysia Di Luar Negara</div>
                <div class="box-number"><h1>2000</h1></div>
                <div class="box-arrow">&#x276F;</div>
            </div>
            <div class="box-tab" data-section="mou_moa"> <!-- Bilangan MOU/MOA -->
                <div class="box-name">Bilangan MOU/MOA</div>
                <div class="box-number"><h1>234</h1></div>
                <div class="box-arrow">&#x276F;</div>
            </div>
        </div>

        <!-- Pelajar Antarabangsa -->
        <?php
            include('antarabangsa.php');
            echo antarabangsa();
        ?>

        <!-- Pelajar Malaysia -->
        <?php
            include('malaysia.php');
            echo malaysia();
        ?>

        <!-- MOU/MOA -->
        <?php
            include('mou_moa.php');
            echo mou_moa();
        ?>

            

        <div class="div-content-1">
            <h1>KEMENTERIAN PENDIDIKAN TINGGI</h1>
            DASAR PENGANTARABANGSAAN PENDIDIKAN TINGGI
        </div>

    </div><!-- End of div-container -->

    

    <script src="js/auto_slide.js"></script>
    <script src="js/data_tab.js"></script>
    <script src="js/numbers_count.js"></script>

</body>
</html>