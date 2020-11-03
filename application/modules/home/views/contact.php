<?php include_once('header.php') ?>
<script>document.getElementById('contact').setAttribute('class','active');</script>
<div class="header-banner">
   <div class="container">
      <div class="header-title">
         <h2 class="text-center blue">Contact Us</h2>
      </div>
      <div class="breadcrumb text-center">
         <ul>
            <li><a href="<?php echo base_url(); ?>">Home -</a></li>
            <li class="active">Contact Us</li>
         </ul>
      </div>
   </div>
</div>

<div class="contact-page-area padding-bottom">
   <div class="container">
      <div class="row">
         <div class="body-content">
            <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12 margin-top-90">
               <form class="contact-form"  name="form1"  id="form1">
                  <fieldset style="margin-top:90px;">
                     <legend>Send Your Query</legend>
                     <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="name" name="name" placeholder="Name*"  validate="Required"  class="form-control" type="text" required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="email" name="email" placeholder="E-mail*"  validate="Required|Email"  class="form-control" type="email"  required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="mobile" name="mobile" placeholder="Mobile*"  validate="Required|Mobile"  class="form-control" type="text" required>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group">
                              <input id="subject" name="subject" placeholder="Subject" class="form-control" type="text">
                           </div>
                        </div>
                   <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-group">
                               <select class="form-control" validate="Required"  name="service" id="service">
                                    <option selected="selected" disabled="disabled">------Select Product------</option>

                                        <?php
                                        if(isset($aProduct) && is_array($aProduct) && !empty($aProduct)){
                                          foreach ($aProduct as $row)
                                          {
                                             $name=$row->caption;
                                             ?>
                                             <option value="<?php echo $name; ?>" ><?php echo $name; ?></option>
                                          <?php }} ?>
                                    
                                 </select>
                           </div>
                        </div>
          
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="form-group">
                              <textarea class="textarea form-control" validate="Required"  rows="10"  id="message" name="message" placeholder="Message*" required></textarea>
                           </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <!-- Button -->
                           <div class="form-group button-group">
                              <button type="button" class="btn-send submit-botton btn-pink" name="submit" id="submit" onclick="saveEnquiry('form1')" >Send Message</button>
                           </div>
                        </div>
                     </div>
                   
                  </fieldset>
               </form>
               <br>
            </div>
            <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12">
               <div class="contact-address">
                  <h3>Contact Information</h3>
                  <ul>
                     <li><i class="fa fa-paper-plane" aria-hidden="true"></i>14/178, 2nd Floor, Samanvaya Bhawan, Main Road
                        Vidya Nagar, Bilaspur, Chhattisgarh-495001, India 
                     </li>
                     <li><i class="fa fa-mobile fa-lg" aria-hidden="true"></i><a href="tel:9300000616" >+91-9300000616</a></li>
                     <li><i class="fa fa-envelope-o" aria-hidden="true"></i><a href="mailto:info@spitech.in">info@spitech.in</a></li>
                  </ul>
                  <div class="social-media">
                     <h3>Be Social</h3>
                     <ul>
                        <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a> <span class="blue"><a href="https://www.facebook.com/spitechws/" target="_blank">Spitec Servics</a></span></li>
                        <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a> <span class="blue"><a href="https://twitter.com/spitechws" target="_blank">spitechws</a></span></li>
                        <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a> <span class="blue"><a href="https://www.linkedin.com/in/spitechws" target="_blank">spitechws</a></span></li>
                        <li><a href="#"><i class="fa fa-skype" aria-hidden="true"></i></a><span class="blue"><a  href="skype: spitechws">spitechws</a></span></li>
                        <li><a href="#"><i class="fa fa-youtube" aria-hidden="true"></i></a><span class="blue"><a href="https://www.youtube.com/channel/UCMMd4f6_Ll9buVBu9aJPMbg" target="_blank">Spitech Web Services</a></span></li>
                     </ul>
                  </div>
               </div>
            </div>
            <div class="col-md-12 col-sm-12">               
                  
                  <iframe src="https://www.google.com/maps/d/u/2/embed?mid=1SUtjcGb3BrTZVul4JDP-LxW3iQA"width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>
               
            </div>
         </div>
      </div>
   </div>
</div>
<?php include_once('footer.php') ?>