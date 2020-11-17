<!doctype html>
<html class="no-js" lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title><?php echo $cms->page_title;?></title>
<meta name="description" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php meta_tags($cms)?>
<link rel="shortcut icon" type="image/x-icon" href="<?php echo config_item('media_url').config_item('site_favicon')?>">
<link rel="stylesheet" href="<?php site_assets()?>css/meanmenu.min.css">
<link rel="stylesheet" href="<?php site_assets()?>css/normalize.css">
<link rel="stylesheet" href="<?php site_assets()?>css/main.css">
<link rel="stylesheet" href="<?php site_assets()?>css/bootstrap.min.css">
<link rel="stylesheet" href="<?php site_assets()?>css/font-awesome.min.css">
<link rel="stylesheet" href="<?php site_assets()?>css/animate.min.css">
<link rel="stylesheet" href="<?php site_assets()?>fonts/flaticon.css">
<link rel="stylesheet" href="<?php site_assets()?>vendor/OwlCarousel/owl.carousel.min.css">
<link rel="stylesheet" href="<?php site_assets()?>vendor/OwlCarousel/owl.theme.default.min.css">
<link rel="stylesheet" href="<?php site_assets()?>vendor/slider/css/nivo-slider.css" type="text/css" />
<link rel="stylesheet" href="<?php site_assets()?>vendor/slider/css/preview.css" type="text/css" media="screen" />
<link rel="stylesheet" href="<?php site_assets()?>css/style.css">
<link rel="stylesheet" href="<?php site_assets()?>css/button.css">
<link rel="stylesheet" href="<?php site_assets()?>css/custom.css">
<script src="<?php site_assets()?>js/jquery-1.11.1.min.js" type="text/javascript"></script> 
<script src="<?php site_assets()?>js/bootstrap.min.js" type="text/javascript"></script> 
<script type="text/javascript">
	var BASE_URL='<?php echo base_url();?>';
	var csrf_token_name='<?php echo $this->security->get_csrf_token_name()?>';
	var csrf_hash='<?php echo $this->security->get_csrf_hash()?>';
</script>
<?php 
$csrf_token_name=$this->security->get_csrf_token_name();
$csrf_hash=$this->security->get_csrf_hash();
?>
<link type="text/css" href="<?php site_assets();?>framework/css/custom.css" rel="stylesheet"  />
<script type="text/javascript" src="<?php site_assets();?>framework/js/validations.js"></script>
<script type="text/javascript" src="<?php site_assets();?>framework/js/app.js"></script>
<script type="text/javascript" src="<?php site_assets();?>framework/js/functions.js"></script>
<?php google_analytics();?> 
</head>
<body>