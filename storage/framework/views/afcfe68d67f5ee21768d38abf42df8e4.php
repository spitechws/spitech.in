

<?php $__env->startSection('title', $service->name . ' - SpiTech Services'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Floating Quick Bar Styles */
    .floating-quick-bar {
        position: fixed;
        right: 15px;
        top: 50%;
        transform: translate(0, -50%);
        opacity: 0;
        z-index: 99999 !important;
        display: none;
        flex-direction: column;
        gap: 10px;
        transition: all 0.4s ease;
        visibility: hidden;
    }
    
    .floating-quick-bar.show {
        opacity: 1;
        visibility: visible;
    }
    
    .quick-bar-btn {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        border: 2px solid var(--theme-color2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .quick-bar-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    
    .quick-bar-btn i {
        color: var(--theme-color2);
        font-size: 1.2rem;
    }
    
    .quick-bar-btn.whatsapp-btn {
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        border: 2px solid #fff;
    }
    
    .quick-bar-btn.whatsapp-btn i {
        color: #fff;
    }
    
    /* Popup Styles */
    .quick-popup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.6);
        z-index: 10000;
        justify-content: center;
        align-items: center;
    }
    
    .popup-content {
        background: #fff;
        border-radius: 20px;
        padding: 35px;
        max-width: 450px;
        width: 90%;
        position: relative;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: popupSlide 0.3s ease-out;
    }
    
    @keyframes popupSlide {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .popup-close-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 35px;
        height: 35px;
        background: #f8f9fa;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }
    
    .popup-close-btn:hover {
        background: #e9ecef;
        transform: rotate(90deg);
    }
    
    .popup-close-btn i {
        color: #0e3556;
    }
    
    .popup-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        text-decoration: none;
        color: #0e3556;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-bottom: 12px;
        border-left: 4px solid var(--theme-color2);
    }
    
    .popup-link:hover {
        transform: translateX(5px);
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    }
    
    .popup-link i {
        color: var(--theme-color2);
        font-size: 1.2rem;
    }
    
    .social-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .social-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        background: #f8f9fa;
        border-radius: 12px;
        text-decoration: none;
        color: #0e3556;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .social-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    
    .location-info-box {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 20px;
    }
    
    .location-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .location-item:last-child {
        margin-bottom: 0;
    }
    
    .location-icon {
        width: 50px;
        height: 50px;
        background: var(--theme-color2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .location-icon i {
        color: #0e3556;
        font-size: 1.3rem;
    }
    
    .map-btn {
        display: block;
        text-align: center;
        padding: 15px;
        background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        color: #fff;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .map-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(14,53,86,0.3);
    }
    
    /* Service Details Page Styles */
    :root {
        --primary-gradient: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        --secondary-gradient: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        --accent-gradient: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
    }
    
    /* Hero Section */
    .service-hero-section {
        background: var(--primary-gradient);
        /* padding: 140px 0 200px; */
        position: relative;
        overflow: hidden;
    }
    
    .service-hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,193,7,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: pulse 3s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    .service-hero-title {
        color: #fff;
        font-size: 20px !important;
        font-weight: 700;
        margin-bottom: 25px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    
    .service-hero-subtitle {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        line-height: 1.8;
        max-width: 600px;
    }
    
    /* Breadcrumb Modern */
    .breadcrumb-modern {
        position: absolute;
        bottom: 40px;
        right: 10%;
        z-index: 3;
        animation: slideInRight 0.6s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .breadcrumb-box {
        background: var(--theme-color2);
        padding: 18px 35px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
    }
    
    .breadcrumb-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .breadcrumb-list li a {
        color: #0e3556;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .breadcrumb-list li a:hover {
        color: #fff;
    }
    
    .breadcrumb-separator {
        color: #0e3556;
        font-weight: bold;
    }
    
    /* Service Details Content */
    .service-details-content h1,
    .service-details-content h2,
    .service-details-content h3,
    .service-details-content h4,
    .service-details-content h5,
    .service-details-content h6 {
        font-size: 20px !important;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 1rem;
    }
    
    .service-details-content p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
        margin-bottom: 1.5rem;
    }
    
    .service-details-content ul,
    .service-details-content ol {
        margin-bottom: 1.5rem;
        padding-left: 20px;
    }
    
    .service-details-content ul li {
        margin-bottom: 10px;
    }
    
    .service-details-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 20px 0;
    }
        margin-top: -100px;
        position: relative;
        z-index: 10;
    }
    
    /* Service Image Card */
    .service-image-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        margin-bottom: 50px;
        transition: transform 0.3s ease;
    }
    
    .service-image-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 70px rgba(0,0,0,0.2);
    }
    
    .service-image-card img {
        width: 100%;
        height: 500px;
        object-fit: cover;
    }
    
    /* Content Sections */
    .service-detail-section {
        background: #fff;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        margin-bottom: 40px;
    }
    
    .section-heading {
        font-size: 20px !important;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }
    
    .section-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 80px;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }
    
    /* Feature Cards Grid */
    .feature-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-top: 30px;
    }
    
    @media (max-width: 991px) {
        .feature-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 575px) {
        .feature-cards-grid {
            grid-template-columns: 1fr;
        }
    }
    
    .feature-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        padding: 30px 25px;
        border-radius: 16px;
        border: 2px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }
    
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(14,53,86,0.15);
        border-color: rgba(14,53,86,0.2);
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 10px 25px rgba(14,53,86,0.3);
        transition: all 0.3s ease;
    }
    
    .feature-card:hover .feature-icon {
        background: linear-gradient(135deg, #1a4a6e 0%, #0e3556 100%);
        transform: rotateY(180deg);
    }
    
    .feature-icon i {
        color: #fff;
        font-size: 28px;
    }
    
    .feature-card h5 {
        color: #0e3556;
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    
    .feature-card p {
        color: #666;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }
    
    /* Process Steps */
    .process-steps-container {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 20px;
        margin-top: 40px;
    }
    
    @media (max-width: 1199px) {
        .process-steps-container {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 767px) {
        .process-steps-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .process-step-item {
        background: #fff;
        padding: 25px 20px;
        border-radius: 16px;
        text-align: center;
        border: 2px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .process-step-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .process-step-item:hover::before {
        transform: scaleX(1);
    }
    
    .process-step-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        border-color: var(--theme-color);
    }
    
    .step-number-badge {
        width: 60px;
        height: 60px;
        background: var(--primary-gradient);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        box-shadow: 0 8px 20px rgba(14,53,86,0.25);
        position: relative;
    }
    
    .step-number-badge::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 2px solid rgba(14,53,86,0.15);
        animation: ripple 2s infinite;
    }
    
    @keyframes ripple {
        0% { transform: scale(1); opacity: 1; }
        100% { transform: scale(1.3); opacity: 0; }
    }
    
    .step-number {
        color: #fff;
        font-size: 24px;
        font-weight: 800;
    }
    
    .process-step-item h5 {
        color: #0e3556;
        font-weight: 700;
        font-size: 15px;
        margin-bottom: 8px;
        line-height: 1.3;
    }
    
    .process-step-item p {
        color: #666;
        font-size: 12px;
        margin: 0;
    }
    
    /* FAQ Accordion Modern */
    .faq-accordion-modern {
        margin-top: 30px;
    }
    
    .faq-item {
        background: #fff;
        border-radius: 16px;
        margin-bottom: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 2px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .faq-item:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .faq-question {
        width: 100%;
        padding: 25px 30px;
        background: #fff;
        border: none;
        text-align: left;
        font-size: 18px;
        font-weight: 600;
        color: #0e3556;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .faq-question i {
        color: var(--theme-color);
        font-size: 20px;
        transition: transform 0.3s ease;
    }
    
    .faq-question.active {
        background: var(--primary-gradient);
        color: #fff;
    }
    
    .faq-question.active i {
        transform: rotate(180deg);
        color: #fff;
    }
    
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-answer-content {
        padding: 0 30px 25px;
        color: #666;
        line-height: 1.8;
    }
    
    /* CTA Section */
    .cta-urgent-section {
        background: var(--primary-gradient);
        border-radius: 24px;
        padding: 60px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-top: 50px;
    }
    
    .cta-urgent-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }
    
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .cta-content {
        position: relative;
        z-index: 1;
    }
    
    .cta-urgent-section h3 {
        font-size: 20px !important;
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    .cta-urgent-section p {
        font-size: 18px;
        margin-bottom: 30px;
        opacity: 0.95;
    }
    
    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-cta-primary {
        background: #fff;
        color: #0e3556;
        padding: 18px 40px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-cta-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    
    .btn-cta-secondary {
        background: rgba(255,255,255,0.15);
        color: #fff;
        padding: 18px 40px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-cta-secondary:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-3px);
    }
    
    /* Sidebar Widget */
    .sidebar-widget-modern {
        background: #fff;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    .widget-title-modern {
        font-size: 20px !important;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid var(--theme-color);
    }
    
    .services-list-modern {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .services-list-modern li {
        margin-bottom: 12px;
    }
    
    .services-list-modern li a {
        display: block;
        padding: 15px 20px;
        background: var(--secondary-gradient);
        border-radius: 10px;
        color: #0e3556;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .services-list-modern li a:hover {
        background: var(--primary-gradient);
        color: #fff;
        transform: translateX(5px);
    }
    
    .services-list-modern li.current-item a {
        background: var(--primary-gradient);
        color: #fff;
    }
    
    /* Contact Info Widget */
    .contact-info-widget {
        background: var(--primary-gradient);
        padding: 35px;
        border-radius: 20px;
        color: #fff;
    }
    
    .contact-info-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .contact-info-item:last-child {
        margin-bottom: 0;
    }
    
    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .contact-icon i {
        color: #fff;
        font-size: 20px;
    }
    
    .contact-text {
        color: #fff;
        font-size: 15px;
    }
    
    /* Responsive */
    @media (max-width: 991px) {
        .service-hero-title {
            font-size: 2.5rem;
        }
        
        .breadcrumb-modern {
            position: relative;
            bottom: auto;
            right: auto;
            margin-top: 30px;
        }
        
        .service-content-wrapper {
            margin-top: 0;
        }
        
        .service-image-card img {
            height: 350px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Floating Quick Bar -->
<div class="floating-quick-bar" id="floatingQuickBar">
  <!-- Social Links Button -->
  <button class="quick-bar-btn" onclick="openPopup('socialPopup')">
    <i class="fa-solid fa-share-nodes"></i>
  </button>
  
  <!-- Quick Links Button -->
  <button class="quick-bar-btn" onclick="openPopup('menuPopup')">
    <i class="fa-solid fa-bars"></i>
  </button>
  
  <!-- Location Button -->
  <button class="quick-bar-btn" onclick="openPopup('locationPopup')">
    <i class="fa-solid fa-location-dot"></i>
  </button>
  
  <!-- Live Chat Button -->
  <button class="quick-bar-btn whatsapp-btn" onclick="openWhatsAppPopup()">
    <i class="fa-solid fa-comments"></i>
  </button>
</div>

<!-- Social Links Popup -->
<div id="socialPopup" class="quick-popup">
  <div class="popup-content">
    <button onclick="closePopup('socialPopup')" class="popup-close-btn">
      <i class="fa-solid fa-times"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Follow Us</h3>
    <div class="social-grid">
      <a href="#" class="social-link">
        <i class="fa-brands fa-facebook-f" style="color: #1877F2;"></i> Facebook
      </a>
      <a href="#" class="social-link">
        <i class="fa-brands fa-instagram" style="color: #E4405F;"></i> Instagram
      </a>
      <a href="#" class="social-link">
        <i class="fa-brands fa-linkedin-in" style="color: #0A66C2;"></i> LinkedIn
      </a>
      <a href="https://wa.me/919876543210" target="_blank" class="social-link">
        <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> WhatsApp
      </a>
    </div>
  </div>
</div>

<!-- Quick Links / Menu Popup -->
<div id="menuPopup" class="quick-popup">
  <div class="popup-content">
    <button onclick="closePopup('menuPopup')" class="popup-close-btn">
      <i class="fa-solid fa-times"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Quick Navigation</h3>
    <a href="<?php echo e(route('home')); ?>" class="popup-link">
      <i class="fa-solid fa-house"></i> Home
    </a>
    <a href="<?php echo e(route('about-us')); ?>" class="popup-link">
      <i class="fa-solid fa-info-circle"></i> About Us
    </a>
    <a href="<?php echo e(url('/services')); ?>" class="popup-link">
      <i class="fa-solid fa-briefcase"></i> Services
    </a>
    <a href="<?php echo e(route('portfolio')); ?>" class="popup-link">
      <i class="fa-solid fa-images"></i> Portfolio
    </a>
    <a href="<?php echo e(route('blog')); ?>" class="popup-link">
      <i class="fa-solid fa-blog"></i> Blog
    </a>
    <a href="<?php echo e(route('contact')); ?>" class="popup-link">
      <i class="fa-solid fa-envelope"></i> Contact Us
    </a>
  </div>
</div>

<!-- Location Popup -->
<div id="locationPopup" class="quick-popup">
  <div class="popup-content">
    <button onclick="closePopup('locationPopup')" class="popup-close-btn">
      <i class="fa-solid fa-times"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 25px;">Our Location</h3>
    
    <div class="location-info-box">
      <div class="location-item">
        <div class="location-icon">
          <i class="fa-solid fa-building"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">SpiTech Office</h4>
          <p style="color: #666; font-size: 0.95rem; line-height: 1.6;">14/178, Samanvaya Bhawan, Vidya Nagar, Bilaspur-495001, Chhattisgarh, India</p>
        </div>
      </div>
      
      <div class="location-item">
        <div class="location-icon">
          <i class="fa-solid fa-phone"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">Phone</h4>
          <p style="color: #666; font-size: 0.95rem;"><a href="tel:+91<?php echo e(str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '7752413572'))); ?>" style="color: #0e3556; text-decoration: none;"><?php echo e(\App\Helpers\SiteSettings::get('contact_phone', '07752-413572')); ?></a></p>
        </div>
      </div>
      
      <div class="location-item">
        <div class="location-icon">
          <i class="fa-solid fa-envelope"></i>
        </div>
        <div>
          <h4 style="color: #0e3556; font-weight: 700; margin-bottom: 5px;">Email</h4>
          <p style="color: #666; font-size: 0.95rem;"><a href="mailto:<?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?>" style="color: #0e3556; text-decoration: none;"><?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?></a></p>
        </div>
      </div>
    </div>
    
    <a href="https://maps.google.com/?q=14/178+Samanvaya+Bhawan+Vidya+Nagar+Bilaspur" target="_blank" class="map-btn">
      <i class="fa-solid fa-map-location-dot" style="margin-right: 8px;"></i> Open in Google Maps
    </a>
  </div>
</div>

<!-- Service Enquiry Modal -->
<div id="serviceEnquiryModal" class="quick-popup">
  <div class="popup-content" style="max-width: 550px;">
    <button onclick="closeEnquiryModal()" class="popup-close-btn">
      <i class="fa-solid fa-times"></i>
    </button>
    <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 10px;">Service Enquiry</h3>
    <p style="text-align: center; color: #666; font-size: 0.9rem; margin-bottom: 25px;">Fill up the form below and we will get back to you shortly!</p>
    
    <form id="serviceEnquiryForm" onsubmit="submitServiceEnquiry(event)">
      <div class="mb-3">
        <label for="enquiryName" class="form-label" style="color: #0e3556; font-weight: 600;">Full Name <span style="color: red;">*</span></label>
        <input type="text" class="form-control" id="enquiryName" name="name" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
      </div>
      
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="enquiryEmail" class="form-label" style="color: #0e3556; font-weight: 600;">Email Address <span style="color: red;">*</span></label>
          <input type="email" class="form-control" id="enquiryEmail" name="email" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
        </div>
        <div class="col-md-6">
          <label for="enquiryPhone" class="form-label" style="color: #0e3556; font-weight: 600;">Phone Number <span style="color: red;">*</span></label>
          <input type="tel" class="form-control" id="enquiryPhone" name="phone" required pattern="[0-9]{10}" placeholder="10 digit mobile number" style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
        </div>
      </div>
      
      <div class="mb-3">
        <label for="enquiryService" class="form-label" style="color: #0e3556; font-weight: 600;">Service Interested In</label>
        <input type="text" class="form-control" id="enquiryService" name="service_name" value="<?php echo e($service->name); ?>" readonly style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px; background: #f8f9fa;">
      </div>
      
      <div class="mb-3">
        <label for="enquiryMessage" class="form-label" style="color: #0e3556; font-weight: 600;">Your Message</label>
        <textarea class="form-control" id="enquiryMessage" name="message" rows="4" placeholder="Tell us more about your requirements..." style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px; resize: vertical;"></textarea>
      </div>
      
      <button type="submit" class="btn btn-primary w-100" style="padding: 14px; font-weight: 600; font-size: 1rem; border-radius: 8px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border: none;">
        <i class="fa-solid fa-paper-plane me-2"></i>Submit Enquiry
      </button>
    </form>
  </div>
</div>

<!-- WhatsApp Chat Popup -->
<div id="whatsappPopup" class="quick-popup" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 100001; display: none; align-items: center; justify-content: center;">
  <div class="popup-content" style="max-width: 420px; text-align: center; transform: translateY(20px); opacity: 0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); background: #fff; border-radius: 24px; padding: 35px; position: relative; box-shadow: 0 25px 80px rgba(0,0,0,0.25);">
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
    Hero Section with Breadcrumb
============================== -->
<section class="service-hero-section">
   
    
<?php
    $breadcrumbPage = 'service-details';
    $breadcrumbData = ['service_name' => $service->name];
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</section>

<!--==============================
    Main Content Area
============================== -->
<div class="service-content-wrapper">
    <div class="container">
        <div class="row g-5">
            <!-- Sidebar (Left) -->
            <div class="col-xl-4 col-lg-5 order-lg-2">
                
                <!-- Services Widget -->
                <div class="sidebar-widget-modern wow animate__fadeInRight" data-wow-delay="0.35s">
                    <h3 class="widget-title-modern">Our Services</h3>
                    <ul class="services-list-modern">
                        <?php $__currentLoopData = $allServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="<?php echo e($svc->id == $service->id ? 'current-item' : ''); ?>">
                            <a href="<?php echo e(route('service-details', $svc->slug)); ?>">
                                <i class="fas fa-angle-right me-2"></i><?php echo e($svc->name); ?>

                            </a>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                
                <!-- Contact Widget -->
                <div class="contact-info-widget wow animate__fadeInRight" data-wow-delay="0.40s">
                    <h3 class="widget-title-modern" style="color: #fff; border-bottom-color: rgba(255,255,255,0.3);">Quick Contact</h3>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <strong>Phone</strong><br>
                            +91 98765 43210
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <strong>Email</strong><br>
                            info@spitech.in
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <strong>Location</strong><br>
                            Bilaspur, Chhattisgarh
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Main Content (Right) -->
            <div class="col-xl-8 col-lg-7 order-lg-1">
                
                <!-- Service Image -->
                <?php if($service->image): ?>
                <div class="service-image-card wow animate__fadeInUp" data-wow-delay="0.25s">
                    <img src="<?php echo e(asset('storage/' . $service->image)); ?>" alt="<?php echo e($service->name); ?>">
                </div>
                <?php endif; ?>
                
                <!-- Service Description -->
                <div class="service-detail-section wow animate__fadeInUp" data-wow-delay="0.30s">
                    <h2 class="section-heading">About <?php echo e($service->name); ?></h2>
                    <div class="service-details-content" style="font-size: 16px; line-height: 1.8; color: #555;">
                        <?php if($service->description): ?>
                            <?php echo $service->description; ?>

                        <?php else: ?>
                            <p>Professional <?php echo e($service->name); ?> services in Bilaspur, Chhattisgarh. We provide comprehensive solutions tailored to your business needs with cutting-edge technology and expert support.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Key Features -->
                <div class="service-detail-section wow animate__fadeInUp" data-wow-delay="0.35s">
                    <h2 class="section-heading">Key Features</h2>
                    <p class="text-muted mb-4" style="font-size: 15px;">Discover what makes our services stand out from the competition</p>
                    <div class="feature-cards-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h5>Expert Team</h5>
                            <p>12+ years experienced professionals</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <h5>Affordable Pricing</h5>
                            <p>Best rates with no hidden charges</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5>On-Time Delivery</h5>
                            <p>Complete project within deadline</p>
                        </div>
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h5>24/7 Support</h5>
                            <p>Round-the-clock assistance</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Full Width Sections -->
            <div class="col-12">
                <!-- Our Process -->
                <div class="service-detail-section wow animate__fadeInUp " data-wow-delay="0.40s" style="    margin-top: 51px;">
                    <h2 class="section-heading">How We Work</h2>
                    <p class="text-muted mb-4" style="font-size: 15px;">Our proven methodology ensures successful project delivery every time</p>
                    <div class="process-steps-container">
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">1</span>
                            </div>
                            <h5>Requirement Analysis</h5>
                            <p>Understanding your needs</p>
                        </div>
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">2</span>
                            </div>
                            <h5>Planning & Design</h5>
                            <p>Creating detailed roadmap</p>
                        </div>
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">3</span>
                            </div>
                            <h5>Development</h5>
                            <p>Building with latest tech</p>
                        </div>
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">4</span>
                            </div>
                            <h5>Testing</h5>
                            <p>Quality checks</p>
                        </div>
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">5</span>
                            </div>
                            <h5>Delivery</h5>
                            <p>Deploying solution</p>
                        </div>
                        <div class="process-step-item">
                            <div class="step-number-badge">
                                <span class="step-number">6</span>
                            </div>
                            <h5>Support</h5>
                            <p>Ongoing assistance</p>
                        </div>
                    </div>
                </div>
                
            
                
               
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Service Enquiry Modal Functions
function openEnquiryModal() {
    const modal = document.getElementById('serviceEnquiryModal');
    if (modal) {
        modal.style.display = 'flex';
        // Pre-fill service name from page
        const serviceName = '<?php echo e($service->name); ?>';
        document.getElementById('enquiryService').value = serviceName;
    }
}

function closeEnquiryModal() {
    const modal = document.getElementById('serviceEnquiryModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function submitServiceEnquiry(event) {
    event.preventDefault();
    
    const form = document.getElementById('serviceEnquiryForm');
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Submitting...';
    
    fetch('<?php echo e(route("service-enquiry.store")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            alert('✅ ' + data.message);
            // Close modal
            closeEnquiryModal();
            // Reset form
            form.reset();
        } else {
            alert('❌ Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ An error occurred. Please try again later.');
    })
    .finally(() => {
        // Restore button
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

// Floating Quick Bar Functions
function openPopup(popupId) {
    const popup = document.getElementById(popupId);
    if (popup) {
        popup.style.display = 'flex';
        setTimeout(() => {
            popup.querySelector('.popup-content').style.animationPlayState = 'running';
        }, 10);
    }
}

function closePopup(popupId) {
    const popup = document.getElementById(popupId);
    if (popup) {
        popup.style.display = 'none';
    }
}

// Close popup when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('quick-popup')) {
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
    // WhatsApp number and default message
    const phoneNumber = '919876543210'; // Replace with actual number
    const defaultMessage = 'Hello SpiTech! I would like to know more about your services.';
    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(defaultMessage)}`;
    
    // Open WhatsApp in new tab
    window.open(whatsappUrl, '_blank');
    
    // Close the popup
    closeWhatsAppPopup();
}

// Show/Hide Floating Quick Bar on Scroll
let quickBar = document.getElementById('floatingQuickBar');
let lastScrollY = window.scrollY;
const showAfterScroll = 300; // pixels

window.addEventListener('scroll', function() {
    if (!quickBar) return;
    
    if (window.scrollY > showAfterScroll) {
        quickBar.style.display = 'flex';
        setTimeout(() => {
            quickBar.classList.add('show');
        }, 10);
    } else {
        quickBar.classList.remove('show');
        setTimeout(() => {
            if (quickBar && window.scrollY <= showAfterScroll) {
                quickBar.style.display = 'none';
            }
        }, 400);
    }
    lastScrollY = window.scrollY;
});

// FAQ Toggle Function
function toggleFaq(button) {
    const answer = button.nextElementSibling;
    const isActive = button.classList.contains('active');
    
    // Close all FAQs
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.classList.remove('active');
        btn.nextElementSibling.style.maxHeight = null;
    });
    
    // Open clicked FAQ if it wasn't active
    if (!isActive) {
        button.classList.add('active');
        answer.style.maxHeight = answer.scrollHeight + 'px';
    }
}

// Quick Contact Bar - Shows after Service Content Section (instead of About)
(function() {
    let quickContactBar = document.getElementById('quickContactBar');
    // Use service content wrapper as trigger instead of about section
    let triggerSection = document.querySelector('.service-content-wrapper');
    
    function toggleQuickContactBar() {
        if (!quickContactBar || !triggerSection) return;
        
        let triggerRect = triggerSection.getBoundingClientRect();
        let triggerPoint = window.innerHeight * 0.3; // Show when content is 30% visible
        
        // Show quick contact bar when user scrolls to service content section
        if (triggerRect.top <= triggerPoint) {
            quickContactBar.style.transform = 'translateY(0)';
        } else {
            quickContactBar.style.transform = 'translateY(100%)';
        }
    }
    
    // Check on scroll and load
    window.addEventListener('scroll', toggleQuickContactBar);
    window.addEventListener('load', toggleQuickContactBar);
    // Initial check
    toggleQuickContactBar();
})();

// Initialize WOW.js animations
new WOW().init();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/service-details.blade.php ENDPATH**/ ?>