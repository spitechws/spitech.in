

<?php $__env->startSection('title', 'About Us - SpiTech Web Services | Leading IT Solutions Company in Bilaspur'); ?>
<?php $__env->startSection('description', 'Learn about SpiTech Web Services - A leading IT solutions company in Bilaspur, Chhattisgarh. Discover our journey, mission, vision, and core values.'); ?>
<?php $__env->startSection('keywords', 'About Spitech, IT Company Bilaspur, Software Company Chhattisgarh, Web Development Company, Digital Marketing Agency History'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .about-section {
        padding: 80px 0;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%);
        border-radius: 2px;
    }
    
    /* Leadership Section Styles */
    .leadership-card {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        transition: all 0.4s ease;
        border: 2px solid transparent;
    }
    
    .leadership-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-color: var(--theme-color2);
    }
    
    .leadership-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 320px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .leadership-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .leadership-card:hover .leadership-img {
        transform: scale(1.05);
    }
    
    .leadership-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(14,53,86,0.9) 0%, rgba(14,53,86,0) 100%);
        padding: 60px 30px 30px;
    }
    
    .leadership-content {
        padding: 30px;
        text-align: center;
    }
    
    .leadership-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 8px;
    }
    
    .leadership-role {
        font-size: 1rem;
        color: var(--theme-color2);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }
    
    .leadership-message {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #555;
        font-style: italic;
        margin-bottom: 20px;
    }
    
    .leadership-quote {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .leadership-quote i {
        color: #fff;
        font-size: 1.2rem;
    }
    
    /* Team Grid Styles */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }
    
    .team-member {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .team-member:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .team-photo {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .team-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .team-member:hover .team-photo img {
        transform: scale(1.08);
    }
    
    .team-social {
        position: absolute;
        bottom: -50px;
        left: 0;
        right: 0;
        background: rgba(255,255,255,0.95);
        padding: 12px;
        display: flex;
        justify-content: center;
        gap: 12px;
        transition: bottom 0.3s ease;
    }
    
    .team-member:hover .team-social {
        bottom: 0;
    }
    
    .team-social a {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .team-social a:hover {
        transform: scale(1.15);
    }
    
    .team-info {
        padding: 25px;
    }
    
    .team-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 6px;
    }
    
    .team-role {
        font-size: 0.95rem;
        color: var(--theme-color2);
        font-weight: 600;
        margin-bottom: 12px;
    }
    
    .team-bio {
        font-size: 0.9rem;
        line-height: 1.6;
        color: #666;
    }
    
    /* Department Section */
    .department-section {
        margin: 60px 0;
    }
    
    .department-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .department-title {
        font-size: 2rem;
        font-weight: 700;
        color: #0e3556;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }
    
    .department-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background: var(--theme-color2);
        border-radius: 2px;
    }
    
    /* Join Team Section */
    .join-team-section {
        background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        border-radius: 30px;
        padding: 60px;
        text-align: center;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
    }
    
    .join-team-section::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .join-team-section::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    
    .join-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }
    
    .join-text {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.9);
        max-width: 700px;
        margin: 0 auto 35px;
        line-height: 1.8;
        position: relative;
        z-index: 1;
    }
    
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 25px;
        max-width: 900px;
        margin: 0 auto 40px;
        position: relative;
        z-index: 1;
    }
    
    .benefit-item {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 25px;
        border-radius: 16px;
        border: 2px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
    }
    
    .benefit-item:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-3px);
    }
    
    .benefit-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--theme-color2) 0%, #fff 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
    }
    
    .benefit-icon i {
        color: #0e3556;
        font-size: 1.4rem;
    }
    
    .benefit-text {
        color: #fff;
        font-size: 0.95rem;
        font-weight: 600;
    }
    
    @media (max-width: 768px) {
        .section-title {
            font-size: 2rem;
        }
        
        .leadership-img-wrapper {
            height: 280px;
        }
        
        .join-team-section {
            padding: 40px 25px;
        }
        
        .join-title {
            font-size: 2rem;
        }
        
        .team-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* Timeline Cards - Simple hover effect */
    .timeline-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .timeline-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(0,0,0,0.2) !important;
    }
    
    /* Timeline wrapper - ensure proper scrolling */
    .timeline-wrapper {
        min-height: auto;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'about-us';
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
    Company Overview Section
============================== -->
<section class="about-layout1 space">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="about-img-wrapper">
                    <div class="about-img1 wow animate__fadeInUp" data-wow-delay="0.2s">
                        <img style="border-radius: 10px;" src="assets/img/about/about_page.jpg" alt="Spitech Office" class="img-fluid rounded-4">
                    </div>

                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <div class="title-area animation-style1 title-anime">
                        <span class="sec-subtitle justify-content-lg-start text-theme title-anime__title"><img src="assets/img/shapes/left-title-shape-1.svg" alt="shape">Who We Are<img src="assets/img/shapes/right-title-shape-1.svg" alt="shape"></span>
                        <h2 class="sec-title text-title title-anime__title" style="line-height: 37px; font-size: 24px;">Leading IT & Digital Marketing <span class="title-higlight text-secondary inline">Company in Bilaspur</span></h2>
                    </div>
                    <p class="about-text">SpiTech Web Services is a premier IT solutions provider based in Bilaspur, Chhattisgarh. With over a decade of experience, we have been delivering cutting-edge software solutions to clients across various industries.</p>
                    <p class="about-text mb-4">Our team of skilled professionals specializes in web development, mobile app development, digital marketing, SEO services, and enterprise software solutions. We are committed to driving business growth through innovative technology solutions.</p>
                    
                    <div class="about-btns">
                        <a href="<?php echo e(route('contact')); ?>" class="vs-btn style-border ms-3">Get In Touch</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--==============================
    Our Story Section - Simple Clean Design
============================== -->
<section class="about-section" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="color: var(--theme-color2); font-size: 1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 15px;">Our Journey</span>
            <h2 class="section-title" style="color: #fff; font-size: 2.8rem;">Our Story</h2>
            <p style="font-size: 1.1rem; color: rgba(255,255,255,0.9); max-width: 800px; margin: 20px auto 0;">A journey of passion, innovation, and excellence since 2012</p>
        </div>
        
        <!-- Simple Timeline -->
        <div style="max-width: 900px; margin: 60px auto 0;">
            
            <!-- 2012 -->
            <div style="display: flex; gap: 30px; margin-bottom: 50px; align-items: flex-start;">
                <div style="flex-shrink: 0; width: 80px; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-flag-fill" style="color: #0e3556; font-size: 2rem;"></i>
                    </div>
                    <div style="width: 4px; height: 60px; background: rgba(255,255,255,0.3); margin: 10px auto 0;"></div>
                </div>
                <div style="background: #fff; padding: 30px; border-radius: 16px; flex: 1;">
                    <h3 style="color: var(--theme-color2); font-size: 1.8rem; font-weight: 800; margin-bottom: 5px;">2012</h3>
                    <p style="color: #666; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px;">The Foundation</p>
                    <p style="color: #555; line-height: 1.7; margin: 0;">SpiTech Web Services was founded in Bilaspur with a vision to revolutionize the IT landscape. Starting as a small team of passionate developers.</p>
                </div>
            </div>
            
            <!-- 2013-2015 -->
            <div style="display: flex; gap: 30px; margin-bottom: 50px; align-items: flex-start;">
                <div style="flex-shrink: 0; width: 80px; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-graph-up-arrow" style="color: #0e3556; font-size: 2rem;"></i>
                    </div>
                    <div style="width: 4px; height: 60px; background: rgba(255,255,255,0.3); margin: 10px auto 0;"></div>
                </div>
                <div style="background: #fff; padding: 30px; border-radius: 16px; flex: 1;">
                    <h3 style="color: var(--theme-color2); font-size: 1.8rem; font-weight: 800; margin-bottom: 5px;">2013-2015</h3>
                    <p style="color: #666; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px;">Early Growth</p>
                    <p style="color: #555; line-height: 1.7; margin: 0;">Established strong presence in Chhattisgarh market. Completed 50+ successful projects and expanded our team to 10 skilled professionals.</p>
                </div>
            </div>
            
            <!-- 2016-2018 -->
            <div style="display: flex; gap: 30px; margin-bottom: 50px; align-items: flex-start;">
                <div style="flex-shrink: 0; width: 80px; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-building-up" style="color: #0e3556; font-size: 2rem;"></i>
                    </div>
                    <div style="width: 4px; height: 60px; background: rgba(255,255,255,0.3); margin: 10px auto 0;"></div>
                </div>
                <div style="background: #fff; padding: 30px; border-radius: 16px; flex: 1;">
                    <h3 style="color: var(--theme-color2); font-size: 1.8rem; font-weight: 800; margin-bottom: 5px;">2016-2018</h3>
                    <p style="color: #666; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px;">Rapid Expansion</p>
                    <p style="color: #555; line-height: 1.7; margin: 0;">Expanded services to mobile app development, digital marketing. Served 200+ clients across India with 25+ team members.</p>
                </div>
            </div>
            
            <!-- 2019-2021 -->
            <div style="display: flex; gap: 30px; margin-bottom: 50px; align-items: flex-start;">
                <div style="flex-shrink: 0; width: 80px; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-trophy-fill" style="color: #0e3556; font-size: 2rem;"></i>
                    </div>
                    <div style="width: 4px; height: 60px; background: rgba(255,255,255,0.3); margin: 10px auto 0;"></div>
                </div>
                <div style="background: #fff; padding: 30px; border-radius: 16px; flex: 1;">
                    <h3 style="color: var(--theme-color2); font-size: 1.8rem; font-weight: 800; margin-bottom: 5px;">2019-2021</h3>
                    <p style="color: #666; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px;">Major Milestones</p>
                    <p style="color: #555; line-height: 1.7; margin: 0;">Crossed 400+ successful projects and achieved pan-India presence. Won multiple industry awards for excellence.</p>
                </div>
            </div>
            
            <!-- 2022-Present -->
            <div style="display: flex; gap: 30px; margin-bottom: 50px; align-items: flex-start;">
                <div style="flex-shrink: 0; width: 80px; text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                        <i class="bi bi-lightbulb-fill" style="color: #0e3556; font-size: 2rem;"></i>
                    </div>
                </div>
                <div style="background: #fff; padding: 30px; border-radius: 16px; flex: 1;">
                    <h3 style="color: var(--theme-color2); font-size: 1.8rem; font-weight: 800; margin-bottom: 5px;">2022-Present</h3>
                    <p style="color: #666; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; margin-bottom: 15px;">Innovation & Leadership</p>
                    <p style="color: #555; line-height: 1.7; margin: 0;">Today serving 600+ clients with 60+ experts. Pioneering AI-powered solutions and cutting-edge cloud infrastructure.</p>
                </div>
            </div>
            
        </div>
        
       
    </div>
</section>

<!--==============================
    Mission & Vision Section
============================== -->
<section class="about-section" style="background: #fff; padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Mission & Vision</h2>
            <p style="font-size: 1.1rem; color: #666; max-width: 800px; margin: 20px auto 0;">Guiding principles that drive us forward</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 900px; margin: 40px auto 0;">
            <!-- Mission -->
            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); padding: 40px; border-radius: 20px; border-left: 5px solid var(--theme-color2); text-align: center;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="bi bi-bullseye" style="color: #fff; font-size: 2rem;"></i>
                </div>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: #0e3556; margin-bottom: 20px;">Our Mission</h3>
                <p style="font-size: 1rem; line-height: 1.8; color: #555;">
                    To empower businesses with innovative, reliable, and scalable technology solutions that drive growth, efficiency, and competitive advantage.
                </p>
            </div>
            
            <!-- Vision -->
            <div style="background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%); padding: 40px; border-radius: 20px; border-left: 5px solid var(--theme-color2); text-align: center;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="bi bi-eye" style="color: #fff; font-size: 2rem;"></i>
                </div>
                <h3 style="font-size: 1.8rem; font-weight: 700; color: #0e3556; margin-bottom: 20px;">Our Vision</h3>
                <p style="font-size: 1rem; line-height: 1.8; color: #555;">
                    To be recognized as the leading IT solutions provider in Central India, known for excellence in innovation, quality, and customer satisfaction.
                </p>
            </div>
        </div>
    </div>
