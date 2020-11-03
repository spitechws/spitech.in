<?php include_once('header.php') ?>
<script>document.getElementById('home').setAttribute('class', 'active');</script>
<?php include_once('slider.php') ?>
<div class="blog-layout-standard padding-top-bottom">
    <div class="container">
        <div class="title-section">
            <h2 class="text-uppercase"><span>Our Products</span></h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="body-content">
                    <?php
                    if (isset($aProductlist) && is_array($aProductlist) && !empty($aProductlist)) {
                        foreach ($aProductlist as $row) {
                            $name = $row->caption;
                            $image = base_url() . 'media/' . $row->image;
                            $details_url = base_url() . 'product-details?product=' . base64_encode($row->product_id);
                            ?>
                            <div class="single-category-blog">
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3">
                                        <div class="blog-image"> <a href="<?php echo $details_url ?>">
                                                <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" title="<?php echo $name; ?>" class="img-responsive product-thumb"></a> </div>
                                    </div>
                                    <div class="col-lg-9 col-md-9 col-sm-9">
                                        <div class="blog-content">
                                            <h3><a href="<?php echo $details_url ?>"><?php echo $name; ?></a></h3>
                                            <p><?php echo substr($row->description, 0, 270) ?>...</p>
                                            <a class="my-btn btn-green" href="<?php echo $details_url ?>">View Details &nbsp;<i class="fa fa-angle-double-right"></i></a> <a class="my-btn btn-orange" href="<?php echo base_url(); ?>contact"><i class="fa fa-question-circle"></i>&nbsp;&nbsp;Enquiry</a>  </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>

                </div>
            </div>
           
        </div>
    </div>
</div>
<div class="case-studies-details">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="body-content">
                    <div class="media-body content">
                        <div class="title-section">
                            <h2 class="text-uppercase"><span>Our Premium Clients</span></h2>
                        </div>

                    </div>
                    <div class="row">
                        <?php
                        if (isset($aClient) && is_array($aClient) && !empty($aClient)) {
                            foreach ($aClient as $row) {
                                $image = base_url() . 'media/' . $row->image;
                                $title = $row->caption;
                                $link = $row->link;
                                ?>             
                                <div class="col-md-3">
                                    <div class="client-box"> 
                                        <a href="<?php echo $link; ?>" target="_blank" >
                                            <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>" class="img-responsive center-block client-img" />
                                            <h5 class="text-center client-title"><?php echo $title; ?></h5>
                                        </a>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <br>
                    <br>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once('footer.php') ?>