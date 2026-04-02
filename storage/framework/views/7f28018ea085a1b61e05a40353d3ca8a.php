

<?php $__env->startSection('title', 'Contact Us - SpiTech Web Services'); ?>
<?php $__env->startSection('description', 'Get in touch with SpiTech Web Services for web development, app development, digital marketing and IT solutions.'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $breadcrumbPage = 'contact';
?>
<?php echo $__env->make('frontend.partials.breadcrumb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!--==============================
  Contact Form Area
============================== -->
<section class="contact-layout2 space">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="contact-img">
                    <img src="assets/img/spitech/contact.png" alt="contact img">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="title-area animation-style1 title-anime">
                    <span class="sec-subtitle justify-content-lg-start text-theme title-anime__title"><img src="assets/img/shapes/left-title-shape-1.svg" alt="shape">Contact Us<img src="assets/img/shapes/right-title-shape-1.svg" alt="shape"></span>
                    <h2 class="sec-title text-title title-anime__title">SpiTech <span class="title-higlight text-secondary inline">Contact Information</span></h2>
                </div>
                
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form class="form-style1 ajax-contact wow animate__fadeInUp" data-wow-delay="0.45s" action="<?php echo e(route('contact.submit')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row gx-20">
                        <div class="col-md-6 form-group">
                            <input class="form-control" type="text" name="name" id="name" placeholder="Your Name" required>
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="col-md-6 form-group">
                            <input class="form-control" type="email" name="email" id="email" placeholder="Email Address" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="col-md-6 form-group">
                            <input class="form-control" type="tel" name="phone" id="phone" placeholder="Phone Number">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="col-md-6 form-group">
                            <select name="service" class="form-select" aria-label="Select Service">
                                <option value="" selected disabled>Select Service</option>
                                <option value="Web Development">Web Development</option>
                                <option value="Mobile App Development">Mobile App Development</option>
                                <option value="Digital Marketing">Digital Marketing</option>
                                <option value="SEO Services">SEO Services</option>
                                <option value="E-commerce Development">E-commerce Development</option>
                                <option value="WordPress Development">WordPress Development</option>
                                <option value="Laravel Development">Laravel Development</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <textarea name="message" class="form-control" id="message" placeholder="Your Message Here..." rows="5" required></textarea>
                        </div>
                        <div class="col-md-12 form-group">
                            <button class="vs-btn justify-content-center" type="submit">Send Message</button>
                        </div>
                    </div>
                    <span class="shape-mockup z-index1 wow animate__fadeInRight d-xxl-block d-none" data-wow-delay="0.80s" style="right: 0px; bottom: 0px;"><img src="assets/img/shapes/contact-shape-2-1-1.png" alt="section shape"></span>
                </form>
                <p class="form-messages mb-0 mt-3"></p>
            </div>
        </div>
    </div>
</section>

<!--==============================
  Contact Details & Map Area
============================== -->
<div class="map-layout1 space-bottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="contact-media">
                    <h2 class="contact-title title-shep">Let's Get In Touch!</h2>
                    
                    <div class="media-style1">
                        <div class="media-icon"><img src="assets/img/icons/alarm-clock-1.svg" alt="icon"></div>
                        <div class="media-body">
                            <h3 class="media-title">Office Time</h3>
                            <p class="media-info">Mon-Fri: 09:00 AM - 05:00 PM</p>
                        </div>
                    </div>
                    
                    <div class="media-style1">
                        <div class="media-icon"><img src="assets/img/icons/call-icon-1.svg" alt="icon"></div>
                        <div class="media-body">
                            <h3 class="media-title">Call Us Any Time</h3>
                            <p class="media-info"><a href="tel:+91<?php echo e(str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '7752413572'))); ?>"><?php echo e(\App\Helpers\SiteSettings::get('contact_phone', '07752-413572')); ?></a></p>
                        </div>
                    </div>
                    
                    <div class="media-style1">
                        <div class="media-icon"><img src="assets/img/icons/email-icon-1.svg" alt="icon"></div>
                        <div class="media-body">
                            <h3 class="media-title">Email Address</h3>
                            <p class="media-info"><a href="mailto:<?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?>"><?php echo e(\App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in')); ?></a></p>
                        </div>
                    </div>
                    
                    <div class="media-style1 mb-0">
                        <div class="media-icon"><img src="assets/img/icons/location-icon-1.svg" alt="icon"></div>
                        <div class="media-body">
                            <h3 class="media-title">Office Address</h3>
                            <p class="media-info"><?php echo e(\App\Helpers\SiteSettings::get('contact_address', '14/178, Samanvaya Bhawan, Vidya Nagar, Bilaspur-495001, Chhattisgarh, India')); ?></p>
                        </div>
                    </div>
                    
                    <div class="contact-shep">
                        <img src="assets/img/shapes/contact-shape-2-2-1.png" alt="shep">
                    </div>
                    <span class="shape-mockup z-index1 wow animate__fadeInRight d-xxl-block d-none" data-wow-delay="0.80s" style="right: 0px; top: 0px;"><img src="assets/img/shapes/map-shape-1.png" alt="section shape" style="opacity: 0.5;"></span>
                </div>
            </div>
        </div>
    </div>
    <div class="ratio ratio-21x9 wow animate__fadeInUp" data-wow-delay="0.35s">
        <iframe 
            src="<?php echo e(\App\Helpers\SiteSettings::get('google_maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.6789!2d82.1593!3d22.0904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDA1JzI1LjQiTiA4MsKwMDknMzMuNSJF!5e0!3m2!1sen!2sin!4v1234567890')); ?>" 
            width="800" height="720" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<?php $__env->stopSection(); ?>



<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.ajax-contact');
    const messageContainer = document.querySelector('.form-messages');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Show success message
                if (data.success) {
                    messageContainer.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                    contactForm.reset();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // On error, redirect to contact page which will show session flash message
                window.location.href = contactForm.action;
            })
            .finally(() => {
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                
                // Auto-hide success message after 5 seconds
                setTimeout(() => {
                    const alert = messageContainer.querySelector('.alert');
                    if (alert) {
                        alert.classList.remove('show');
                        alert.classList.add('hide');
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 5000);
            });
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/spitechw/public_html/spitech.digitechno.in/resources/views/frontend/pages/contact.blade.php ENDPATH**/ ?>