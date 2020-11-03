<?php include_once('header.php') ?>
  <script>document.getElementById('product').setAttribute('class','active');</script>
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
  <div class="blog-layout-standard padding-top-bottom">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 col-md-9 col-sm-8 col-xs-12">
          <div class="body-content">
    <?php
          if(isset($aProduct) && is_array($aProduct) && !empty($aProduct)){
            foreach ($aProduct as $row)
            {
               $name=$row->caption;
               $image=base_url().'media/'.$row->image;
          
  ?>
            <div class="single-category-blog">
              <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3">
                  <div class="blog-image"> <a href="product-details.php">
                    <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" title="<?php echo $name; ?>" class="img-responsive product-thumb"></a> </div>
                </div>
                <div class="col-lg-9 col-md-9 col-sm-9">
                  <div class="blog-content">
                    <h3><a href="product-details.php"><?php echo $name; ?></a></h3>
                    <p><?php echo substr($row->description, 0, 270)?>...</p>
                    <a class="my-btn btn-green" href="<?php echo base_url()?>product-details?product=<?php echo base64_encode($row->product_id);?>">View Details &nbsp;<i class="fa fa-angle-double-right"></i></a> <a class="my-btn btn-orange" href="<?php echo base_url(); ?>contact"><i class="fa fa-question-circle"></i>&nbsp;&nbsp;Enquiry</a>  </div>
                </div>
              </div>
            </div>
             <?php } } ?>

         </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
          <?php include_once('product-sidebar.php'); ?>
          <script>document.getElementById('p1').setAttribute('class','active');</script> 
        </div>
      </div>
    </div>
  </div>
  <?php include_once('footer.php') ?>