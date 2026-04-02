

<?php $__env->startSection('content'); ?>

<!-- Floating Quick Bar - Right Side (Shows after About Section) -->
<div class="floating-quick-bar" id="floatingQuickBar" style="position: fixed; right: 15px; top: 50%; transform: translate(0, -50%); opacity: 0; z-index: 9998; display: none; flex-direction: column; gap: 10px; transition: all 0.4s ease; visibility: hidden;">
  
  <!-- Social Links Button -->
  <button class="quick-bar-btn" onclick="openPopup('socialPopup')" style="width: 50px; height: 50px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border: 2px solid var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
    <i class="fa-solid fa-share-nodes" style="color: var(--theme-color2); font-size: 1.2rem;"></i>
  </button>
  
  <!-- Quick Links Button Removed -->
  
  <!-- Location Button -->
  <button class="quick-bar-btn" onclick="openPopup('locationPopup')" style="width: 50px; height: 50px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border: 2px solid var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
    <i class="fa-solid fa-location-dot" style="color: var(--theme-color2); font-size: 1.2rem;"></i>
  </button>
  
  <!-- Live Chat Button -->
  <button class="quick-bar-btn" onclick="openWhatsAppPopup()" style="width: 50px; height: 50px; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border: 2px solid #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
    <i class="fa-solid fa-comments" style="color: #fff; font-size: 1.2rem;"></i>
  </button>
  
</div>

<!-- Social Links Popup -->
<div id="socialPopup" class="quick-popup" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; justify-content: center; align-items: center;">
  <div class="popup-content" style="background: #fff; border-radius: 20px; padding: 35px; max-width: 400px; width: 90%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
    <button onclick="closePopup('socialPopup')" style="position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #f8f9fa; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
      <i class="fa-solid fa-times" style="color: #0e3556;"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Follow Us</h3>
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
      <a href="#" style="display: flex; align-items: center; gap: 10px; padding: 15px 20px; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease;">
        <i class="fa-brands fa-facebook-f" style="color: #1877F2; font-size: 1.3rem;"></i> Facebook
      </a>
      <a href="#" style="display: flex; align-items: center; gap: 10px; padding: 15px 20px; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease;">
        <i class="fa-brands fa-instagram" style="color: #E4405F; font-size: 1.3rem;"></i> Instagram
      </a>
      <a href="#" style="display: flex; align-items: center; gap: 10px; padding: 15px 20px; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease;">
        <i class="fa-brands fa-linkedin-in" style="color: #0A66C2; font-size: 1.3rem;"></i> LinkedIn
      </a>
      <a href="https://wa.me/919876543210" target="_blank" style="display: flex; align-items: center; gap: 10px; padding: 15px 20px; background: #f8f9fa; border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease;">
        <i class="fa-brands fa-whatsapp" style="color: #25D366; font-size: 1.3rem;"></i> WhatsApp
      </a>
    </div>
  </div>
</div>

<!-- Quick Links / Menu Popup -->
<div id="menuPopup" class="quick-popup" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; justify-content: center; align-items: center;">
  <div class="popup-content" style="background: #fff; border-radius: 20px; padding: 35px; max-width: 450px; width: 90%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
    <button onclick="closePopup('menuPopup')" style="position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #f8f9fa; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
      <i class="fa-solid fa-times" style="color: #0e3556;"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Quick Navigation</h3>
    <div style="display: flex; flex-direction: column; gap: 12px;">
      <a href="<?php echo e(route('home')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-house" style="color: var(--theme-color2);"></i> Home
      </a>
      <a href="<?php echo e(route('about-us')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-info-circle" style="color: var(--theme-color2);"></i> About Us
      </a>
      <a href="<?php echo e(url('/services')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-briefcase" style="color: var(--theme-color2);"></i> Services
      </a>
      <a href="<?php echo e(route('portfolio')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-images" style="color: var(--theme-color2);"></i> Portfolio
      </a>
      <a href="<?php echo e(route('blog')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-blog" style="color: var(--theme-color2);"></i> Blog
      </a>
      <a href="<?php echo e(route('contact')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; text-decoration: none; color: #0e3556; font-weight: 600; transition: all 0.3s ease; border-left: 4px solid var(--theme-color2);">
        <i class="fa-solid fa-envelope" style="color: var(--theme-color2);"></i> Contact Us
      </a>
    </div>
  </div>
</div>

<!-- Location Popup -->
<div id="locationPopup" class="quick-popup" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; justify-content: center; align-items: center;">
  <div class="popup-content" style="background: #fff; border-radius: 20px; padding: 35px; max-width: 450px; width: 90%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
    <button onclick="closePopup('locationPopup')" style="position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #f8f9fa; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
      <i class="fa-solid fa-times" style="color: #0e3556;"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Our Location</h3>
    
    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 16px; padding: 25px; margin-bottom: 20px;">
      <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 20px;">
        <div style="width: 50px; height: 50px; background: var(--theme-color2); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <i class="fa-solid fa-building" style="color: #0e3556; font-size: 1.3rem;"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">SpiTech Office</h4>
          <p style="color: #666; font-size: 0.95rem; line-height: 1.6;">14/178, Samanvaya Bhawan, Vidya Nagar, Bilaspur-495001, Chhattisgarh, India</p>
        </div>
      </div>
      
      <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
        <div style="width: 50px; height: 50px; background: var(--theme-color2); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <i class="fa-solid fa-phone" style="color: #0e3556; font-size: 1.3rem;"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">Phone</h4>
          <p style="color: #666; font-size: 0.95rem;"><a href="tel:+91<?php echo e(str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '7752413572'))); ?>" style="color: #0e3556; text-decoration: none;"><?php echo e(\App\Helpers\SiteSettings::get('contact_phone', '07752-413572')); ?></a></p>
        </div>
      </div>
      
      <div style="display: flex; align-items: center; gap: 15px;">
        <div style="width: 50px; height: 50px; background: var(--theme-color2); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
          <i class="fa-solid fa-envelope" style="color: #0e3556; font-size: 1.3rem;"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">Email</h4>
          <p style="color: #666; font-size: 0.95rem;"><a href="mailto:<?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?>" style="color: #0e3556; text-decoration: none;"><?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?></a></p>
        </div>
      </div>
    </div>
    
    <a href="<?php echo e(\App\Helpers\SiteSettings::get('google_maps_link', 'https://maps.google.com/?q=14/178+Samanvaya+Bhawan+Vidya+Nagar+Bilaspur')); ?>" target="_blank" style="display: block; text-align: center; padding: 15px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); color: #fff; border-radius: 12px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;">
      <i class="fa-solid fa-map-location-dot" style="margin-right: 8px;"></i> Open in Google Maps
    </a>
  </div>
