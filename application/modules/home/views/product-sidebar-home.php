<div class="right-sidebar">
    <div class="single-sidebar">
        <h3>All Products</h3>
        <ul class="service-menu">
            <?php
            if (isset($aProduct) && is_array($aProduct) && !empty($aProduct)) {
                foreach ($aProduct as $row) {
                    $name = $row->caption;
                    ?>
                    <li><a href="<?php echo base_url() ?>product-details?product=<?php echo base64_encode($row->product_id); ?>"><?php echo $name; ?></a></li>
                    <?php
                }
            }
            ?>
        </ul>
    </div>
</div>