</section>

<!--==============================
    Why Choose Us Section
============================== -->
<section class="about-section" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose Us</h2>
            <p style="font-size: 1.1rem; color: #666; max-width: 800px; margin: 20px auto 0;">What sets us apart from the competition</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; max-width: 1000px; margin: 40px auto 0;">
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">1</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">12+ Years Experience</h4>
                    <p style="font-size: 0.95rem; color: #666;">Decade of proven track record in delivering successful projects</p>
                </div>
            </div>
            
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">2</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">Expert Team</h4>
                    <p style="font-size: 0.95rem; color: #666;">Skilled professionals with deep industry knowledge</p>
                </div>
            </div>
            
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">3</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">Custom Solutions</h4>
                    <p style="font-size: 0.95rem; color: #666;">Tailored solutions designed for your specific needs</p>
                </div>
            </div>
            
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">4</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">On-Time Delivery</h4>
                    <p style="font-size: 0.95rem; color: #666;">Commitment to deadlines and timely project completion</p>
                </div>
            </div>
            
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">5</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">24/7 Support</h4>
                    <p style="font-size: 0.95rem; color: #666;">Round-the-clock technical support and maintenance</p>
                </div>
            </div>
            
            <div style="background: #fff; padding: 30px; border-radius: 16px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, var(--theme-color2) 0%, #0e3556 100%); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.3rem; flex-shrink: 0;">6</div>
                <div>
                    <h4 style="font-size: 1.2rem; font-weight: 700; color: #0e3556; margin-bottom: 8px;">Competitive Pricing</h4>
                    <p style="font-size: 0.95rem; color: #666;">Quality services at affordable and transparent prices</p>
                </div>
            </div>
        </div>
    </div>
</section>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/about-us.blade.php ENDPATH**/ ?>