</div>

<!-- WhatsApp Chat Popup -->
<div id="whatsappPopup" class="quick-popup" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 100001; display: none; align-items: center; justify-content: center;">
  <div class="popup-content" style="background: #fff; border-radius: 24px; padding: 35px; max-width: 420px; width: 90%; position: relative; box-shadow: 0 25px 80px rgba(0,0,0,0.25); text-align: center; transform: translateY(20px); opacity: 0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);">
    <button onclick="closeWhatsAppPopup()" class="popup-close-btn" style="position: absolute; top: 16px; right: 16px; width: 32px; height: 32px; background: #f1f3f4; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease; color: #5f6368;">
      <i class="fa-solid fa-times" style="font-size: 1rem;"></i>
    </button>
    
    <div style="width: 72px; height: 72px; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 24px rgba(37,211,102,0.3);">
      <i class="fa-brands fa-whatsapp" style="color: #fff; font-size: 2.5rem;"></i>
    </div>
    
    <h3 style="color: #202124; font-size: 1.4rem; font-weight: 700; margin-bottom: 8px;">Chat on WhatsApp</h3>
    <p style="color: #5f6368; font-size: 0.95rem; margin-bottom: 28px; line-height: 1.5;">Click below to start a conversation with us</p>
    
    <button onclick="startWhatsAppChat()" style="display: inline-flex; align-items: center; gap: 10px; padding: 14px 32px; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); color: #fff; border: none; border-radius: 12px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 16px rgba(37,211,102,0.3);">
      <i class="fa-brands fa-whatsapp" style="font-size: 1.2rem;"></i>
      Start Chat
    </button>
    
    <p style="color: #9aa0a6; font-size: 0.8rem; margin-top: 20px;">
      <i class="fa-solid fa-shield-halved" style="margin-right: 4px;"></i>
      End-to-end encrypted
    </p>
  </div>
</div>

<!--==============================
   Hero Area with Form
  ==============================-->
<section class="hero-layout1 position-relative" data-wow-delay="0.25s" aria-hidden="true" style="background: url('<?php echo e(asset('assets/img/bg/hero-bg1.png')); ?>') center/cover no-repeat;">
    <div class="hero-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgb(0 0 0 / 36%); z-index: 1;"></div>
    <div class="hero-item">
        <div class="container position-relative z-index">
            <div class="row align-items-center">
                <div class="col-lg-7 position-relative" style="z-index: 2;">
                    <div class="hero-content">
                        <div class="hero-subtitle wow animate__fadeInUp" data-wow-delay="0.30s">SpiTech - Software Product & IT Solution Provider</div>
                        <h1 class="hero-title wow animate__fadeInUp" data-wow-delay="0.50s">Start Catching, <span class="title-highlight">Stop Chasing</span></h1>
                        <p class="hero-text wow animate__fadeInUp" data-wow-delay="0.75s">Spitech Web Services - Leading Software Product & IT Solution Provider in Bilaspur. We deliver complete range of software services from web development to enterprise solutions, driving digital transformation for businesses.</p>
                        <a class="vs-btn wow animate__fadeInUp" data-wow-delay="0.95s" href="#services">Explore Services<i class="fa-regular fa-arrow-right"></i></a>
                        <span class="dot-shape wow animate__bounceInRight" data-wow-delay="0.70s"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <span class="shape-mockup z-index1 wow animate__fadeInLeft d-xxl-block d-none" data-wow-delay="0.80s" style="left: 0px; top: 0px;"><img src="<?php echo e(asset('assets/img/shapes/bird-shape.svg')); ?>" alt="Hero shape"></span>
</section>

<!--==============================
    About SpiTech Section
============================== -->
<div class="position-relative pb-3" style="background: url('<?php echo e(asset('assets/img/bg/about-bg-shape.png')); ?>') center/cover no-repeat;">
  <section class="about-layout1">
    <div class="container">
      <div class="row gx-60 g-5 justify-content-center align-items-center">
        <div class="col-xl-6">
          <div class="img-box1 wow animate__fadeInUp" data-wow-delay="0.55s">
            <div class="box-inner">
              <div class="img1 wow animate__fadeInUp" data-wow-delay="0.25s">
                <img src="<?php echo e(asset('assets/img/about/about _spitech.png')); ?>" alt="About SpiTech">
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="about-content">
            <div class="wow animate__fadeInUp" data-wow-delay="0.35s">
              <div class="title-area animation-style1 title-anime">
                <span class="sec-subtitle justify-content-start text-theme title-anime__title"><img src="<?php echo e(asset('assets/img/shapes/left-title-shape.svg')); ?>" alt="shape">About SpiTech<img src="<?php echo e(asset('assets/img/shapes/right-title-shape.svg')); ?>" alt="shape"></span>
                <h2 class="sec-title text-title title-anime__title">We Are <span class="title-higlight text-secondary inline">Leading IT </span>Solution Provider</h2>
              </div>
              <p class="about-text wow animate__fadeInUp" data-wow-delay="0.55s">
                SpiTech Web Services Pvt. Ltd. is a Software Product & IT Solution Provider Company based in Bilaspur, Chhattisgarh. We specialize in providing complete range of Software Services & Solutions including Enterprise Product Implementation, Business Intelligence, Data Warehousing, Collaboration & Knowledge Management, Business Process Optimization, Remote Infrastructure Management & Testing, and Software Application Planning, Development, Migration & Support.
              </p>
            </div>
            <div class="about-content wow animate__fadeInUp" data-wow-delay="0.75s">
              <div class="about-box">
                <ul class="about-list">
                  <li class="list-item"><img src="<?php echo e(asset('assets/img/icons/bullet-icon.svg')); ?>" alt="icon" class="icon">Enterprise Software Solutions & Implementation</li>
                  <li class="list-item"><img src="<?php echo e(asset('assets/img/icons/bullet-icon.svg')); ?>" alt="icon" class="icon">Business Intelligence & Data Warehousing</li>
                  <li class="list-item"><img src="<?php echo e(asset('assets/img/icons/bullet-icon.svg')); ?>" alt="icon" class="icon">Web & Mobile App Development Services</li>
                </ul>
              </div>
            </div>
            <div class="about-inner mb-0 wow animate__fadeInUp" data-wow-delay="0.95s">
              <a class="vs-btn" href="<?php echo e(route('about-us')); ?>">Learn More <i class="far fa-long-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!--==============================
    Our Strength Section
