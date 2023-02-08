<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?php echo $cms->page_title ?></title>
        <?php meta_tags($cms); ?>      
        <link href="<?php echo config_item('media_url') . config_item('site_favicon') ?>" rel="icon">
        <link href="<?php site_assets() ?>img/apple-touch-icon.png" rel="apple-touch-icon">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link href="<?php site_assets() ?>vendor/aos/aos.css" rel="stylesheet">
        <link href="<?php site_assets() ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php site_assets() ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
        <link href="<?php site_assets() ?>vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
        <link href="<?php site_assets() ?>vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
        <link href="<?php site_assets() ?>css/style.css" rel="stylesheet">         
        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
            var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
            (function () {
                var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = 'https://embed.tawk.to/573ac2ffbf3b0fde536a1026/default';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        </script>
        <!--End of Tawk.to Script-->
        <?php google_analytics(); ?>  
        <script type="text/javascript">
            var BASE_URL = '<?php echo base_url() ?>';
        </script>
        <script src="<?php site_assets() ?>framework/js/jquery-3.6.0.min.js"></script>
        <script type="text/javascript" src="<?php site_assets() ?>framework/js/app.js"></script>
        <script type="text/javascript" src="<?php site_assets() ?>framework/js/functions.js"></script>
        <script type="text/javascript" src="<?php site_assets() ?>framework/js/validations.js"></script>
<script id="convertful-api" src="https://app.convertful.com/Convertful.js?owner=67998" async></script>

    </head>

    <body>
        <header id="header" class="fixed-top d-flex align-items-center">
            <div class="container d-flex justify-content-between">

                <div class="logo">      
                    <h1><a href="<?php echo base_url(); ?>">SPITECH&trade;</a></h1>
          <!--        <a href="index.html"><img src="<?php site_assets() ?>img/logo.png" alt="" class="img-fluid"></a>-->
                </div>

                <?php include_once 'menu.php'; ?>

            </div>
        </header>