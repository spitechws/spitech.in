<?php include_once('header.php') ?>
<script>document.getElementById('<?php echo $cms->menu; ?>').setAttribute('class','active');</script>
<div class="header-banner">
   <div class="container">
      <div class="header-title">
         <h2 class="text-center blue"><?php echo $cms->page_title; ?></h2>
      </div>
      <div class="breadcrumb text-center">
         <ul>
            <li><a href="<?php echo base_url(); ?>">Home -</a></li>
            <li class="active"><?php echo $cms->page_title; ?></li>
         </ul>
      </div>
   </div>
</div>
<div class="case-studies-details padding-top-bottom">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="body-content">
               <div class="media-body content description">
                  <h3 class="text-uppercase purple"><?php echo $cms->page_title; ?></h3>
                  <?php echo html_entity_decode($cms->page_content); ?>     
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php include_once('footer.php') ?>