============================== -->
<section class="our-strength space mt-3" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); position: relative; overflow: hidden;">
  <div class="strength-bg-circle" style="position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(255,193,7,0.05); top: -100px; right: -100px;"></div>
  <div class="strength-bg-circle" style="position: absolute; width: 300px; height: 300px; border-radius: 50%; background: rgba(255,193,7,0.03); bottom: -50px; left: -50px;"></div>
  
  <div class="container position-relative" style="z-index: 2;">
    <div class="row justify-content-center mb-5">
      <div class="col-xl-8 text-center">
        <h2 class="strength-title">
          Our <span style="color: var(--theme-color2);">Strength</span>
        </h2>
        <p style="color: rgba(255,255,255,0.7); font-size: 1.1rem;">Numbers that define our success story</p>
      </div>
    </div>
    
<?php
    $stats = \App\Models\Stat::where('is_active', true)->orderBy('order')->get();
?>

<?php if($stats->count() > 0): ?>
<div class="row g-0 justify-content-center">
  <div class="col-12">
    <div class="stats-bar" style="background: rgba(255,255,255,0.05); border-radius: 20px; padding: 40px 20px; border: 1px solid rgba(255,255,255,0.1);">
      <div class="row g-4 text-center align-items-center">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($index > 0 && ($index % 2) == 0): ?>
        <div class="col-auto d-none d-lg-block">
          <div style="width: 1px; height: 80px; background: rgba(255,255,255,0.2);"></div>
        </div>
        <?php endif; ?>
        <div class="col-6 col-lg wow animate__fadeInUp" data-wow-delay="<?php echo e(0.1 + ($index * 0.1)); ?>s">
          <div class="stat-item">
            <div class="stat-icon" style="width: 60px; height: 60px; background: rgba(255,193,7,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; transform: rotate(45deg);">
              <i class="fa-solid <?php echo e($stat->icon); ?>" style="color: var(--theme-color2); font-size: 1.5rem; transform: rotate(-45deg);"></i>
            </div>
            <div class="stat-number">
              <span class="counter-number"><?php echo e($stat->value); ?></span>+
            </div>
            <div class="stat-label" style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-top: 5px;"><?php echo e($stat->title); ?></div>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
</section>

<style>
    .stat-item:hover .stat-icon {
      background: var(--theme-color2) !important;
      transform: rotate(0deg) scale(1.1) !important;
      transition: all 0.3s ease;
    }
    .stat-item:hover .stat-icon i {
      color: #0e3556 !important;
      transform: rotate(0deg) !important;
    }
    .stat-item:hover .stat-number {
      color: var(--theme-color2) !important;
      transition: all 0.3s ease;
    }
    @keyframes pulse {
      0%, 100% { transform: scale(1); opacity: 0.5; }
      50% { transform: scale(1.1); opacity: 0.3; }
    }
    .strength-bg-circle {
      animation: pulse 4s infinite ease-in-out;
    }
  </style>
</section>

<!--==============================
    Services Section
============================== -->
<section class="testimonial-layout1 space">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-xl-6 col-lg-7 col-auto">
        <div class="title-area mt-n1 animation-style1 title-anime">
          <span class="sec-subtitle justify-content-start text-theme title-anime__title"><img src="assets/img/shapes/left-title-shape.svg" alt="shape">Our Services<img src="assets/img/shapes/right-title-shape.svg" alt="shape"></span>
          <h2 class="sec-title text-title title-anime__title">What We<span class="title-higlight text-secondary inline"> Offer</span></h2>
        </div>
      </div>
      <div class="col-xl-6 col-lg-5 col-auto">
        <div class="title-area mb-60">
          <div class="d-flex justify-content-end align-items-center gap-2">
            <button class="icon-btn2" data-slick-prev=".testi-carousel">
              <i class="fal fa-long-arrow-left"></i>
            </button>
            <button class="icon-btn2" data-slick-next=".testi-carousel">
              <i class="fal fa-long-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="row gx-2">
      <div class="col-xl-3 d-none d-xl-block d-none">
        <div class="testi-bg1 wow animate__fadeInUp position-relative" data-wow-delay="0.25s">
          <img src="assets/img/bg/services.png" alt="testi image" style="filter: brightness(0.6);">
        </div>
      </div>
      <div class="col-xl-9">
        <div class="testi-body position-relative" data-bg-src="assets/img/bg/services-bg.jpg">
          <div class="row vs-carousel testi-carousel" data-slide-show="2" data-lg-slide-show="2" data-md-slide-show="1" data-sm-slide-show="1" data-xs-slide-show="1" data-arrows="true" data-dots="false" data-infinite="true" data-autoplay="false">
            <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-xl-6 wow animate__fadeInUp" data-wow-delay="<?php echo e(0.25 + ($loop->index * 0.2)); ?>s">
              <div class="testi-style1 service-box" style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); margin: 10px;">
                <?php if($service->image): ?>
                <div class="service-icon-wrap" style="width: 70px; height: 70px; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 0 var(--theme-color2); margin-bottom: 20px; overflow: hidden; background: #f8f9fa;">
                  <img src="<?php echo e(asset('storage/' . $service->image)); ?>" alt="<?php echo e($service->name); ?>" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <?php else: ?>
                <div class="service-icon-wrap" style="background: #0e3556; width: 70px; height: 70px; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 0 var(--theme-color2); margin-bottom: 20px;">
                  <i class="fa-solid fa-gear" style="color: #fff; font-size: 1.8rem;"></i>
                </div>
                <?php endif; ?>
                <h3 style="color: #0e3556; font-size: 15px; font-weight: 700; margin-bottom: 15px; text-transform: capitalize;"><?php echo e($service->name); ?></h3>
                <p style="color: #555; font-size: 0.95rem; line-height: 1.7; margin-bottom: 20px;"><?php echo e(Str::limit($service->short_description ?? 'Professional service tailored to your needs.', 100)); ?></p>
                <a href="<?php echo e(route('service-details', $service->slug)); ?>" class="read-more-btn" style="color: #0e3556; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 2px solid #0e3556; padding: 10px 20px; border-radius: 6px; transition: all 0.3s ease;">
                  Read More <i class="fa-solid fa-chevron-right" style="font-size: 0.8rem;"></i>
                </a>
              </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <!-- Default fallback if no services -->
            <div class="col-xl-6 wow animate__fadeInUp" data-wow-delay="0.25s">
              <div class="testi-style1 service-box" style="background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 8px 30px rgba(0,0,0,0.1); margin: 10px;">
                <div class="service-icon-wrap" style="background: #0e3556; width: 70px; height: 70px; border-radius: 8px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 0 var(--theme-color2); margin-bottom: 20px;">
                  <i class="fa-solid fa-laptop-code" style="color: #fff; font-size: 1.8rem;"></i>
                </div>
                <h3 style="color: #0e3556; font-size: 1.3rem; font-weight: 700; margin-bottom: 15px; text-transform: uppercase;">Web Development</h3>
                <p style="color: #555; font-size: 0.95rem; line-height: 1.7; margin-bottom: 20px;">Build responsive, user-friendly websites that provide intuitive experience.</p>
                <a href="#" class="read-more-btn" style="color: #0e3556; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 2px solid #0e3556; padding: 10px 20px; border-radius: 6px; transition: all 0.3s ease;">
                  Read More <i class="fa-solid fa-chevron-right" style="font-size: 0.8rem;"></i>
                </a>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--==============================
    Working Process Section
