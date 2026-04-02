

<?php $__env->startSection('title', 'Our Products - SpiTech Web Services'); ?>

<?php $__env->startSection('description', 'Explore our range of innovative software products and digital solutions designed to help your business grow.'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'products';
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
    Page Header
==============================-->


<!--==============================
    Products Section
==============================-->
<section class="vs-product-wrapper space-top space-md-bottom" style="padding: 80px 0;">
    <div class="container">
        <!-- Category Filter -->
        <?php if($categories->count() > 0): ?>
        <div class="row mb-5">
            <div class="col-12">
                <div class="category-filter" style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
                    <a href="<?php echo e(url('/products')); ?>" class="filter-btn <?php echo e(!$category ? 'active' : ''); ?>" 
                       style="padding: 10px 25px; background: <?php echo e(!$category ? '#0e3556' : '#f8f9fa'); ?>; color: <?php echo e(!$category ? '#fff' : '#666'); ?>; border: none; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                        All Products
                    </a>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(url('/products?category=' . $cat->slug)); ?>" class="filter-btn <?php echo e($category && $category->id == $cat->id ? 'active' : ''); ?>"
                       style="padding: 10px 25px; background: <?php echo e($category && $category->id == $cat->id ? '#0e3556' : '#f8f9fa'); ?>; color: <?php echo e($category && $category->id == $cat->id ? '#fff' : '#666'); ?>; border: none; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                        <?php echo e($cat->name); ?>

                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Products Grid -->
        <?php if($products->count() > 0): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-4">
                <div class="product-card h-100" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: all 0.3s ease;">
                    <?php if($product->image): ?>
                    <div class="product-image" style="height: 250px; overflow: hidden; position: relative;">
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                    <?php else: ?>
                    <div class="product-image" style="height: 250px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-box" style="font-size: 4rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                    <?php endif; ?>
                    
                    <div class="product-content" style="padding: 25px;">
                        <?php if($product->category): ?>
                        <span class="product-category" style="display: inline-block; padding: 5px 15px; background: rgba(14, 53, 86, 0.1); color: #0e3556; border-radius: 50px; font-size: 0.85rem; font-weight: 600; margin-bottom: 15px;">
                            <?php echo e($product->category->name); ?>

                        </span>
                        <?php endif; ?>
                        
                        <h3 class="product-title h4 mb-3" style="font-weight: 600; color: #0e3556;">
                            <a href="<?php echo e(route('products.show', $product->slug)); ?>" style="color: inherit; text-decoration: none;"><?php echo e($product->name); ?></a>
                        </h3>
                        
                        <p class="product-text mb-4" style="color: #666; line-height: 1.7;">
                            <?php echo e(Str::limit(strip_tags($product->short_description ?? $product->description), 120)); ?>

                        </p>
                        
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="product-link" style="display: inline-flex; align-items: center; gap: 8px; color: #0e3556; font-weight: 600; text-decoration: none;">
                            Learn More <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="no-products-found" style="padding: 60px 20px; background: #f8f9fa; border-radius: 20px;">
                    <i class="fa-solid fa-box-open" style="font-size: 4rem; color: #dee2e6; margin-bottom: 20px;"></i>
                    <h3 style="color: #6c757d; margin-bottom: 10px;">No Products Found</h3>
                    <p style="color: #adb5bd;">Products will be added soon. Please check back later.</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!--==============================
    CTA Section
==============================-->
<section class="vs-cta-wrapper" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); padding: 80px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="cta-content text-center text-lg-start">
                    <h2 class="cta-title text-white mb-3" style="font-size: 2.5rem; font-weight: 700;">Interested in Our Products?</h2>
                    <p class="cta-text text-white-50 mb-0" style="font-size: 1.1rem;">Let's discuss how our products can help transform your business.</p>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="<?php echo e(route('contact')); ?>" class="vs-btn style2" style="background: #fff; color: #0e3556; padding: 15px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 10px;">
                    Get in Touch <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/products.blade.php ENDPATH**/ ?>