<section class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?php echo $cms->page_title ?></h2>
            <?php
            if (isset($breadcrumb) && is_array($breadcrumb) && !empty($breadcrumb)) {
                get_breadcrumb($breadcrumb, 0);
            }
            ?>
            
        </div>

    </div>
</section>