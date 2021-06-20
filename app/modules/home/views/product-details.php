<?php include_once('header.php') ?>
<?php include_once('breadcrumbs.php') ?>
<?php if (isset($aProductDetails->product_id)) { ?>
    <section id="portfolio-details" class="portfolio-details">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="portfolio-details-slider swiper-container">
                        <div class="swiper-wrapper align-items-center">
                            <div class="swiper-slide">
                                <img src="<?php echo base_url(); ?>media/<?php echo $aProductDetails->image ?>" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="<?php echo base_url(); ?>media/<?php echo $aProductDetails->image ?>" alt="">
                            </div>
                            <div class="swiper-slide">
                                <img src="<?php echo base_url(); ?>media/<?php echo $aProductDetails->image ?>" alt="">
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                    <div class="portfolio-description">
                        <h2>Description:</h2>
                        <?php echo $aProductDetails->description; ?>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="portfolio-info">
                        <h3><?php echo $aProductDetails->caption; ?></h3>
                        <ul>
                            <li><strong>Category</strong>: Online Software</li>                            
                            <li><strong>Price </strong>: Rs. <?php echo $aProductDetails->price; ?></li>
                            <?php
                            if ($aProductDetails->demo_url != "") {
                                $url = $aProductDetails->demo_url;
                                ?>
                                <li><strong>Demo URL</strong>: <a href="<?php echo $url; ?>" target="_blank"><?php echo $url; ?></a></li>
                            <?php } ?>         
                            <?php if ($aProductDetails->note != "") { ?>
                                <li><strong>Note</strong>: <?php echo $aProductDetails->note; ?></li>
                            <?php } ?>
                        </ul>
                    </div>

                </div>

            </div>

        </div>
    </section>
<?php } else { ?>

<?php } ?>
<?php include_once('footer.php') ?>