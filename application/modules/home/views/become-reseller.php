<?php include_once('header.php') ?>
<script>document.getElementById('reseller').setAttribute('class','active');</script>
<div class="header-banner">
   <div class="container">
      <div class="header-title">
         <h2 class="text-center blue">Become a Reseller</h2>
      </div>
      <div class="breadcrumb text-center">
         <ul>
            <li><a href="<?php echo base_url(); ?>">Home -</a></li>
            <li class="active">Become a Reseller</li>
         </ul>
      </div>
   </div>
</div>
<div class="our-extream-service">
   <div class="container">
      <div class="row">
         <div class="title-section">
            <h3>Become a Reseller</h3>
            <p>Become a reseller and help your business grow.</p>
         </div>
         <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            <div class="single-service">
               <div class="pull-left icon color1">
                  <a href="#"><i class="flaticon-handshake"></i></a>
               </div>
               <div class="media-body content">
                  <h3><a href="#">Ease of Business</a></h3>
                  <p>Smply dummy text of the printing and typesetting deas been the industry's standard dum ever since the when unknown.</p>
               </div>
            </div>
         </div>
         <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            <div class="single-service">
               <div class="pull-left icon color2">
                  <a href="#"><i class="flaticon-target"></i></a>
               </div>
               <div class="media-body content">
                  <h3><a href="#">Growth & Revenue</a></h3>
                  <p>Smply dummy text of the printing and typesetting deas been the industry's standard dum ever since the when unknown.</p>
               </div>
            </div>
         </div>
         <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            <div class="single-service">
               <div class="pull-left icon color3">
                  <a href="#"><i class="flaticon-arrows"></i></a>
               </div>
               <div class="media-body content">
                  <h3><a href="#">Better Control</a></h3>
                  <p>Smply dummy text of the printing and typesetting deas been the industry's standard dum ever since the when unknown.</p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="contact-page-area padding-bottom">
   <div class="container">
      <div class="row">
         <div class="body-content">
            <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
               <img src="<?php site_assets()?>images/become-seller.png" alt="Become a Seller" class="img-responsive">
            </div>
            <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12">
               <form class="contact-form contact-form-1"  role="form">
                  <fieldset>
                     <legend>Registration Form</legend>
                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-group" >
                              <select class="form-control">
                                 <option selected="selected" disabled="disabled">------Tell Us About Yourself------</option>
                                 <option value="Option 1">Option 1</option>
                                 <option value="Option 2">Option 2</option>
                                 <option value="Option 3">Option 3</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="name" name="name" placeholder="Your Full Name*" class="form-control" type="text" required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="mobile" name="mobile" placeholder="Your Contact Number*" class="form-control" type="text" required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="email" name="email" placeholder="Your E-mail Address*" class="form-control" type="email"  required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="company" name="company" placeholder="Company Name*" class="form-control" type="text">
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="city" name="city" placeholder="City" class="form-control" type="name"  required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="state" name="state" placeholder="State" class="form-control" type="text"  >
                           </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-group">
                              <textarea class="textarea form-control" rows="4" id="address" name="address" placeholder="Address*" required></textarea>
                           </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-group">
                              <textarea class="textarea form-control" rows="4" id="msg" name="msg" placeholder="Message*" required></textarea>
                           </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <!-- Button -->
                           <div class="form-group button-group">
                              <button type="submit" name="submit" id="submit" class="btn-send submit-botton">Become Reseller</button>
                           </div>
                        </div>
                     </div>
                     <div class='form-response'></div>
                  </fieldset>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
</div>
<?php include_once('footer.php') ?>