<?php include_once(module_path('admin') . 'partials/header-admin.php'); ?>	
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">			
    <?php get_breadcrumb($breadcrumb) ?>		

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading"><?php echo $title; ?> : <?php echo lang('Manage') ?></div>
                <div class="panel-body">
                    <?php
                    $edit_id = 0;
                    $activeClass = '';
                    if (isset($aContentInfo->product_id)) {
                        $edit_id = $aContentInfo->product_id;
                        $activeClass = 'hide';
                    }
                    $attribute = array("id" => "form1", "method" => "post", "class" => "form-horizontal");
                    echo form_open_multipart('', $attribute);
                    echo form_hidden('product_id', $edit_id);
                    ?>
                    <fieldset>	
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-3"><?php show_message() ?></div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo lang('Image') ?>
                                <span class="required">*</span></label>
                            <div class="col-md-3 image-upload" title="<?php echo lang('Click on image to browse image') ?>">
                                <?php
                                $image = '';
                                $validate_image = 'validate="Required"';
                                if (isset($_POST['image'])) {
                                    $image = $_POST['image'];
                                } else if (isset($aContentInfo->image)) {
                                    $image = $aContentInfo->image;
                                    $validate_image = '';
                                }
                                ?>
                                <label for="image">
                                    <?php
                                    $attribute = array('id' => 'image_preview', 'class' => 'img-responsive', 'alt' => $caption);
                                    show_image($image, $attribute);
                                    ?>
                                </label>									
                                <input id="image" name="image" onchange="previewImg(this, 'image_preview')" <?php echo $validate_image ?> type="file">
                                <div class="text-hint"><?php echo lang('Click on image to browse image') ?></div>
                                <div class="error" id="error_image"></div>
                            </div>																
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo lang('Product Name') ?>
                                <span class="required">*</span></label>
                            <div class="col-md-6">
                                <?php
                                $caption = '';
                                if (isset($_POST['caption'])) {
                                    $caption = $_POST['caption'];
                                } else if (isset($aContentInfo->caption)) {
                                    $caption = $aContentInfo->caption;
                                }
                                ?>
                                <input id="caption" name="caption" validate="Required" type="text" placeholder="<?php echo lang('Product Name') ?>" class="form-control" value="<?php echo $caption ?>">
                                <div class="error" id="error_caption"></div>
                            </div>
                        </div>	
                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo lang('Price') ?>
                                <span class="required">*</span></label>
                            <div class="col-md-6">
                                <?php
                                $price = '';
                                if (isset($_POST['price'])) {
                                    $price = $_POST['price'];
                                } else if (isset($aContentInfo->price)) {
                                    $price = $aContentInfo->price;
                                }
                                ?>
                                <input id="price" name="price" validate="Required" type="text" placeholder="<?php echo lang('Price') ?>" class="form-control" value="<?php echo $price ?>">
                                <div class="error" id="error_price"></div>
                            </div>
                        </div>		

                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo lang('Note') ?>
                            </label>
                            <div class="col-md-6">
                                <?php
                                $note = '';
                                if (isset($_POST['note'])) {
                                    $note = $_POST['note'];
                                } else if (isset($aContentInfo->note)) {
                                    $note = $aContentInfo->note;
                                }
                                ?>
                                <input id="note" name="note"  type="text" placeholder="<?php echo lang('Note') ?>" class="form-control" value="<?php echo $note ?>">
                                <div class="error" id="error_note"></div>
                            </div>
                        </div>	

                        <div class="form-group">
                            <label class="col-md-3 control-label">Demo URL
                            </label>
                            <div class="col-md-6">
                                <?php
                                $demo_url = '';
                                if (isset($_POST['demo_url'])) {
                                    $demo_url = $_POST['demo_url'];
                                } else if (isset($aContentInfo->demo_url)) {
                                    $demo_url = $aContentInfo->demo_url;
                                }
                                ?>
                                <input id="demo_url" name="demo_url"  type="text"  class="form-control" value="<?php echo $demo_url ?>">
                                <div class="error" id="error_demo_url"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Product Details
                            </label>
                            <div class="col-md-6">
                                <?php
                                $description = '';
                                if (isset($_POST['description'])) {
                                    $description = $_POST['description'];
                                } else if (isset($aContentInfo->description)) {
                                    $description = $aContentInfo->description;
                                }
                                ?>
                                <textarea id="description" name="description" placeholder="<?php echo lang('Product Details') ?>" class="form-control"><?php echo $description ?></textarea>
                                <?php full_ckeditor('description', '700px', '700px'); ?>
                                <div class="error" id="error_description"></div>
                            </div>
                        </div>					

                        <div class="form-group">
                            <label class="col-md-3 control-label"><?php echo lang('Status') ?></label>
                            <div class="col-md-3">
                                <?php
                                $status = '';
                                if (isset($_POST['status'])) {
                                    $status = $_POST['status'];
                                } else if (isset($aContentInfo->status)) {
                                    $status = $aContentInfo->status;
                                }
                                $aOption = status();
                                $attribute = 'id="status" class="form-control"';
                                echo form_dropdown('status', $aOption, $status, $attribute);
                                ?>									
                            </div>
                        </div>

                        <!-- Form actions -->
                        <div class="form-group" >
                            <div class="col-md-3">
                            </div>
                            <div class="col-md-9 error" id="errorMessages">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-3">
                                <input type="hidden" name="submitform" id="submitform" value="submit">	
                                <button type="button" onclick="formValidate('form1')" class="btn btn-primary btn-md"><?php echo lang('Save') ?></button>
                                &nbsp;&nbsp;&nbsp;
                                <button type="button" class="btn btn-danger btn-md" onclick="history.go(-1)"><?php echo lang('Cancel') ?></button>
                            </div>
                        </div>
                    </fieldset>
                    <?php echo form_close(); ?>		
                </div>
            </div>
        </div>
    </div><!--/.row-->
</div>	<!--/.main-->	
<?php include_once(module_path('admin') . 'partials/footer-js.php'); ?>			
<?php include_once(module_path('admin') . 'partials/footer-admin.php'); ?>