============================== -->
<section class="working-process space" style="background: #0e3556; position: relative; overflow: hidden;">
  <div class="container position-relative" style="z-index: 2;">
    <div class="row justify-content-center mb-5">
      <div class="col-xl-8 text-center">
        <div class="title-area animation-style1 title-anime">
          <span class="sec-subtitle justify-content-center text-body title-anime__title"><img src="<?php echo e(asset('assets/img/shapes/left-title-shape2.svg')); ?>" alt="shape">Our 6 Step Process<img src="<?php echo e(asset('assets/img/shapes/right-title-shape2.svg')); ?>" alt="shape"></span>
          <h2 class="sec-title text-body title-anime__title" style="font-size: 2.2rem; font-weight: 800;">How We Deliver Success</h2>
        </div>
      </div>
    </div>
    
    <div class="row g-3 justify-content-center">
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.25s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">01</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-comments" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Discovery & Consultation</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">We discuss your requirements, goals, and vision to understand your business needs perfectly.</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.35s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">02</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-pen-ruler" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Strategy & Planning</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">Our experts create a detailed roadmap and design blueprint tailored to your specific requirements.</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.45s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">03</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-code" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Development & Design</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">We build your solution using cutting-edge technologies with regular updates and quality checks.</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.55s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">04</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-magnifying-glass-chart" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Testing & Quality</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">Rigorous testing ensures your product meets the highest standards of performance and reliability.</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.65s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">05</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-rocket" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Launch & Deployment</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">We deploy your project with proper configuration and ensure smooth go-live experience.</p>
        </div>
      </div>
      
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.75s">
        <div class="process-box text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px 20px; position: relative; transition: all 0.3s ease;">
          <div class="process-number" style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--theme-color2); color: #0e3556; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">06</div>
          <div class="process-icon" style="width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 12px auto 15px; border: 2px solid var(--theme-color2);">
            <i class="fa-solid fa-headset" style="color: var(--theme-color2); font-size: 1.7rem;"></i>
          </div>
          <h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px;">Support & Growth</h3>
          <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.5;">Ongoing support and optimization to help your business grow continuously in the digital world.</p>
        </div>
      </div>
    </div>
    
    <div class="row mt-5">
      <div class="col-12 text-center">
        <a href="<?php echo e(route('contact')); ?>" class="vs-btn" style="background: var(--theme-color2); color: #0e3556; font-weight: 700; padding: 15px 40px; border-radius: 8px; text-decoration: none; display: inline-block; transition: all 0.3s ease;">
          Start Your Project <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
      </div>
    </div>
  </div>
  
  <span class="shape-mockup moving d-xxl-block d-none" style="left: 5%; top: 15%;"><img src="<?php echo e(asset('assets/img/shapes/dot-shape.png')); ?>" alt="shape" style="opacity: 0.3;"></span>
  <span class="shape-mockup moving d-xxl-block d-none" style="right: 8%; bottom: 20%;"><img src="<?php echo e(asset('assets/img/shapes/dot-shape.png')); ?>" alt="shape" style="opacity: 0.3;"></span>
  
  <style>
    .process-box:hover {
      background: rgba(255,255,255,0.1) !important;
      transform: translateY(-10px);
      border-color: var(--theme-color2) !important;
    }
    .process-box:hover .process-icon {
      background: var(--theme-color2) !important;
    }
    .process-box:hover .process-icon i {
      color: #0e3556 !important;
    }
  </style>
</section>

<!--==============================
    Tools We Use Section
