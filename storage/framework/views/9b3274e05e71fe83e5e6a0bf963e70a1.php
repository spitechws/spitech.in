

<?php $__env->startSection('title', $product->name . ' - SpiTech Products'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
            --secondary-gradient: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            --accent-gradient: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        }

        .product-hero-section {
            background: var(--primary-gradient);
            padding: 140px 0 200px;
            position: relative;
            overflow: hidden;
        }

        .product-hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 193, 7, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: pulse 3s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .product-hero-title {
            color: #fff;
            font-size: 48px !important;
            font-weight: 700;
            margin-bottom: 25px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease-out;
        }

        .product-hero-subtitle {
            color: rgba(255, 255, 255, 0.95);
            font-size: 18px;
            line-height: 1.8;
            max-width: 700px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .product-content-wrapper {
            margin-top: -100px;
            position: relative;
            z-index: 10;
        }

        .product-image-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            margin-bottom: 50px;
            transition: transform 0.3s ease;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .product-image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2);
        }

        .product-image-card img {
            width: 100%;
            height: 550px;
            object-fit: cover;
        }

        .product-detail-section {
            background: #fff;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .section-heading {
            font-size: 32px !important;
            font-weight: 700;
            color: #0e3556;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .section-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent-gradient);
            border-radius: 2px;
        }

        .product-detail-content h1,
        .product-detail-content h2,
        .product-detail-content h3 {
            font-size: 24px !important;
            font-weight: 700;
            color: #0e3556;
            margin-bottom: 1.5rem;
        }

        .product-detail-content p {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 1.5rem;
        }

        .product-detail-content ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 2rem;
        }

        .product-detail-content ul li {
            padding: 12px 0 12px 35px;
            position: relative;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-detail-content ul li:last-child {
            border-bottom: none;
        }

        .product-detail-content ul li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
            font-size: 18px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }

        .feature-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            border-color: #ffc107;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .feature-icon i {
            color: #fff;
            font-size: 28px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 700;
            color: #0e3556;
            margin-bottom: 12px;
        }

        .feature-description {
            font-size: 15px;
            color: #666;
            line-height: 1.6;
        }

        .product-cta-section {
            background: var(--primary-gradient);
            padding: 60px 50px;
            border-radius: 20px;
            text-align: center;
            margin-top: 50px;
            animation: fadeInUp 0.8s ease-out 0.8s both;
        }

        .cta-title {
            color: #fff;
            font-size: 20px !important;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .cta-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta-primary {
            padding: 16px 40px;
            background: var(--accent-gradient);
            color: #0e3556;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4);
        }

        .btn-cta-secondary {
            padding: 16px 40px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid #fff;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        /* Share Product Section */
        .share-product-section {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .share-buttons {
            gap: 10px;
        }

        .btn-share {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 18px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            color: #fff;
            padding: 0;
            flex-shrink: 0;
        }

        .btn-share:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-whatsapp {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        }

        .btn-facebook {
            background: linear-gradient(135deg, #1877F2 0%, #0d5bca 100%);
        }

        .btn-twitter {
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
        }

        .btn-linkedin {
            background: linear-gradient(135deg, #0077B5 0%, #005582 100%);
        }

        .btn-copy {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        }

        @media (max-width: 768px) {
            .share-buttons {
                gap: 8px;
            }

            .btn-share {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }
        }

        .product-sidebar {
            background: #fff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 120px;
        }

        .sidebar-title {
            font-size: 22px !important;
            font-weight: 700;
            color: #0e3556;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #ffc107;
        }

        .sidebar-product-item {
            padding: 7px;
            border-radius: 12px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .sidebar-product-item:hover {
            background: #f8f9fa;
            border-color: #ffc107;
        }

        .sidebar-product-item.active {
            background: var(--primary-gradient);
            color: #fff;
        }

        .sidebar-product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .sidebar-product-name {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 5px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .product-hero-title {
                font-size: 32px !important;
            }

            .product-hero-subtitle {
                font-size: 16px;
            }

            .product-detail-section {
                padding: 30px 20px;
            }

            .section-heading {
                font-size: 24px !important;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .breadcrumb-modern {
                position: relative;
                bottom: auto;
                right: auto;
                margin-top: 30px;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    <?php
        $breadcrumbPage = 'product-details';
        $breadcrumbData = ['productName' => $product->name, 'categoryName' => $product->category->name ?? null];
    ?>
    <?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    <div class="product-content-wrapper space">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <?php if($product->image): ?>
                        <div class="product-image-card">
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="img-fluid">
                        </div>
                    <?php endif; ?>

                    <div class="product-detail-section">
                        <h2 class="section-heading">Overview</h2>
                        <div class="product-detail-content">
                            <?php echo $product->description; ?>

                        </div>
                    </div>


                </div>

                <div class="col-lg-4">
                    <div class="product-sidebar">
                        <h3 class="sidebar-title">All Products</h3>
                        <?php $__currentLoopData = $allProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="sidebar-product-item <?php echo e($item->id == $product->id ? 'active' : ''); ?>">
                                <a href="<?php echo e(route('products.show', $item->slug)); ?>" class="sidebar-product-link">
                                    <div class="sidebar-product-name"><?php echo e($item->name); ?></div>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="product-cta-section">
                        <h2 class="cta-title">Ready to Get Started?</h2>
                        <p class="cta-subtitle">Transform your business with <?php echo e($product->name); ?>. Contact us today for a
                            free consultation and demo.</p>

                        <!-- Share Product Section -->
                        <div class="share-product-section mb-4">
                            <p class="text-white mb-3 fw-semibold">Share this product:</p>
                            <div class="share-buttons d-flex gap-2 justify-content-center flex-wrap">
                                <?php
                                    $shareUrl = route('products.show', $product->slug);
                                    $shareText = urlencode(
                                        "Check out {$product->name} - " .
                                            ($product->short_description ?? 'Amazing product from SpiTech'),
                                    );
                                    $shareImage = urlencode(asset('storage/' . $product->image));
                                ?>

                                <!-- WhatsApp Share -->
                                <a href="https://wa.me/?text=<?php echo e($shareText); ?>%20%0A%0AImage:%20<?php echo e($shareImage); ?>%20%0A%0ALink:%20<?php echo e($shareUrl); ?>"
                                    target="_blank" class="btn-share btn-whatsapp" title="Share on WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>

                                <!-- Facebook Share -->
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e($shareUrl); ?>&quote=<?php echo e($shareText); ?>"
                                    target="_blank" class="btn-share btn-facebook" title="Share on Facebook">
                                    <i class="bi bi-facebook"></i>
                                </a>



                                <!-- Copy Link -->
                                <button onclick="copyProductLink('<?php echo e($shareUrl); ?>')" class="btn-share btn-copy"
                                    title="Copy Link">
                                    <i class="bi bi-link-45deg"></i>
                                </button>
                            </div>
                            <div id="copySuccessMsg" class="text-success mt-2 small" style="display: none;">
                                <i class="bi bi-check-circle"></i> Link copied to clipboard!
                            </div>
                        </div>

                        <div class="cta-buttons">
                            <a href="<?php echo e(route('contact')); ?>" class="btn-cta-primary">
                                <i class="bi bi-envelope-fill"></i> Request Demo
                            </a>
                            <a href="tel:+91<?php echo e(str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '7752413572'))); ?>" class="btn-cta-secondary">
                                <i class="bi bi-telephone-fill"></i> Call Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">

                    <?php if($product->features && count($product->features) > 0): ?>
                        <div class="product-detail-section">
                            <h2 class="section-heading">Key Features</h2>
                            <div class="features-grid">
                                <?php $__currentLoopData = $product->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="feature-box" style="animation-delay: <?php echo e(0.1 * ($index + 1)); ?>s">
                                        <div class="feature-icon">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </div>
                                        <h3 class="feature-title">
                                            <?php echo e(is_array($feature) ? $feature['title'] ?? $feature : $feature); ?></h3>
                                        <?php if(is_array($feature) && isset($feature['description'])): ?>
                                            <p class="feature-description"><?php echo e($feature['description']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>


                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Copy Product Link to Clipboard
        function copyProductLink(url) {
            navigator.clipboard.writeText(url).then(function() {
                const successMsg = document.getElementById('copySuccessMsg');
                successMsg.style.display = 'block';
                setTimeout(function() {
                    successMsg.style.display = 'none';
                }, 3000);
            }).catch(function(err) {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = url;
                textArea.style.position = 'fixed';
                textArea.style.left = '-999999px';
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    const successMsg = document.getElementById('copySuccessMsg');
                    successMsg.style.display = 'block';
                    setTimeout(function() {
                        successMsg.style.display = 'none';
                    }, 3000);
                } catch (err) {
                    console.error('Failed to copy', err);
                }
                document.body.removeChild(textArea);
            });
        }

        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.feature-box').forEach(box => {
            observer.observe(box);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/product-details.blade.php ENDPATH**/ ?>