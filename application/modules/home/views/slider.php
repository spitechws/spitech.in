<div class="slider-default" style="background:#F5F5F5;">
   <div class="bend niceties preview-1">
      <div id="ensign-nivoslider-3" class="slides" >
         <?php
            if(isset($aBanner) && is_array($aBanner) && !empty($aBanner)){
              $a=1;
              foreach($aBanner as $row) {       
            $image=base_url().'media/'.$row->image;
             //debug($aBanner);
            ?>

         <img src="<?php echo $image; ?>" alt="<?php echo $row->caption; ?>" title="#slider-direction-<?php echo $a; ?>"/>
         <?php $a++; }}?> 
      </div>
      <?php
         if(isset($aBanner) && is_array($aBanner) && !empty($aBanner)){
           $a=1;
           foreach($aBanner as $row) {       
         $image=base_url().'media/'.$row->image;
       
         ?>
      <div id="slider-direction-<?php echo $a; ?>" class="t-cn slider-direction">
         <div class="slider-content s-tb slide-<?php echo $a; ?> container">
            <div class="title-container s-tb-c">
               <div class="row">
                  <div class="col-md-8">
                     <br> <br> 
                     <h1 class="slider-title"><?php echo $row->caption; ?></h1>
                     <?php /*<h4 class="slider-sub-title hide"><?php echo $row->subtitle;  ?></h4> */?>
                     <p class="slider-desc"><?php echo $row->short_description; ?></p>
                     <div class="slider-btn-area"> <a href="<?php echo base_url(); ?>product" class="ghost-btn btn-pink">Get Started</a> </div>
                  </div>
                  <div class="col-md-4">
                     <div class="single-sidebar well">
                        <h3>Get A Quote</h3>
                        <form class="get-quote" name="form1"  id="form1">
                           <fieldset>
                              <div class="form-group">
                                 <input name="name" id="name" placeholder="Name" validate="Required" class="form-control input-md" type="text">
                              </div>
                              <div class="form-group">
                                 <input name="email" id="email" placeholder="E-mail"  validate="Required|Email"  class="form-control input-md" type="email">
                              </div>
                              <div class="form-group">
                                 <input name="mobile" id="mobile"   placeholder="Mobile"  validate="Required|Mobile"  class="form-control input-md" type="text">
                              </div>
                              <div class="form-group" >
                                 <select class="form-control input-md"  validate="Required"  name="service" id="service">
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
                              <div class="form-group">
                                 <textarea name="textarea" id="message" name="message" placeholder="Message" class="form-control input-md" rows="3"></textarea>
                              </div>
                              <div class="form-group send-button">
                                 <button type="button" name="submit" id="submit" class="btn-read-more-fill btn-send btn-pink"  onclick="saveQuote('form1')">Get a Quote</button>
                              </div>
                           </fieldset>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php $a++; }}?> 
   </div>
</div>