============================== -->
<section class="tools-we-use space" style="position: relative; overflow: hidden;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-xl-10 text-center">
        <h2 class="tools-title" style="font-size: 2.5rem; font-weight: 800; text-transform: ; margin-bottom: 20px;">
          <span style="color: var(--theme-color2);">Tools</span> <span style="color: #0e3556;">We Use</span>
        </h2>
        <p style="color: #555; font-size: 1rem; line-height: 1.8; max-width: 900px; margin: 0 auto;">
          To deliver top-notch digital marketing and web development services, we rely on industry-leading tools that ensure the best results for your business.
        </p>
      </div>
    </div>
    
    <div class="row mt-5">
      <div class="col-12">
        <div class="tools-carousel-wrapper" style="position: relative; overflow: hidden; padding: 20px 0;">
          <?php
            $tools = \App\Models\Tool::where('is_active', true)
                      ->orderBy('order')
                      ->get();
          ?>
          
          <?php if($tools->count() > 0): ?>
            <div class="tools-track" style="display: flex; gap: 30px; animation: scrollTools 30s linear infinite;">
              <?php $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tool): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="tool-item" style="flex-shrink: 0; background: #fff; border-radius: 12px; padding: 20px 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); display: flex; align-items: center; justify-content: center; min-width: 180px; height: 80px;">
                <?php if($tool->logo): ?>
                  <img src="<?php echo e(asset('storage/' . $tool->logo)); ?>" alt="<?php echo e($tool->name); ?>" style="max-height: 50px; max-width: 150px; object-fit: contain;">
                <?php elseif($tool->icon_class): ?>
                  <i class="<?php echo e($tool->icon_class); ?> me-2" style="font-size: 1.5rem; color: var(--theme-color2);"></i>
                  <span style="font-size: 1.3rem; font-weight: 700; color: #0e3556;"><?php echo e($tool->name); ?></span>
                <?php else: ?>
                  <span style="font-size: 1.3rem; font-weight: 700; color: #0e3556;"><?php echo e($tool->name); ?></span>
                <?php endif; ?>
              </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
              <!-- Duplicate for seamless loop -->
              <?php $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tool): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="tool-item" style="flex-shrink: 0; background: #fff; border-radius: 12px; padding: 20px 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); display: flex; align-items: center; justify-content: center; min-width: 180px; height: 80px;">
                <?php if($tool->logo): ?>
                  <img src="<?php echo e(asset('storage/' . $tool->logo)); ?>" alt="<?php echo e($tool->name); ?>" style="max-height: 50px; max-width: 150px; object-fit: contain;">
                <?php elseif($tool->icon_class): ?>
                  <i class="<?php echo e($tool->icon_class); ?> me-2" style="font-size: 1.5rem; color: var(--theme-color2);"></i>
                  <span style="font-size: 1.3rem; font-weight: 700; color: #0e3556;"><?php echo e($tool->name); ?></span>
                <?php else: ?>
                  <span style="font-size: 1.3rem; font-weight: 700; color: #0e3556;"><?php echo e($tool->name); ?></span>
                <?php endif; ?>
              </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          <?php else: ?>
            <div class="text-center text-muted py-5">
              <p>No tools available at the moment.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  
  <style>
    @keyframes scrollTools {
      0% { transform: translateX(0); }
      100% { transform: translateX(-100%); }
    }
    .tools-track:hover {
      animation-play-state: paused;
    }
    .tool-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
      border: 2px solid var(--secondary-color);
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
      .tools-title,
      .section-title {
        font-size: 30px !important;
      }
    }
  </style>
</section>

<!--==============================
    Testimonials Section
============================== -->
<?php if($videoTestimonials->count() > 0 || $textTestimonials->count() > 0): ?>
<section class="testimonials-section space" style="padding: 80px 0; background: #f8f9fa;">
  <div class="container">
    
    <!-- What Our Clients Say -->
    <?php if($videoTestimonials->count() > 0): ?>
    <div class="row mb-5">
      <div class="col-12 text-center mb-4">
        <h2 class="section-title" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 15px;">
          <span style="color: var(--theme-color2);">What Our</span> <span style="color: #0e3556;">Clients Say</span>
        </h2>
        <p style="color: #666; max-width: 700px; margin: 0 auto;">Hear from our satisfied clients about their experience working with us.</p>
      </div>
    </div>
    
    <div class="row g-4">
      <?php $__currentLoopData = $videoTestimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4">
        <div class="video-testimonial-card" style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); height: 100%; transition: transform 0.3s ease;">
          <div class="testimonial-thumbnail-wrapper position-relative" style="cursor: pointer;" onclick="openVideoModal('<?php echo e($testimonial->video_id); ?>', '<?php echo e($testimonial->name); ?>')">
            <?php if($testimonial->thumbnail && !$testimonial->use_default_thumbnail): ?>
              <img src="<?php echo e(asset('storage/' . $testimonial->thumbnail)); ?>" alt="<?php echo e($testimonial->name); ?>" style="width: 100%; height: 250px; object-fit: cover;">
            <?php else: ?>
              <img src="<?php echo e($testimonial->youtube_thumbnail); ?>" alt="<?php echo e($testimonial->name); ?>" style="width: 100%; height: 250px; object-fit: cover;">
            <?php endif; ?>
            <div class="play-button-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 70px; height: 70px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 20px rgba(0,0,0,0.3); transition: all 0.3s ease;">
              <i class="bi bi-play-circle" style="font-size: 2.2rem; color: var(--theme-color2);"></i>
            </div>
          </div>
          <div class="testimonial-content" style="padding: 25px;">
            <h4 style="margin: 0 0 8px; font-size: 1.2rem; font-weight: 600; color: #0e3556;"><?php echo e($testimonial->name); ?></h4>
            <?php if($testimonial->designation): ?>
            <p style="margin: 0 0 15px; color: #888; font-size: 0.9rem;"><?php echo e($testimonial->designation); ?></p>
            <?php endif; ?>
            <p style="color: #555; line-height: 1.6; margin: 0; font-size: 0.95rem;"><?php echo e(Str::limit($testimonial->description, 100)); ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
    
    <!-- Client Reviews -->
    <?php if($textTestimonials->count() > 0): ?>
    <div class="row mt-5 pt-4">
      <div class="col-12 text-center mb-4">
        <h2 class="section-title" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 15px;">
          <span style="color: var(--theme-color2);">CLIENT</span> <span style="color: #0e3556;">REVIEWS</span>
        </h2>
        <p style="color: #666; max-width: 700px; margin: 0 auto;">What our clients say about working with us.</p>
      </div>
    </div>
    
    <div class="row g-4">
      <?php $__currentLoopData = $textTestimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="col-md-6 col-lg-4">
        <div class="text-testimonial-card" style="background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); position: relative; height: 100%; transition: transform 0.3s ease;">
          <i class="bi bi-quote" style="position: absolute; top: 20px; right: 20px; font-size: 3rem; color: rgba(0,102,204,0.1);"></i>
          
          <?php if($testimonial->image): ?>
          <div class="testimonial-image mb-3" style="text-align: center;">
            <img src="<?php echo e(asset('storage/' . $testimonial->image)); ?>" alt="<?php echo e($testimonial->name); ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--theme-color2);">
          </div>
          <?php endif; ?>
          
          <div class="testimonial-rating mb-2" style="text-align: center;">
            <?php for($i = 0; $i < $testimonial->rating; $i++): ?>
            <i class="bi bi-star-fill" style="color: #ffc107; font-size: 1.1rem;"></i>
            <?php endfor; ?>
          </div>
          
          <h4 style="margin: 10px 0 8px; font-size: 1.1rem; font-weight: 600; color: #0e3556; text-align: center;"><?php echo e($testimonial->name); ?></h4>
          <?php if($testimonial->designation): ?>
          <p style="margin: 0 0 15px; color: #888; font-size: 0.9rem; text-align: center;"><?php echo e($testimonial->designation); ?></p>
          <?php endif; ?>
          
          <p style="color: #555; line-height: 1.7; margin: 0; font-style: italic; font-size: 0.95rem; text-align: center;">"<?php echo e($testimonial->description); ?>"</p>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
    
  </div>
