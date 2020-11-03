<?php include_once('header.php') ?>
<script>document.getElementById('product').setAttribute('class', 'active');</script>
<?php
if (isset($aProductDetails) && is_object($aProductDetails) && !empty($aProductDetails)) {
    $product_id = $aProductDetails->product_id;
    $product_name = $aProductDetails->caption;
    $image = $aProductDetails->image;
    $description = $aProductDetails->description;
    $note = $aProductDetails->note;
    $price = $aProductDetails->price;
    if ($image != '') {
        $image = base_url() . 'media/' . $image;
        $image = '<img src="' . $image . '" class="\" alt="' . $product_name . '"  />';
    }
}
?>
<div class="header-banner">
    <div class="container">
        <div class="header-title">
            <h2 class="text-center blue">Products</h2>
        </div>
        <div class="breadcrumb text-center">
            <ul>
                <li><a href="<?php echo base_url(); ?>">Home -</a></li>
                <li class="active">Products</li>
            </ul>
        </div>
    </div>
</div>
<!-- Header banner End Here -->

<div class="product-single-area padding-top-bottom">
    <div class="container">
        <div class="row">
            <!-- Main body Start Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="body-content">
                    <div class="single-product">
                        <div class="col-lg-4 col-md-4 col-sm-4 product-image">                            
                            <div class="tab-content">

                                <div class="overlayer"></div>
                                <a href="single-product.html" class="zoom ex"> 
                                    <?php echo $image; ?>
                                    <div class="overlayer"></div>
                                </a>



                            </div>
                            <?php include_once('product-sidebar-home.php'); ?>
                        </div>
                        <div class="col-lg-7 col-md-7 col-sm-7 product-content">
                            <div class="product-detail-area">
                                <h3><?php echo $product_name; ?></h3>                                           
                                <div class="regular-price">
                                    <span class="product-price purple"><i class="fa fa-rupee pink"></i>&nbsp;<?php echo $price; ?></span>
                                </div>
                                <div class="sku">
                                    <span class="blue"><?php echo $note; ?></span>
                                </div>
                                <div class="detail-short-des description">
                                    <p><?php echo $description; ?></p>
                                </div>




                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Main body End Here -->
            <!-- Sidebar Start Here -->

            <!-- Sidebar End Here -->
        </div>
    </div>
</div>
<?php include_once('footer.php') ?>