<?php
include_once('header.php');
?>
<section id="hero" class="clearfix">
    <div class="container" data-aos="fade-up">

        <div class="hero-img" data-aos="zoom-out" data-aos-delay="200">
            <img src="<?php site_assets() ?>img/hero-img.svg" alt="" class="img-fluid">
        </div>

        <div class="hero-info" data-aos="zoom-in" data-aos-delay="100">
            <h2>We provide<br><span>IT solutions</span><br>for your business!</h2>
            <div>
                <a href="#contact" class="btn-get-started scrollto">Get Call Back</a>
                <a href="#services" class="btn-services scrollto">Our Services</a>
            </div>
        </div>

    </div>
</section>

<main id="main">
    <?php include_once 'about.php'; ?>
    <?php include_once 'service.php'; ?>  
    <?php //include_once 'why-us.php'; ?> 
    <?php //include_once 'portfolio.php'; ?> 
    <?php //include_once 'testimonials.php'; ?> 
    <?php //include_once 'team.php'; ?> 
    <?php //include_once 'clients.php'; ?> 
    <?php include_once 'contact.php'; ?> 
</main>
<?php
include_once('footer.php');
?>
  