</section>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content" style="background: transparent; border: none;">
      <div class="modal-body p-0" style="border-radius: 16px; overflow: hidden; position: relative;">
        <button type="button" class="btn-close btn-close-white position-absolute" style="top: 10px; right: 10px; z-index: 1000; background: rgba(255,255,255,0.8);" data-bs-dismiss="modal" aria-label="Close" onclick="closeVideoModal()"></button>
        <div class="ratio ratio-16x9">
          <iframe id="videoFrame" src="" title="YouTube video" allowfullscreen allow="autoplay; encrypted-media"></iframe>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
var videoModalInstance = null;

function openVideoModal(videoId, title) {
  var iframe = document.getElementById('videoFrame');
  if (iframe) {
    iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0';
  }
  
  var modalElement = document.getElementById('videoModal');
  if (modalElement) {
    videoModalInstance = new bootstrap.Modal(modalElement, {
      backdrop: true,
      keyboard: true
    });
    videoModalInstance.show();
  }
}

function closeVideoModal() {
  var iframe = document.getElementById('videoFrame');
  if (iframe) {
    iframe.src = '';
  }
  
  if (videoModalInstance) {
    videoModalInstance.hide();
    videoModalInstance = null;
  }
}

// Close modal on backdrop click
document.addEventListener('DOMContentLoaded', function() {
  var modalElement = document.getElementById('videoModal');
  if (modalElement) {
    modalElement.addEventListener('hidden.bs.modal', function () {
      var iframe = document.getElementById('videoFrame');
      if (iframe) {
        iframe.src = '';
      }
    });
    
    modalElement.addEventListener('click', function(e) {
      if (e.target === this || e.target.classList.contains('modal-content')) {
        closeVideoModal();
      }
    });
  }
});
</script>
<?php endif; ?>

<!--==============================
    FAQ Section
============================== -->
<section class="faq-layout1 bg-theme position-relative">
  <div class="container z-index-common" style="max-width: 900px;">
    <div class="row gx-60 justify-content-center">
      <div class="col-xl-12 space wow animate__fadeInRight" data-wow-delay="0.25s">
        <div class="title-area mb-60 animation-style5 title-anime">
          <span class="sec-subtitle justify-content-start text-body title-anime__title"><img src="<?php echo e(asset('assets/img/shapes/left-title-shape2.svg')); ?>" alt="shape">FAQs<img src="<?php echo e(asset('assets/img/shapes/right-title-shape2.svg')); ?>" alt="shape"></span>
          <h2 class="sec-title text-body title-anime__title">Frequently Asked Any Questions</h2>
        </div>
        <div class="accordion accordion-style1" id="faqVersion1">
          <?php
            $faqs = \App\Models\Faq::where('status', 'active')
                      ->orderBy('order')
                      ->limit(7)
                      ->get();
          ?>
          
          <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <div class="accordion-item">
            <div class="accordion-header" id="heading<?php echo e($index + 1); ?>">
              <button class="accordion-button <?php echo e($index > 0 ? 'collapsed' : ''); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo e($index + 1); ?>" aria-expanded="<?php echo e($index === 0 ? 'true' : 'false'); ?>" aria-controls="collapse<?php echo e($index + 1); ?>"><?php echo e($faq->question); ?></button>
            </div>
            <div id="collapse<?php echo e($index + 1); ?>" class="accordion-collapse collapse <?php echo e($index === 0 ? 'show' : ''); ?>" aria-labelledby="heading<?php echo e($index + 1); ?>" data-bs-parent="#faqVersion1">
              <div class="accordion-body">
                <p><?php echo nl2br(e($faq->answer)); ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <div class="alert alert-info">
            <p>No FAQs available at the moment.</p>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <span class="shape-mockup moving d-xxl-block d-none" style="left: 7%; bottom: 10%;"><img src="<?php echo e(asset('assets/img/shapes/dot-shape.png')); ?>" alt="CTA shape"></span>
  <span class="shape-mockup moving d-xxl-block d-none" style="right: 7%; top: 10%;"><img src="<?php echo e(asset('assets/img/shapes/dot-shape.png')); ?>" alt="CTA shape"></span>
  <span class="shape-mockup wow animate__fadeInLeft d-xxl-block d-none" data-wow-delay="0.80s" style="left: 0px; top: 0px;"><img src="<?php echo e(asset('assets/img/shapes/cta-shape1.png')); ?>" style="opacity: 0.3;" alt="section shape"></span>
  <span class="shape-mockup wow animate__fadeInRight d-xxl-block d-none" data-wow-delay="0.80s" style="right: 0px; bottom: 0px;"><img src="<?php echo e(asset('assets/img/shapes/cta-shape2.png')); ?>" style="opacity: 0.3;" alt="section shape"></span>
