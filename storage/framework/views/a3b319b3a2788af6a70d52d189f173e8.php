<!--==============================
    Header Area
  ==============================-->
<header class="vs-header header-layout1">
    <!-- Desktop Header Top -->
    <div class="header-top d-none d-md-block">
        <div class="container">
            <div class="row justify-content-md-between justify-content-center align-items-center">
                <div class="col-auto">
                    <div class="header-links d-md-inline d-none">
                        <ul>
                            <li class="d-lg-inline d-none"><i class="fas fa-map-marker-alt"></i><a href="#">14/178,
                                    Samanvaya Bhawan, Bilaspur, CG</a></li>
                            <li><i class="fas fa-envelope"></i><a href="mailto:info@spitech.in">info@spitech.in</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-right">
                        <!-- Search Icon -->
                       
                        
                        <div class="header-social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Marquee -->
    <div class="mobile-marquee d-md-none">
        <div class="marquee-content">
            <span> Spitech Web Services - Leading IT, AI & Digital Marketing Solutions in Bilaspur</span>
          
        </div>
    </div>
    <div class="sticky-wrapper header-bottom">
        <div class="sticky-active">
            <div class="container">
                <div class="menu-top">
                    <div class="row justify-content-between align-items-center gx-sm-0">
                        <div class="col-auto">
                            <div class="header-logo">
                                <a href="<?php echo e(route('home')); ?>"><img
                                        src="<?php echo e(asset('storage/' . \App\Helpers\SiteSettings::get('logo', 'assets/img/spitech/logo.png'))); ?>"
                                        alt="<?php echo e(\App\Helpers\SiteSettings::get('website_name', 'SpiTech Web Services')); ?>"
                                        class="logo"></a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <?php
                                $serviceCategories = \App\Models\ServiceCategory::getMegamenuStructure();
                            ?>

                            <nav class="main-menu menu-style1 d-none d-lg-block">
                                <ul>
                                    <li class="menu-item-has-children active">
                                        <a href="<?php echo e(route('home')); ?>">Home</a>
                                    </li>

                                    
                                    <li class="menu-item-has-children tcs-mega-menu-wrap">
                                        <a href="#">Who we are <i class="fas fa-chevron-down"></i></a>
                                        <div class="tcs-mega-menu">
                                            <div class="tcs-mega-menu-inner">
                                                <div class="tcs-mega-intro">
                                                    <h3>Discover<br>SpiTech</h3>
                                                    <p>We deliver excellence and create value for customers through
                                                        innovative technology solutions.</p>
                                                    <a href="<?php echo e(route('about-us')); ?>" class="tcs-intro-link">Explore
                                                        More <i class="fas fa-arrow-right"></i></a>
                                                </div>
                                                <div class="tcs-mega-left">
                                                    <ul class="tcs-parent-cats">
                                                        <li class="active" data-target="about-us"><a
                                                                href="<?php echo e(route('about-us')); ?>">About Us <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                        <li data-target="our-team"><a href="<?php echo e(route('our-team')); ?>">Our
                                                                Team <i class="fas fa-chevron-right"></i></a></li>
                                                        <?php
                                                            $industries = \App\Models\Industry::where('is_active', true)
                                                                ->orderBy('order')
                                                                ->limit(4)
                                                                ->get();
                                                        ?>
                                                        <?php if($industries->count() > 0): ?>
                                                        <li class="menu-item-has-children" data-target="industries-dropdown">
                                                            <a href="#">Industries <i class="fas fa-chevron-right"></i></a>
                                                        </li>
                                                        <?php endif; ?>
                                                        <li data-target="culture"><a
                                                                href="<?php echo e(route('our-culture')); ?>">Culture <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                    </ul>
                                                </div>
                                                <div class="tcs-mega-right">
                                                    <div class="tcs-sub-cats active" id="about-us">
                                                        <div class="tcs-cards-grid">
                                                            <a href="<?php echo e(route('about-us')); ?>" class="tcs-card"><i
                                                                    class="fas fa-building"></i><span>Company
                                                                    Overview</span></a>
                                                            <a href="<?php echo e(route('about-us')); ?>" class="tcs-card"><i
                                                                    class="fas fa-history"></i><span>Our
                                                                    Story</span></a>
                                                            <a href="<?php echo e(route('about-us')); ?>" class="tcs-card"><i
                                                                    class="fas fa-bullseye"></i><span>Mission &
                                                                    Vision</span></a>
                                                            <a href="<?php echo e(route('about-us')); ?>" class="tcs-card"><i
                                                                    class="fas fa-gem"></i><span>Core Values</span></a>
                                                            <a href="<?php echo e(route('about-us')); ?>" class="tcs-card"><i
                                                                    class="fas fa-star"></i><span>Why Choose
                                                                    Us</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="our-team">
                                                        <div class="tcs-cards-grid">
                                                            <a href="<?php echo e(route('our-team')); ?>" class="tcs-card"><i
                                                                    class="fas fa-crown"></i><span>Leadership</span></a>
                                                            <a href="<?php echo e(route('our-team')); ?>" class="tcs-card"><i
                                                                    class="fas fa-code"></i><span>Development
                                                                    Team</span></a>
                                                            <a href="<?php echo e(route('our-team')); ?>" class="tcs-card"><i
                                                                    class="fas fa-paint-brush"></i><span>Design
                                                                    Team</span></a>
                                                            <a href="<?php echo e(route('our-team')); ?>" class="tcs-card"><i
                                                                    class="fas fa-bullhorn"></i><span>Marketing
                                                                    Team</span></a>
                                                            <a href="<?php echo e(route('careers')); ?>" class="tcs-card"><i
                                                                    class="fas fa-user-plus"></i><span>Join Our
                                                                    Team</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="culture">
                                                        <div class="tcs-cards-grid">
                                                            <a href="<?php echo e(route('our-culture')); ?>#environment"
                                                                class="tcs-card"><i
                                                                    class="fas fa-laptop-code"></i><span>Work
                                                                    Environment</span></a>
                                                            <a href="<?php echo e(route('our-culture')); ?>#learning"
                                                                class="tcs-card"><i
                                                                    class="fas fa-book-reader"></i><span>Learning &
                                                                    Development</span></a>
                                                            <a href="<?php echo e(route('our-culture')); ?>#events" class="tcs-card"><i
                                                                    class="fas fa-users"></i><span>Team
                                                                    Events</span></a>
                                                            <a href="<?php echo e(route('our-culture')); ?>#diversity"
                                                                class="tcs-card"><i
                                                                    class="fas fa-hands-helping"></i><span>Diversity &
                                                                    Inclusion</span></a>
                                                            <a href="<?php echo e(route('our-culture')); ?>#csr"
                                                                class="tcs-card"><i class="fas fa-leaf"></i><span>CSR
                                                                    Activities</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="industries-dropdown">
                                                        <div class="tcs-cards-grid">
                                                            <?php $__currentLoopData = $industries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <a href="<?php echo e(route('industry-details', $industry->slug)); ?>" class="tcs-card">
                                                                <?php if($industry->icon_class): ?>
                                                                    <i class="<?php echo e($industry->icon_class); ?>"></i>
                                                                <?php else: ?>
                                                                    <i class="bi bi-building"></i>
                                                                <?php endif; ?>
                                                                <span><?php echo e($industry->name); ?></span>
                                                            </a>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    
                                    <?php if($serviceCategories->isNotEmpty()): ?>
                                        <li class="menu-item-has-children tcs-mega-menu-wrap">
                                            <a href="#">Services <i class="fas fa-chevron-down"></i></a>
                                            <div class="tcs-mega-menu">
                                                <div class="tcs-mega-menu-inner">
                                                    <div class="tcs-mega-intro">
                                                        <h3>Our<br>Services</h3>
                                                        <p>Comprehensive digital solutions to transform your business
                                                            and drive growth.</p>
                                                        <a href="<?php echo e(url('/services')); ?>" class="tcs-intro-link">View
                                                            All Services <i class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                    <div class="tcs-mega-left">
                                                        <ul class="tcs-parent-cats">
                                                            <?php $__currentLoopData = $serviceCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li data-target="<?php echo e($category->slug); ?>"
                                                                    class="<?php echo e($index === 0 ? 'active' : ''); ?>">
                                                                    <a href="#<?php echo e($category->slug); ?>"><?php echo e($category->name); ?>

                                                                        <i class="fas fa-chevron-right"></i></a>
                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ul>
                                                    </div>
                                                    <div class="tcs-mega-right">
                                                        <?php $__currentLoopData = $serviceCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="tcs-sub-cats <?php echo e($index === 0 ? 'active' : ''); ?>"
                                                                id="<?php echo e($category->slug); ?>">
                                                                <div class="tcs-cards-grid">
                                                                    <?php $__empty_1 = true; $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                                        <?php if($childCategory->services->isNotEmpty()): ?>
                                                                            <?php $__currentLoopData = $childCategory->services->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <a href="<?php echo e(route('service-details', $service->slug)); ?>"
                                                                                    class="tcs-card">
                                                                                    <i
                                                                                        class="<?php echo e($service->icon_class ?? 'fas fa-circle'); ?>"></i>
                                                                                    <span><?php echo e($service->name); ?></span>
                                                                                </a>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                                        <?php $__currentLoopData = $category->services->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <a href="<?php echo e(route('service-details', $service->slug)); ?>"
                                                                                class="tcs-card">
                                                                                <i
                                                                                    class="<?php echo e($service->icon_class ?? 'fas fa-circle'); ?>"></i>
                                                                                <span><?php echo e($service->name); ?></span>
                                                                            </a>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endif; ?>

                                    
                                    <?php
                                        $productCategories = \App\Models\ProductCategory::getHierarchicalStructure();
                                        // Collect all child categories (actual products) from all parent categories
                                        $allChildProducts = collect();
                                        foreach ($productCategories as $cat) {
                                            foreach ($cat->children as $child) {
                                                $allChildProducts->push($child);
                                            }
                                        }
                                    ?>
                                    <?php if($productCategories->isNotEmpty() || $allChildProducts->isNotEmpty()): ?>
                                        <li class="menu-item-has-children tcs-mega-menu-wrap">
                                            <a href="#">Products <i class="fas fa-chevron-down"></i></a>
                                            <div class="tcs-mega-menu">
                                                <div class="tcs-mega-menu-inner">
                                                    <div class="tcs-mega-intro">
                                                        <h3>Our<br>Products</h3>
                                                        <p>Explore our range of software products designed to empower
                                                            your business.</p>
                                                        <a href="<?php echo e(route('products.index')); ?>"
                                                            class="tcs-intro-link">View All Products <i
                                                                class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                    <div class="tcs-mega-left">
                                                        <ul class="tcs-parent-cats">
                                                            <li class="active" data-target="all-products">
                                                                <a href="<?php echo e(route('products.index')); ?>">
                                                                    All Products <i class="fas fa-chevron-right"></i>
                                                                </a>
                                                            </li>
                                                            <?php $__currentLoopData = $productCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li data-target="<?php echo e($category->slug); ?>">
                                                                    <a
                                                                        href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>">
                                                                        <?php echo e($category->name); ?>

                                                                        <?php if($category->icon_class): ?>
                                                                            <i
                                                                                class="<?php echo e($category->icon_class); ?>"></i>
                                                                        <?php else: ?>
                                                                            <i class="fas fa-chevron-right"></i>
                                                                        <?php endif; ?>
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ul>
                                                    </div>
                                                    <div class="tcs-mega-right">
                                                        <div class="tcs-sub-cats active" id="all-products">
                                                            <div class="tcs-cards-grid">
                                                                <?php $__empty_1 = true; $__currentLoopData = $allChildProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                                    <a href="<?php echo e(route('products.show', $product->slug)); ?>"
                                                                        class="tcs-card">
                                                                        <?php if($product->icon_class): ?>
                                                                            <i class="<?php echo e($product->icon_class); ?>"></i>
                                                                        <?php else: ?>
                                                                            <i class="fas fa-box"></i>
                                                                        <?php endif; ?>
                                                                        <span><?php echo e($product->name); ?></span>
                                                                    </a>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                                    <p class="text-muted small">No products available
                                                                        yet.</p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php $__currentLoopData = $productCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div class="tcs-sub-cats" id="<?php echo e($category->slug); ?>">
                                                                <div class="tcs-cards-grid">
                                                                    <?php $__empty_1 = true; $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                                        <a href="<?php echo e(route('products.show', $product->slug)); ?>"
                                                                            class="tcs-card">
                                                                            <?php if($product->icon_class): ?>
                                                                                <i
                                                                                    class="<?php echo e($product->icon_class); ?>"></i>
                                                                            <?php else: ?>
                                                                                <i class="fas fa-box"></i>
                                                                            <?php endif; ?>
                                                                            <span><?php echo e($product->name); ?></span>
                                                                        </a>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                                        <p class="text-muted small">No products in this
                                                                            category yet.</p>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endif; ?>
                                    <li class="menu-item-has-children tcs-mega-menu-wrap">
                                        <a href="#">Careers <i class="fas fa-chevron-down"></i></a>
                                        <div class="tcs-mega-menu">
                                            <div class="tcs-mega-menu-inner">
                                                <div class="tcs-mega-intro">
                                                    <h3>Build Your<br>Career</h3>
                                                    <p>Join our team and be part of something extraordinary. Explore exciting opportunities and grow with us.</p>
                                                    <a href="<?php echo e(route('careers')); ?>" class="tcs-intro-link">View Openings <i
                                                            class="fas fa-arrow-right"></i></a>
                                                </div>
                                                <div class="tcs-mega-left">
                                                    <ul class="tcs-parent-cats">
                                                        <li class="active" data-target="openings"><a
                                                                href="<?php echo e(route('current-openings')); ?>">Current Openings <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                        <li data-target="internships"><a href="<?php echo e(route('internship-programs')); ?>">Internships
                                                                <i class="fas fa-chevron-right"></i></a></li>
                                                    </ul>
                                                </div>
                                                <div class="tcs-mega-right">
                                                    <div class="tcs-sub-cats active" id="openings">
                                                        <div class="tcs-cards-grid">
                                                            <a href="<?php echo e(route('current-openings')); ?>" class="tcs-card"><i
                                                                    class="bi bi-briefcase-fill"></i><span>Job Openings</span></a>
                                                            <a href="<?php echo e(route('current-openings')); ?>" class="tcs-card"><i
                                                                    class="bi bi-search"></i><span>Search Jobs</span></a>
                                                            <a href="<?php echo e(route('current-openings')); ?>" class="tcs-card"><i
                                                                    class="bi bi-filter"></i><span>Filter by Role</span></a>
                                                            <a href="<?php echo e(route('current-openings')); ?>" class="tcs-card"><i
                                                                    class="bi bi-sort-down"></i><span>Sort by Location</span></a>
                                                            <a href="<?php echo e(route('submit-resume')); ?>" class="tcs-card"><i
                                                                    class="bi bi-cloud-upload"></i><span>Apply Now</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="internships">
                                                        <div class="tcs-cards-grid">
                                                            <a href="<?php echo e(route('internship-programs')); ?>" class="tcs-card"><i
                                                                    class="bi bi-pc-display"></i><span>Technical Internships</span></a>
                                                            <a href="<?php echo e(route('internship-programs')); ?>" class="tcs-card"><i
                                                                    class="bi bi-palette"></i><span>Design Internships</span></a>
                                                            <a href="<?php echo e(route('internship-programs')); ?>" class="tcs-card"><i
                                                                    class="bi bi-megaphone"></i><span>Marketing Internships</span></a>
                                                            <a href="<?php echo e(route('internship-programs')); ?>" class="tcs-card"><i
                                                                    class="bi bi-currency-rupee"></i><span>Business Internships</span></a>
                                                            <a href="<?php echo e(route('submit-resume')); ?>" class="tcs-card"><i
                                                                    class="bi bi-file-earmark-arrow-up"></i><span>Apply for Internship</span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="<?php echo e(route('contact')); ?>">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                            <button class="vs-menu-toggle d-inline-block d-lg-none"><i
                                    class="far fa-bars"></i></button>
                        </div>
                    </div>
                </div>
            </div>
