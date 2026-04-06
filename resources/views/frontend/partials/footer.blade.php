<!--==============================
	  Footer Area
	============================== -->
<footer class="footer-layout1 z-index-common" style="background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); position: relative;">
    <!-- Decorative top border -->
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--theme-color2) 0%, #ffdb4d 50%, var(--theme-color2) 100%);"></div>
    
    <div class="space-extra-bottom" style="padding-top: 80px;">
        <div class="container">
            <div class="row g-5 justify-content-between">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="widget footer-widget">
                        
                        <h3 class="widget_title" style="color: var(--theme-color2); font-size: 1.2rem; font-weight: 700; margin-bottom: 25px; text-transform: uppercase;">About Us</h3>
                        <div class="mb-4" style="color: rgba(255,255,255,0.7); font-size: 0.95rem; line-height: 1.7;">
                            {{ \App\Helpers\SiteSettings::get('footer_about', 'SpiTech is a leading IT solutions provider specializing in web development, mobile applications, digital marketing, and cloud services. We help businesses transform digitally and achieve their goals with innovative technology solutions.') }}
                        </div>
                        <p class="footer-text" style="color: rgba(255,255,255,0.8); line-height: 1.8; margin-bottom: 25px;">
                            Leading Software Product & IT Solution Provider Company in Bilaspur, Chhattisgarh. We deliver innovative Web Development, App Development, Digital Marketing & Enterprise Solutions.
                        </p>
                        <div class="social-links" style="display: flex; gap: 15px;">
                            @if(\App\Helpers\SiteSettings::get('facebook_url'))
                            <a href="{{ \App\Helpers\SiteSettings::get('facebook_url') }}" target="_blank" rel="noopener noreferrer" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s ease;"><i class="fa-brands fa-facebook-f"></i></a>
                            @endif
                            @if(\App\Helpers\SiteSettings::get('twitter_url'))
                            <a href="{{ \App\Helpers\SiteSettings::get('twitter_url') }}" target="_blank" rel="noopener noreferrer" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s ease;"><i class="fa-brands fa-twitter"></i></a>
                            @endif
                            @if(\App\Helpers\SiteSettings::get('linkedin_url'))
                            <a href="{{ \App\Helpers\SiteSettings::get('linkedin_url') }}" target="_blank" rel="noopener noreferrer" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s ease;"><i class="fa-brands fa-linkedin-in"></i></a>
                            @endif
                            @if(\App\Helpers\SiteSettings::get('instagram_url'))
                            <a href="{{ \App\Helpers\SiteSettings::get('instagram_url') }}" target="_blank" rel="noopener noreferrer" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s ease;"><i class="fa-brands fa-instagram"></i></a>
                            @endif
                            @if(\App\Helpers\SiteSettings::get('youtube_url'))
                            <a href="{{ \App\Helpers\SiteSettings::get('youtube_url') }}" target="_blank" rel="noopener noreferrer" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; transition: all 0.3s ease;"><i class="fa-brands fa-youtube"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <div class="widget footer-widget">
                        <h3 class="widget_title" style="color: var(--theme-color2); font-size: 1.2rem; font-weight: 700; margin-bottom: 25px; text-transform: uppercase;">Quick Links</h3>
                        <ul class="menu" style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 12px;"><a href="{{ route('about-us') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> About Us</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ url('/services') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Services</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('portfolio') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Portfolio</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('careers') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Careers</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Contact</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <div class="widget footer-widget">
                        <h3 class="widget_title" style="color: var(--theme-color2); font-size: 1.2rem; font-weight: 700; margin-bottom: 25px; text-transform: uppercase;">Our Services</h3>
                        <ul class="menu" style="list-style: none; padding: 0; margin: 0;">
                            <li style="margin-bottom: 12px;"><a href="{{ route('web-development') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Web Development</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('mobile-app-development') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> App Development</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('digital-marketing') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Digital Marketing</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('seo-services') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> SEO Services</a></li>
                            <li style="margin-bottom: 12px;"><a href="{{ route('ecommerce-development') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-chevron-right" style="font-size: 0.7rem; color: var(--theme-color2);"></i> Ecommerce</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <div class="widget footer-widget">
                        <h3 class="widget_title" style="color: var(--theme-color2); font-size: 1.2rem; font-weight: 700; margin-bottom: 25px; text-transform: uppercase;">Contact Us</h3>
                        <div class="contact-info" style="color: rgba(255,255,255,0.8);">
                            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                                <div style="width: 40px; height: 40px; background: rgba(255,193,7,0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-location-dot" style="color: var(--theme-color2);"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #fff; margin-bottom: 5px;">Address</div>
                                    <div style="font-size: 0.9rem; line-height: 1.6;">{{ \App\Helpers\SiteSettings::get('contact_address', '14/178, Samanvaya Bhawan, Vidya Nagar, Bilaspur-495001, CG') }}</div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                                <div style="width: 40px; height: 40px; background: rgba(255,193,7,0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-phone" style="color: var(--theme-color2);"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #fff; margin-bottom: 5px;">Phone</div>
                                    <div style="font-size: 0.9rem;"><a href="tel:{{ str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '07752413572')) }}" style="color: rgba(255,255,255,0.8); text-decoration: none;">{{ \App\Helpers\SiteSettings::get('contact_phone', '07752-413572') }}</a></div>
                                </div>
                            </div>
                            <div style="display: flex; gap: 15px;">
                                <div style="width: 40px; height: 40px; background: rgba(255,193,7,0.2); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-envelope" style="color: var(--theme-color2);"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #fff; margin-bottom: 5px;">Email</div>
                                    <div style="font-size: 0.9rem;"><a href="mailto:{{ \App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in') }}" style="color: rgba(255,255,255,0.8); text-decoration: none;">{{ \App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Contact Bar - Fixed Bottom (Shows after About Section) -->
    <div class="quick-contact-bar" id="quickContactBar" style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999; background: linear-gradient(90deg, #0e3556 0%, #1a4a6e 50%, #0e3556 100%); padding: 8px 0; border-top: 2px solid var(--theme-color2); box-shadow: 0 -3px 15px rgba(0,0,0,0.2); transform: translateY(100%); transition: transform 0.3s ease;">
        <div class="container">
            <div class="row g-2 align-items-center justify-content-center">
                <!-- Call -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="tel:{{ str_replace('-', '', \App\Helpers\SiteSettings::get('contact_phone', '07752413572')) }}" class="quick-contact-item" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; padding: 8px 12px; background: rgba(255,255,255,0.1); border-radius: 6px; transition: all 0.3s ease;">
                        <div class="icon-wrap" style="width: 32px; height: 32px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-phone" style="color: #0e3556; font-size: 0.85rem;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7);">Call Us</div>
                            <div style="font-size: 0.8rem; font-weight: 600;">{{ \App\Helpers\SiteSettings::get('contact_phone', '07752-413572') }}</div>
                        </div>
                    </a>
                </div>
                
                <!-- WhatsApp -->
                <div class="col-6 col-md-4 col-lg-2">
                    <button onclick="openWhatsAppPopup()" class="quick-contact-item" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; padding: 8px 12px; background: rgba(255,255,255,0.1); border-radius: 6px; transition: all 0.3s ease; border: none; cursor: pointer; width: 100%;">
                        <div class="icon-wrap" style="width: 32px; height: 32px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-brands fa-whatsapp" style="color: #fff; font-size: 1rem;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7);">WhatsApp</div>
                            <div style="font-size: 0.8rem; font-weight: 600;">Chat Now</div>
                        </div>
                    </button>
                </div>
                
                <!-- Email -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="mailto:{{ \App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in') }}" class="quick-contact-item" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; padding: 8px 12px; background: rgba(255,255,255,0.1); border-radius: 6px; transition: all 0.3s ease;">
                        <div class="icon-wrap" style="width: 32px; height: 32px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-envelope" style="color: #0e3556; font-size: 0.85rem;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7);">Email Us</div>
                            <div style="font-size: 0.8rem; font-weight: 600;">{{ \App\Helpers\SiteSettings::get('contact_email', 'info@spitech.in') }}</div>
                        </div>
                    </a>
                </div>
                
                <!-- Book Appointment -->
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('contact') }}" class="quick-contact-item" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; padding: 8px 12px; background: rgba(255,255,255,0.1); border-radius: 6px; transition: all 0.3s ease;">
                        <div class="icon-wrap" style="width: 32px; height: 32px; background: var(--theme-color2); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-calendar-check" style="color: #0e3556; font-size: 0.85rem;"></i>
                        </div>
                        <div>
                            <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7);">Schedule</div>
                            <div style="font-size: 0.8rem; font-weight: 600;">Book Appt.</div>
                        </div>
                    </a>
                </div>
                
                <!-- Service Enquiry -->
                <div class="col-12 col-md-8 col-lg-4">
                    <button onclick="openServiceEnquiryModal()" class="quick-contact-item service-enquiry" style="display: flex; align-items: center; gap: 8px; color: #fff; text-decoration: none; padding: 8px 15px; background: linear-gradient(90deg, var(--theme-color2) 0%, #ffdb4d 100%); border-radius: 6px; transition: all 0.3s ease; border: none; cursor: pointer; width: 100%; justify-content: center;">
                        <div class="icon-wrap" style="width: 32px; height: 32px; background: #0e3556; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fa-solid fa-headset" style="color: var(--theme-color2); font-size: 0.85rem;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 0.7rem; color: #0e3556; font-weight: 600;">Need Help?</div>
                            <div style="font-size: 0.9rem; font-weight: 700; color: #0e3556;">Services Enquiry</div>
                        </div>
                        <i class="fa-solid fa-arrow-right" style="color: #0e3556; font-size: 1rem;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .quick-contact-item:hover {
            background: rgba(255,255,255,0.2) !important;
            transform: translateY(-3px);
        }
        .quick-contact-item.service-enquiry:hover {
            background: linear-gradient(90deg, #ffdb4d 0%, var(--theme-color2) 100%) !important;
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255,193,7,0.4);
        }
        .quick-contact-item button:hover {
            background: rgba(255,255,255,0.2) !important;
        }
        /* Add padding to body to prevent content from being hidden behind fixed bar */
        body {
            padding-bottom: 60px !important;
        }
        @media (max-width: 768px) {
            body {
                padding-bottom: 100px !important;
            }
        }
        
        /* WhatsApp Icon Pulse Animation */
        @keyframes whatsappPulse {
            0%, 100% { 
                transform: scale(1); 
                box-shadow: 0 8px 20px rgba(37,211,102,0.3);
            }
            50% { 
                transform: scale(1.05); 
                box-shadow: 0 12px 30px rgba(37,211,102,0.5);
            }
        }
        
        /* Chat Button Hover Effect */
        #whatsappPopup button[onclick="startWhatsAppChat()"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37,211,102,0.4) !important;
        }
        
        /* Close Button Hover */
        .popup-close-btn:hover {
            background: #e8eaed !important;
            transform: rotate(90deg);
        }
    </style>
    
    <script>
        // Quick Contact Bar - Shows after scrolling 300px on all pages
        (function() {
            let quickContactBar = document.getElementById('quickContactBar');
            
            function toggleQuickContactBar() {
                if (!quickContactBar) return;
                
                // Show quick contact bar after scrolling 300px
                if (window.scrollY >= 300) {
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
        
        // Service Enquiry Modal Functions
        function openServiceEnquiryModal() {
            const modal = document.getElementById('serviceEnquiryModal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }
        }
        
        function closeServiceEnquiryModal() {
            const modal = document.getElementById('serviceEnquiryModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }
        
        function submitFooterServiceEnquiry(event) {
            event.preventDefault();
            
            const form = document.getElementById('footerServiceEnquiryForm');
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Submitting...';
            
            fetch('{{ route("service-enquiry.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert('✅ ' + data.message);
                    // Close modal
                    closeServiceEnquiryModal();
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
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const serviceModal = document.getElementById('serviceEnquiryModal');
            if (event.target === serviceModal) {
                closeServiceEnquiryModal();
            }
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
            const phoneNumber = '{{ str_replace('-', '', \App\Helpers\SiteSettings::get('whatsapp_number', '919876543210')) }}';
            const defaultMessage = 'Hello SpiTech! I would like to know more about your services.';
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(defaultMessage)}`;
            
            // Open WhatsApp in new tab
            window.open(whatsappUrl, '_blank');
            
            // Close the popup
            closeWhatsAppPopup();
        }
    </script>
    
    <style>
        .footer-layout1 a:hover {
            color: var(--theme-color2) !important;
        }
        .social-links a:hover {
            background: var(--secondary-color) !important;
            color: #0e3556 !important;
            transform: translateY(-3px);
        }
    </style>
    
    <!-- Service Enquiry Modal -->
    <div id="serviceEnquiryModal" class="quick-popup" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 100000; justify-content: center; align-items: center;">
      <div class="popup-content" style="background: #fff; border-radius: 20px; padding: 35px; max-width: 550px; width: 90%; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: popupSlide 0.3s ease-out;">
        <button onclick="closeServiceEnquiryModal()" class="popup-close-btn" style="position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #f8f9fa; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
          <i class="fa-solid fa-times" style="color: #0e3556;"></i>
        </button>
        <h3 style="text-align: center; color: #0e3556; font-size: 1.5rem; font-weight: 700; margin-bottom: 10px;">Service Enquiry</h3>
        <p style="text-align: center; color: #666; font-size: 0.9rem; margin-bottom: 25px;">Fill up the form below and we will get back to you shortly!</p>
        
        <form id="footerServiceEnquiryForm" onsubmit="submitFooterServiceEnquiry(event)">
          <div class="mb-3">
            <label for="footerEnquiryName" class="form-label" style="color: #0e3556; font-weight: 600;">Full Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="footerEnquiryName" name="name" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
          </div>
          
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="footerEnquiryEmail" class="form-label" style="color: #0e3556; font-weight: 600;">Email Address <span style="color: red;">*</span></label>
              <input type="email" class="form-control" id="footerEnquiryEmail" name="email" required style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
            </div>
            <div class="col-md-6">
              <label for="footerEnquiryPhone" class="form-label" style="color: #0e3556; font-weight: 600;">Phone Number <span style="color: red;">*</span></label>
              <input type="tel" class="form-control" id="footerEnquiryPhone" name="phone" required pattern="[0-9]{10}" placeholder="10 digit mobile number" style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
            </div>
          </div>
          
          <div class="mb-3">
            <label for="footerEnquiryService" class="form-label" style="color: #0e3556; font-weight: 600;">Service Interested In</label>
            <input type="text" class="form-control" id="footerEnquiryService" name="service_name" placeholder="e.g., Web Development, Digital Marketing" style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px;">
          </div>
          
          <div class="mb-3">
            <label for="footerEnquiryMessage" class="form-label" style="color: #0e3556; font-weight: 600;">Your Message</label>
            <textarea class="form-control" id="footerEnquiryMessage" name="message" rows="4" placeholder="Tell us more about your requirements..." style="border: 2px solid #e9ecef; padding: 12px; border-radius: 8px; resize: vertical;"></textarea>
          </div>
          
          <button type="submit" class="btn btn-primary w-100" style="padding: 14px; font-weight: 600; font-size: 1rem; border-radius: 8px; background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%); border: none;">
            <i class="fa-solid fa-paper-plane me-2"></i>Submit Enquiry
          </button>
        </form>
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
      </div>
    </div>
    
    <div class="copyright-wrap">
        <div class="container">
            <p class="copyright-text">Copyright <i class="fal fa-copyright"></i>
                <script>
                    document.write(new Date().getFullYear())
                </script> <a href="{{ route('home') }}">{{ \App\Helpers\SiteSettings::get('website_name', 'Spitech Web Services Pvt. Ltd.') }}</a>
                All Rights Reserved. </a>
            </p>
        </div>
    </div>
</footer>
<!--********************************
			Code End  Here 
	******************************** -->