</section>

<!--==============================
    Our Partners Section
============================== -->
<section class="our-partners space" style="background: #fff; position: relative; overflow: hidden; padding: 60px 0;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-xl-8 text-center">
        <h2 class="partners-title" style="font-size: 2.2rem; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">
          <span style="color: #0e3556;">Our</span> <span style="color: var(--theme-color2);">Partners</span>
        </h2>
        <p style="color: #666; font-size: 1rem;">Trusted by leading companies worldwide</p>
      </div>
    </div>
    
    <div class="row mt-4">
      <div class="col-12">
        <div class="partners-carousel-wrapper" style="position: relative; overflow: hidden; padding: 20px 0;">
          <div class="partners-track" style="display: flex; gap: 40px; animation: scrollPartners 25s linear infinite;">
            <?php $__empty_1 = true; $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <?php if($partner->logo): ?>
                  <img src="<?php echo e(asset('storage/' . $partner->logo)); ?>" alt="<?php echo e($partner->name); ?>" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
                <?php else: ?>
                  <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;"><?php echo e($partner->name); ?></span>
                <?php endif; ?>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <!-- Default partners if none exist -->
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">Google</span>
              </div>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">Microsoft</span>
              </div>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">Amazon</span>
              </div>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">Adobe</span>
              </div>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">Shopify</span>
              </div>
              <div class="partner-item" style="flex-shrink: 0; background: #f8f9fa; border-radius: 12px; padding: 25px 50px; display: flex; align-items: center; justify-content: center; min-width: 200px; height: 90px; border: 1px solid #e9ecef; transition: all 0.3s ease;">
                <span style="font-size: 1.4rem; font-weight: 700; color: #0e3556;">HubSpot</span>
              </div>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  
  <style>
    @keyframes scrollPartners {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .partners-track:hover {
      animation-play-state: paused;
    }
    .partner-item:hover {
      background: #fff !important;
      border-color: var(--theme-color2) !important;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transform: translateY(-3px);
    }
  </style>
</section>

<!--==============================
    Blog Section
============================== -->
<section class="blog-section space" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); position: relative; overflow: hidden;">
  <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,193,7,0.1); border-radius: 50%;"></div>
  <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(14,53,86,0.05); border-radius: 50%;"></div>
  
  <div class="container position-relative" style="z-index: 2;">
    <div class="row justify-content-center mb-5">
      <div class="col-xl-8 text-center">
        <span class="sec-subtitle justify-content-center text-theme title-anime__title" style="display: flex; align-items: center; justify-content: center; gap: 10px; color: var(--theme-color2); font-weight: 600; margin-bottom: 15px;">
          <img src="<?php echo e(asset('assets/img/shapes/left-title-shape2.svg')); ?>" alt="shape">Latest Articles<img src="<?php echo e(asset('assets/img/shapes/right-title-shape2.svg')); ?>" alt="shape">
        </span>
        <h2 class="sec-title" style="font-size: 2.5rem; font-weight: 800; color: #0e3556;">
          Our <span style="color: var(--theme-color2);">Blogs</span>
        </h2>
        <p style="color: #666; margin-top: 15px;">Stay updated with the latest trends and insights in technology</p>
      </div>
    </div>
    
    <div class="row g-4">
      <?php $__empty_1 = true; $__currentLoopData = $blogPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="<?php echo e(0.1 + ($loop->index * 0.1)); ?>s">
        <div class="blog-card" style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; height: 100%;">
          <div class="blog-image" style="position: relative; overflow: hidden; height: 220px;">
            <?php if($post->featured_image): ?>
              <img src="<?php echo e(asset('storage/' . $post->featured_image)); ?>" alt="<?php echo e($post->title); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
            <?php else: ?>
              <img src="<?php echo e(asset('assets/img/blog/default-blog.jpg')); ?>" onerror="this.src='https://via.placeholder.com/400x250/0e3556/ffffff?text=Blog+Post'" alt="<?php echo e($post->title); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
            <?php endif; ?>
            <div class="blog-date-badge" style="position: absolute; top: 15px; left: 15px; background: var(--theme-color2); color: #0e3556; padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.85rem;"><?php echo e($post->published_at->format('d M Y')); ?></div>
          </div>
          <div class="blog-content" style="padding: 25px;">
            <div class="blog-meta" style="display: flex; gap: 15px; margin-bottom: 15px; font-size: 0.85rem; color: #888;">
              <span style="font-size: 13px;"><i class="fa-solid fa-user" style="color: var(--theme-color2);"></i> <?php echo e($post->author_name); ?></span>
              <?php if($post->category): ?>
              <span style="font-size: 13px;"><i class="fa-solid fa-folder" style="color: var(--theme-color2);"></i> <?php echo e($post->category); ?></span>
              <?php endif; ?>
            </div>
            <h3 style="font-size: 13px; font-weight: 500; color: #0e3556; margin-bottom: 15px; line-height: 1.4;">
              <a href="<?php echo e(route('blog.show', $post->slug)); ?>" style="color: inherit; text-decoration: none;"><?php echo e(Str::limit($post->title, 60)); ?></a>
            </h3>
            <p style="color: #666; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px;"><?php echo e(Str::limit(strip_tags($post->short_description ?? $post->content), 120)); ?></p>
            <a href="<?php echo e(route('blog.show', $post->slug)); ?>" style="display: inline-flex; align-items: center; gap: 8px; color: #0e3556; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">Read More <i class="fa-solid fa-arrow-right" style="transition: transform 0.3s ease;"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <!-- Default placeholder if no blog posts -->
      <div class="col-lg-4 col-md-6 wow animate__fadeInUp" data-wow-delay="0.1s">
        <div class="blog-card" style="background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s ease; height: 100%;">
          <div class="blog-image" style="position: relative; overflow: hidden; height: 220px;">
            <img src="<?php echo e(asset('assets/img/blog/blog-img-1-1.jpg')); ?>" alt="Blog" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
            <div class="blog-date-badge" style="position: absolute; top: 15px; left: 15px; background: var(--theme-color2); color: #0e3556; padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.85rem;">Coming Soon</div>
          </div>
          <div class="blog-content" style="padding: 25px;">
            <div class="blog-meta" style="display: flex; gap: 15px; margin-bottom: 15px; font-size: 0.85rem; color: #888;">
              <span><i class="fa-solid fa-info-circle" style="color: var(--theme-color2);"></i> Blog Posts Coming Soon</span>
            </div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 15px; line-height: 1.4;">Stay Tuned!</h3>
            <p style="color: #666; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px;">We're working on some amazing content. Check back soon for insightful articles.</p>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
    
    <div class="row mt-5">
      <div class="col-12 text-center">
        <a href="<?php echo e(route('blog')); ?>" class="vs-btn" style="background: #0e3556; color: #fff; padding: 15px 40px; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: 600; transition: all 0.3s ease;">View All Blogs <i class="fa-solid fa-arrow-right ms-2"></i></a>
      </div>
    </div>
  </div>
  
  <style>
    .blog-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important;
    }
    .blog-card:hover .blog-image img {
      transform: scale(1.1);
    }
    .blog-card:hover a[href*="blog"] {
      color: var(--theme-color2) !important;
    }
    .blog-card:hover a[href*="blog"] i {
      transform: translateX(5px);
    }
  </style>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Page-specific CSS if needed */
