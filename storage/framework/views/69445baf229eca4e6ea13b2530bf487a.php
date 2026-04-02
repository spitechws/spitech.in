

<?php $__env->startSection('title', $industry->name . ' - SpiTech Solutions'); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Section with Modern Design -->
<section class="industry-hero" style="background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); padding: 120px 0 80px; color: white; position: relative; overflow: hidden;">
    <!-- Animated Background Pattern -->
    <div style="position: absolute; top: -50%; right: -10%; width: 800px; height: 800px; background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%); border-radius: 50%; animation: float 20s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: -30%; left: -5%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%); border-radius: 50%; animation: float 25s ease-in-out infinite reverse;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-content">
                    <?php if($industry->icon_class): ?>
                    <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 30px; border: 2px solid rgba(255,255,255,0.3); box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                        <i class="<?php echo e($industry->icon_class); ?>" style="font-size: 60px; color: #ffffff;"></i>
                    </div>
                    <?php endif; ?>
                    <h1 style="color: white; font-size: 26px; font-weight: 800; margin-bottom: 25px; line-height: 1.2; text-shadow: 0 4px 20px rgba(0,0,0,0.3);"><?php echo e($industry->name); ?></h1>
                    <?php if($industry->short_description): ?>
                    <p style="font-size: 22px; opacity: 0.95; margin-bottom: 35px; line-height: 1.6;"><?php echo e($industry->short_description); ?></p>
                    <?php endif; ?>
                    
                    <!-- Stats Row -->
                    <div style="display: flex; gap: 30px; flex-wrap: wrap; margin-top: 40px;">
                        <div style="text-align: center;">
                            <div style="font-size: 42px; font-weight: 800; color: #ffffff; line-height: 1;"><?php echo e(count($industry->solutions ?? [])); ?>+</div>
                            <div style="font-size: 14px; opacity: 0.8; margin-top: 5px;">Solutions</div>
                        </div>
                        <div style="width: 2px; height: 50px; background: rgba(255,255,255,0.3);"></div>
                        <div style="text-align: center;">
                            <div style="font-size: 42px; font-weight: 800; color: #ffffff; line-height: 1;">100%</div>
                            <div style="font-size: 14px; opacity: 0.8; margin-top: 5px;">Success Rate</div>
                        </div>
                        <div style="width: 2px; height: 50px; background: rgba(255,255,255,0.3);"></div>
                        <div style="text-align: center;">
                            <div style="font-size: 42px; font-weight: 800; color: #ffffff; line-height: 1;">24/7</div>
                            <div style="font-size: 14px; opacity: 0.8; margin-top: 5px;">Support</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- Floating CTA Card -->
                <div style="background: rgba(255,255,255,0.15); backdrop-filter: blur(20px); padding: 40px; border-radius: 24px; border: 2px solid rgba(255,255,255,0.3); box-shadow: 0 30px 60px rgba(0,0,0,0.3); transform: translateY(20px); animation: slideUp 0.8s ease-out;">
                    <div class="text-center">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 70px; color: #ffffff; margin-bottom: 20px; display: block; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));"></i>
                        <h3 style="color: white; font-size: 22px; font-weight: 800; margin-bottom: 15px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">Ready to Transform?</h3>
                        <p style="font-size: 18px; opacity: 0.95; margin-bottom: 25px; line-height: 1.6;">Get industry-leading solutions for <?php echo e(strtolower($industry->name)); ?></p>
                        <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#servicesEnquiryModal" style="border-radius: 50px; padding: 16px 40px; font-weight: 700; font-size: 18px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: all 0.3s ease; border: none; background: linear-gradient(135deg, #ffffff 0%, #FFA500 100%); color: #0E3556;">
                            <i class="bi bi-envelope me-2"></i>Get Free Consultation
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Breadcrumb -->
        <div class="row" style="margin-top: 60px;">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb" style="background: rgba(255,255,255,0.1); display: inline-flex; padding: 12px 24px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
                        <li class="breadcrumb-item"><a href="<?php echo e(url('/')); ?>" style="color: white; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.color='#ffffff'" onmouseout="this.style.color='white'">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #ffffff; font-weight: 600;"><?php echo e($industry->name); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Main Content - Modern Layout -->
