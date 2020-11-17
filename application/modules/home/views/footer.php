<a href="https://wa.me/919300000616" target="_blank"><img src="<?php site_assets() ?>images/whatsapp.png" alt="Whatsapp" class="" style="position:fixed;left: 0;top:75%;z-index: 99999;"></a>  
<div class="footer-section-area padding-top-bottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="title">
                    <h3>About Us</h3>
                </div>
                <p>SpiTech Web Services Pvt. Ltd. is a Software Product & IT Solution Provider Company that specializes in providing a complete range of Software Services and Solutions...<a  class="text-white" href="<?php echo base_url(); ?>about">Read More</a></p>

            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="title">
                    <h3>Quick Links</h3>
                </div>
                <div class="information">
                    <ul>
                        <li><a href="<?php echo base_url(); ?>terms-conditions">Service Terms & Conditions</a></li>
                        <li><a href="<?php echo base_url(); ?>privacy-policy">Privacy Policy</a></li>
                        <li><a href="<?php echo base_url(); ?>refund-policy">Refund Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="title">
                    <h3>Our Products</h3>
                </div>
                <div class="our-service">
                    <ul>
                        <?php
                        if (isset($aProduct) && is_array($aProduct) && !empty($aProduct)) {
                            foreach ($aProduct as $row) {
                                $name = get_substing($row->caption,35);
                                ?>
                                <li><a href="<?php echo base_url() ?>product-details?product=<?php echo base64_encode($row->product_id); ?>"><?php echo $name; ?></a></li>
                                <?php
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="title">
                    <h3>Useful Links</h3>
                </div>
                <div class="popular-post">
                    <ul>
                        <li><a href="<?php echo base_url(); ?>">Get a Quote</a></li>
                        <li><a href="<?php echo base_url(); ?>become-reseller">Become a Reseller</a></li>
                        <li><a href="<?php echo base_url(); ?>become-reseller">Contact Us</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- Footer section End Here --> 
<!-- Copyright section Start Here -->
<div class="copy-right-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                <div class="copy-right">
                    <p><big>&copy;</big>2012-2020 <a href="https://spitech.in/">SpiTech Web Services Pvt. Ltd.</a> &nbsp;- All rights reserved.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                <div class="social-media">
                    <ul>
                        <li><a href="https://wa.me/919300000616" target="_blank"><i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo config_item('facebook'); ?>" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo config_item('twitter'); ?>" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo config_item('linkdin'); ?>" target="_blank"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                        <li><a href="<?php echo config_item('youtube'); ?>" target="_blank"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Copyright section End Here -->
</div>
<!-- Preloader Start Here -->
<div id="preloader"></div>
<!-- Preloader End Here --> 
<?php include_once('footer-includes.php') ?>