</header>


<div class="vs-menu-wrapper">
    <div class="vs-menu-area text-center">
        <div class="mobile-logo">
            
            <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
        </div>
        <div class="vs-mobile-menu">
            <ul>
                <li class="menu-item-has-children">
                    <a href="<?php echo e(route('home')); ?>">Home</a>
                </li>
                
                
                <li class="menu-item-has-children">
                    <a href="#">Who we are</a>
                    <ul class="sub-menu">
                        <li><a href="<?php echo e(route('about-us')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('our-team')); ?>">Our Team</a></li>
                        <?php
                            $mobileIndustries = \App\Models\Industry::where('is_active', true)
                                ->orderBy('order')
                                ->get();
                        ?>
                        <?php if($mobileIndustries->count() > 0): ?>
                            <li class="menu-item-has-children">
                                <a href="#">Industries</a>
                                <ul class="sub-menu">
                                    <?php $__currentLoopData = $mobileIndustries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $industry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="<?php echo e(route('industry-details', $industry->slug)); ?>"><?php echo e($industry->name); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <li><a href="<?php echo e(route('our-culture')); ?>">Culture</a></li>
                    </ul>
                </li>

                
                <?php if($serviceCategories->isNotEmpty()): ?>
                    <li class="menu-item-has-children">
                        <a href="#">Services</a>
                        <ul class="sub-menu">
                            <?php $__currentLoopData = $serviceCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($category->children->isNotEmpty()): ?>
                                    <li class="menu-item-has-children">
                                        <a href="#"><?php echo e($category->name); ?></a>
                                        <ul class="sub-menu">
                                            <?php $__currentLoopData = $category->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($childCategory->services->isNotEmpty()): ?>
                                                    <?php $__currentLoopData = $childCategory->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li><a href="<?php echo e(route('service-details', $service->slug)); ?>"><?php echo e($service->name); ?></a></li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </li>
                                <?php else: ?>
                                    <?php if($category->services->isNotEmpty()): ?>
                                        <li class="menu-item-has-children">
                                            <a href="#"><?php echo e($category->name); ?></a>
                                            <ul class="sub-menu">
                                                <?php $__currentLoopData = $category->services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><a href="<?php echo e(route('service-details', $service->slug)); ?>"><?php echo e($service->name); ?></a></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </li>
                <?php endif; ?>

                
                <?php
                    $mobileProductCategories = \App\Models\ProductCategory::getHierarchicalStructure();
                    $mobileChildProducts = collect();
                    foreach ($mobileProductCategories as $cat) {
                        foreach ($cat->children as $child) {
                            $mobileChildProducts->push($child);
                        }
                    }
                ?>
                <?php if($mobileProductCategories->isNotEmpty() || $mobileChildProducts->isNotEmpty()): ?>
                    <li class="menu-item-has-children">
                        <a href="#">Products</a>
                        <ul class="sub-menu">
                            <li><a href="<?php echo e(route('products.index')); ?>">All Products</a></li>
                            <?php $__currentLoopData = $mobileProductCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($category->icon_class): ?>
                                    <li><a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"><?php echo e($category->name); ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php $__empty_1 = true; $__currentLoopData = $mobileChildProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li><a href="<?php echo e(route('products.show', $product->slug)); ?>"><?php echo e($product->name); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>
                
                
                <li class="menu-item-has-children">
                    <a href="#">Careers</a>
                    <ul class="sub-menu">
                        <li><a href="<?php echo e(route('current-openings')); ?>">Current Openings</a></li>
                        <li><a href="<?php echo e(route('internship-programs')); ?>">Internships</a></li>
                        <li><a href="<?php echo e(route('careers')); ?>">All Careers</a></li>
                    </ul>
                </li>
                
                <li><a href="<?php echo e(route('blog')); ?>">Blog</a></li>
                <li><a href="<?php echo e(route('contact')); ?>">Contact Us</a></li>
            </ul>
        </div>
    </div>
</div>


<?php /**PATH F:\server\www\server\dynamic\spitech_website\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>