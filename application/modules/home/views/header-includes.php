<!doctype html>
<html class="no-js" lang="en">
    <head>
        <title><?php echo $cms->page_title; ?></title>        
        <?php meta_tags($cms) ?>
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo config_item('media_url') . config_item('site_favicon') ?>">
        <link rel="stylesheet" href="<?php site_assets() ?>css/meanmenu.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/normalize.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/main.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/animate.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>fonts/flaticon.css">
        <link rel="stylesheet" href="<?php site_assets() ?>vendor/OwlCarousel/owl.carousel.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>vendor/OwlCarousel/owl.theme.default.min.css">
        <link rel="stylesheet" href="<?php site_assets() ?>vendor/slider/css/nivo-slider.css" type="text/css" />
        <link rel="stylesheet" href="<?php site_assets() ?>vendor/slider/css/preview.css" type="text/css" media="screen" />
        <link rel="stylesheet" href="<?php site_assets() ?>css/style.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/button.css">
        <link rel="stylesheet" href="<?php site_assets() ?>css/custom.css">
        <script src="<?php site_assets() ?>js/jquery-1.11.1.min.js"/>
        <script src="<?php site_assets() ?>js/bootstrap.min.js"/>      
        <script>
            var BASE_URL = '<?php echo base_url(); ?>';
            var csrf_token_name = '<?php echo $this->security->get_csrf_token_name() ?>';
            var csrf_hash = '<?php echo $this->security->get_csrf_hash() ?>';
        </script>
        <?php
        $csrf_token_name = $this->security->get_csrf_token_name();
        $csrf_hash = $this->security->get_csrf_hash();
        ?>
        <link type="text/css" href="<?php site_assets(); ?>framework/css/custom.css" rel="stylesheet"  />
        <script src="<?php site_assets(); ?>framework/js/validations.js"/>
        <script  src="<?php site_assets(); ?>framework/js/app.js"/>
        <script  src="<?php site_assets(); ?>framework/js/functions.js"/>
        <?php google_analytics(); ?> 
    </head>
    <body>