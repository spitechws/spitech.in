<?php include_once 'header.php'; ?>

<!-- ======= Header ======= -->
<header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex justify-content-between">

        <div class="logo">         
            <a href="<?php echo base_url();?>"><img src="<?php site_assets() ?>img/logo.png" alt="" class="img-fluid"></a>
        </div>

        <?php include_once 'menu.php'; ?>

    </div>
</header>

<main id="main">
    <section class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2><?php ?></h2>
                <ol>
                    <li><a href="index.html">Home</a></li>
                    <li>Inner Page</li>
                </ol>
            </div>

        </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page pt-4">
        <div class="container">
            <p>
                Example inner page template
            </p>
        </div>
    </section>

</main><!-- End #main -->

<?php include_once 'footer.php'; ?>