<section style="padding: 100px 0; background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 style="font-size: 22px; font-weight: 800; color: #0E3556; margin-bottom: 15px;">Why Choose Our <?php echo e($industry->name); ?> Solutions?</h2>
                <p style="font-size: 18px; color: #666; max-width: 700px; margin: 0 auto;">Industry expertise meets cutting-edge technology</p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Main Content Area -->
            <div class="col-lg-8">
                
                <!-- About Industry Card -->
                <div class="card shadow-lg mb-5" style="border: none; border-radius: 24px; overflow: hidden; background: white;">
                    <div style="background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); padding: 20px;">
                        <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 0px; color: white;">
                            <i class="bi bi-info-circle me-3" style="color: #ffffff;"></i>About <?php echo e($industry->name); ?>

                        </h2>
                    </div>
                    <div class="card-body p-5">
                        <?php if($industry->description): ?>
                        <p style="font-size: 18px; line-height: 1.9; color: #555; white-space: pre-wrap;"><?php echo e($industry->description); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Our Solutions Grid -->
                <?php if($industry->solutions && count($industry->solutions) > 0): ?>
                <div class="card shadow-lg mb-5" style="border: none; border-radius: 24px; overflow: hidden; background: white;">
                    <div style="background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); padding: 20px;">
                        <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 0px; color: white;">
                            <i class="bi bi-check-circle me-3" style="color: #ffffff;"></i>Our Solutions
                        </h2>
                    </div>
                    <div class="card-body p-5">
                        <div class="row g-4">
                            <?php $__currentLoopData = $industry->solutions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $solution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6">
                                <div class="solution-card" style="background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%); padding: 30px; border-radius: 16px; border-left: 5px solid #0E3556; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; position: relative; overflow: hidden;">
                                    <div style="position: absolute; top: -20px; right: -20px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(14,53,86,0.05) 0%, transparent 70%); border-radius: 50%;"></div>
                                    <div style="display: flex; align-items: start; gap: 20px; position: relative; z-index: 1;">
                                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 8px 20px rgba(14,53,86,0.3);">
                                            <span style="color: white; font-weight: 800; font-size: 20px;"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span>
                                        </div>
                                        <div style="flex: 1;">
                                            <h4 style="font-size: 15px; font-weight: 700; margin: 0; color: #0E3556; line-height: 1.4;"><?php echo e($solution); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Quick Enquiry CTA - Premium Design -->
                <div class="card shadow-lg mb-4" style="border: none; border-radius: 24px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); color: white; overflow: hidden; position: relative;">
                    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); border-radius: 50%;"></div>
                    <div class="card-body p-5 text-center" style="position: relative; z-index: 1;">
                        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 2px solid rgba(255,255,255,0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                            <i class="bi bi-chat-dots" style="font-size: 40px; color: #ffffff;"></i>
                        </div>
                        <h3 style="color: white; font-size: 18px; font-weight: 800; margin-bottom: 15px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">Need a Solution?</h3>
                        <p style="font-size: 16px; opacity: 0.95; margin-bottom: 25px; line-height: 1.6;">Get expert consultation for <?php echo e(strtolower($industry->name)); ?></p>
                        <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#servicesEnquiryModal" style="border-radius: 50px; padding: 16px 35px; font-weight: 700; font-size: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: all 0.3s ease; border: none; background: linear-gradient(135deg, #ffffff 0%, #FFA500 100%); color: #0E3556; width: 100%;">
                            <i class="bi bi-envelope me-2"></i>Request Quote
                        </button>
                    </div>
                </div>

                <!-- Related Industries -->
                <?php if($relatedIndustries && $relatedIndustries->count() > 0): ?>
                <div class="card shadow-lg mb-4" style="border: none; border-radius: 24px; overflow: hidden; background: white;">
                    <div style="background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); padding: 30px;">
                        <h3 style="font-size: 20px; font-weight: 800; margin: 0; color: white;">
                            <i class="bi bi-grid me-2" style="color: #ffffff;"></i>Explore More
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $relatedIndustries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('industry-details', $related->slug)); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3" style="border: none; padding: 18px; border-radius: 12px; margin-bottom: 12px; background: #f8f9fa; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                                <?php if($related->icon_class): ?>
                                <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(14,53,86,0.2);">
                                    <i class="<?php echo e($related->icon_class); ?>" style="font-size: 22px; color: white;"></i>
                                </div>
                                <?php else: ?>
                                <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(14,53,86,0.2);">
                                    <i class="bi bi-building" style="font-size: 22px; color: white;"></i>
                                </div>
                                <?php endif; ?>
                                <span style="font-weight: 600; color: #0E3556; flex: 1; font-size: 16px;"><?php echo e($related->name); ?></span>
                                <i class="bi bi-chevron-right" style="color: #0E3556; transition: all 0.3s ease;"></i>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Contact Info - Modern Cards -->
                <div class="card shadow-lg" style="border: none; border-radius: 24px; overflow: hidden; background: white;">
                    <div style="background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); padding: 30px;">
                        <h3 style="font-size: 24px; font-weight: 800; margin: 0; color: white;">
                            <i class="bi bi-headset me-2" style="color: #ffffff;"></i>Get in Touch
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-4" style="padding: 20px; background: #f8f9fa; border-radius: 12px; transition: all 0.3s ease;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(14,53,86,0.2);">
                                <i class="bi bi-telephone" style="font-size: 24px; color: white;"></i>
                            </div>
                            <div>
                                <strong style="color: #0E3556; font-size: 16px; display: block; margin-bottom: 5px;">Call Us</strong>
                                <p class="mb-0" style="color: #666; font-size: 15px;">+91 123 456 7890</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start gap-3 mb-4" style="padding: 20px; background: #f8f9fa; border-radius: 12px; transition: all 0.3s ease;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(37,211,102,0.3);">
                                <i class="bi bi-whatsapp" style="font-size: 24px; color: white;"></i>
                            </div>
                            <div>
                                <strong style="color: #0E3556; font-size: 16px; display: block; margin-bottom: 5px;">WhatsApp</strong>
                                <p class="mb-0" style="color: #666; font-size: 15px;">Chat on WhatsApp</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start gap-3" style="padding: 20px; background: #f8f9fa; border-radius: 12px; transition: all 0.3s ease;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #0E3556 0%, #1a4a7a 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px rgba(14,53,86,0.2);">
                                <i class="bi bi-envelope" style="font-size: 24px; color: white;"></i>
                            </div>
                            <div>
                                <strong style="color: #0E3556; font-size: 16px; display: block; margin-bottom: 5px;">Email</strong>
                                <p class="mb-0" style="color: #666; font-size: 15px;">info@spitech.com</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Services Enquiry Modal (Same as service-details page) -->
<?php echo $__env->make('frontend.partials.services-enquiry-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        25% { transform: translate(20px, 20px) rotate(5deg); }
        50% { transform: translate(0, 40px) rotate(0deg); }
        75% { transform: translate(-20px, 20px) rotate(-5deg); }
    }
    
    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    .solution-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(14,53,86,0.2);
        border-left-color: #ffffff;
    }
    
    .industry-hero::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 600px;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.5;
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/industry-details.blade.php ENDPATH**/ ?>