.service-card {
    background: #fff;
    padding: 35px 30px;
    border-radius: 20px;
    transition: all 0.3s ease;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    border: 1px solid rgba(0,0,0,0.05);
}
.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    border-color: var(--theme-color);
}
.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--theme-color) 0%, var(--secondary-color) 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
}
.service-icon i {
    font-size: 32px;
    color: #fff;
}
.service-card h4 a {
    color: var(--title-color);
    text-decoration: none;
}
.service-link {
    color: var(--theme-color);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}
.service-link:hover {
    gap: 10px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Page-specific JavaScript
new WOW().init();

// Popup Functions
function openPopup(popupId) {
    document.getElementById(popupId).style.display = 'flex';
}

function closePopup(popupId) {
    document.getElementById(popupId).style.display = 'none';
}

// Close popup when clicking outside
window.onclick = function(event) {
    if (event.target && event.target.classList && event.target.classList.contains('quick-popup')) {
        event.target.style.display = 'none';
    }
    // Also handle WhatsApp popup
    const whatsappModal = document.getElementById('whatsappPopup');
    if (event.target === whatsappModal) {
        closeWhatsAppPopup();
    }
}

// WhatsApp Popup Functions
function openWhatsAppPopup() {
    const modal = document.getElementById('whatsappPopup');
    if (!modal) return;
    
    const content = modal.querySelector('.popup-content');
    
    // Show the modal
    modal.style.display = 'flex';
    
    // Trigger reflow
    void modal.offsetWidth;
    
    // Animate in
    modal.style.alignItems = 'center';
    if (content) {
        content.style.transform = 'translateY(0)';
        content.style.opacity = '1';
    }
    
    document.body.style.overflow = 'hidden';
}

function closeWhatsAppPopup() {
    const modal = document.getElementById('whatsappPopup');
    if (!modal) return;
    
    const content = modal.querySelector('.popup-content');
    
    // Animate out
    if (content) {
        content.style.transform = 'translateY(20px)';
        content.style.opacity = '0';
    }
    
    // Wait for animation then hide
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 400);
}

function startWhatsAppChat() {
    // WhatsApp number from admin settings
    const phoneNumber = '<?php echo e(str_replace('-', '', \App\Helpers\SiteSettings::get('whatsapp_number', '919876543210'))); ?>';
    const defaultMessage = 'Hello SpiTech! I would like to know more about your services.';
    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(defaultMessage)}`;
    
    // Open WhatsApp in new tab
    window.open(whatsappUrl, '_blank');
    
    // Close the popup
    closeWhatsAppPopup();
}

// Floating Quick Bar - Shows after About Section v2
(function() {
    let quickBar = document.getElementById('floatingQuickBar');
    let aboutSection = document.querySelector('.about-layout1');
    let isVisible = false;
    
    console.log('Quick Bar Init - Element found:', !!quickBar, 'About found:', !!aboutSection);
    
    function toggleQuickBar() {
        if (!quickBar || !aboutSection) {
            console.log('Quick Bar - Missing elements');
            return;
        }
        
        let aboutRect = aboutSection.getBoundingClientRect();
        let triggerPoint = window.innerHeight * 0.5; // Show when about section is 50% visible
        let shouldShow = aboutRect.top <= triggerPoint && aboutRect.bottom >= 0;
        
        console.log('Quick Bar - About top:', aboutRect.top, 'Trigger:', triggerPoint, 'Should show:', shouldShow, 'Is visible:', isVisible);
        
        // Show quick bar when user scrolls to about section
        if (shouldShow) {
            if (!isVisible) {
                isVisible = true;
                quickBar.style.display = 'flex';
                quickBar.style.visibility = 'visible';
                // Small delay to allow display change to apply before opacity transition
                setTimeout(function() {
                    quickBar.style.opacity = '1';
                }, 10);
                console.log('Quick Bar - SHOWN');
            }
        } else {
            if (isVisible) {
                isVisible = false;
                quickBar.style.opacity = '0';
                quickBar.style.visibility = 'hidden';
                setTimeout(function() {
                    if (!isVisible) {
                        quickBar.style.display = 'none';
                    }
                }, 400); // Match CSS transition duration
                console.log('Quick Bar - HIDDEN');
            }
        }
    }
    
    // Check on scroll and load
    window.addEventListener('scroll', toggleQuickBar);
    window.addEventListener('load', function() {
        console.log('Quick Bar - Window loaded');
        toggleQuickBar();
    });
    // Initial check after a short delay to ensure DOM is ready
    setTimeout(toggleQuickBar, 100);
})();

// Counter Animation for Our Strength Section - Values rendered server-side
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/home.blade.php ENDPATH**/ ?>