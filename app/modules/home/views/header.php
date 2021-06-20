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
    </head>

    <body>
        <header id="header" class="fixed-top d-flex align-items-center">
            <div class="container d-flex justify-content-between">

                <div class="logo">      
                    <h1><a href="<?php echo base_url();?>">SPITECH&trade;</a></h1>
          <!--        <a href="index.html"><img src="<?php site_assets() ?>img/logo.png" alt="" class="img-fluid"></a>-->
                </div>

                <?php include_once 'menu.php'; ?>

            </div>
        </header>