<nav id="navbar" class="navbar">
    <ul>
        <li><a class="nav-link scrollto active" href="<?php echo base_url() ?>">Home</a></li>
        <li><a class="nav-link scrollto" href="<?php echo base_url() ?>#about">About Us</a></li>        
        <li class="dropdown"><a href="#"><span>Products</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
                <?php
                if (isset($aProductLink) && is_array($aProductLink) && !empty($aProductLink)) {
                    foreach ($aProductLink as $row) {
                        ?>
                        <li><a href="<?php echo base_url() ?>product-details?product_id=<?php echo $row->product_id; ?>"><?php echo $row->caption; ?></a></li>       
                        <?php
                    }
                }
                ?>
            </ul>
        </li>
        <li><a class="nav-link scrollto" href="<?php echo base_url() ?>#services">Services</a></li>
<!--        <li><a class="nav-link scrollto " href="<?php echo base_url() ?>#portfolio">Portfolio</a></li>
        <li><a class="nav-link scrollto" href="<?php echo base_url() ?>#team">Team</a></li>
        <li><a class="nav-link scrollto" href="<?php echo base_url() ?>career">Career</a></li>        -->
        <li><a class="nav-link scrollto" href="<?php echo base_url() ?>#contact">Contact</a></li>
    </ul>
    <i class="bi bi-list mobile-nav-toggle"></i>
</nav>