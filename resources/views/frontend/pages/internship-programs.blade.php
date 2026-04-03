@extends('frontend.layouts.app')

@section('title', 'Internship Programs | SpiTech')
@section('description', 'Join our internship program at SpiTech. Gain hands-on experience in Web Development, Digital Marketing, and more. Build your career with real-world projects.')
@section('keywords', 'Internship, IT Internship, Web Development Internship, Digital Marketing Internship, Bilaspur Internship, Career Growth')

@section('content')

@php
    $breadcrumbPage = 'internship-programs';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Why Choose Section
============================== -->
<section class="space" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-xl-8">
                <div class="title-area">
                    <span class="sec-subtitle justify-content-center text-theme">Why Choose Us</span>
                    <h2 class="sec-title">What Makes Our Internship Special</h2>
                </div>
            </div>
        </div>
    
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color) 0%, var(--secondary-color) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-laptop-code" style="color: #fff; font-size: 1.8rem;"></i>
                    </div>
                    <h4 class="mb-3">Live Projects</h4>
                    <p class="text-muted">Work on real client projects and build your portfolio with actual solutions.</p>
                </div>
            </div>
        
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color) 0%, var(--secondary-color) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-chalkboard-teacher" style="color: #fff; font-size: 1.8rem;"></i>
                    </div>
                    <h4 class="mb-3">Expert Mentorship</h4>
                    <p class="text-muted">Learn from experienced professionals who guide you throughout your journey.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color) 0%, var(--secondary-color) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-clock" style="color: #fff; font-size: 1.8rem;"></i>
                    </div>
                    <h4 class="mb-3">Flexible Hours</h4>
                    <p class="text-muted">Choose timings that fit your schedule - part-time, full-time, or weekend batches.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box text-center p-4 bg-white rounded shadow-sm h-100">
                    <div class="feature-icon mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, var(--theme-color) 0%, var(--secondary-color) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-certificate" style="color: #fff; font-size: 1.8rem;"></i>
                    </div>
                    <h4 class="mb-3">Certification</h4>
                    <p class="text-muted">Receive an industry-recognized certificate upon successful completion.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 text-center pt-5">
                
                <p class="text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                   Interested in Our Internship Program? Send your application with resume to: <a href="mailto:info@spitech.co.in" class="fw-bold text-success" style="font-size: 1.3rem;">info@spitech.co.in</a>
                </p>
                
               
            </div>
    </div>
</section>

<!--==============================
    Application Form Section
==============================-->
<section id="apply-form" class="" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="row ">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-lg border-0 p-4 p-md-5 position-relative overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="position-absolute top-0 end-0 bg-success opacity-10" style="width: 200px; height: 200px; border-radius: 50%; transform: translate(30%, -30%);"></div>
                    <div class="position-absolute bottom-0 start-0 bg-primary opacity-10" style="width: 150px; height: 150px; border-radius: 50%; transform: translate(-30%, 30%);"></div>
                    
                    <div class="text-center mb-4 position-relative">
                        <div class="d-inline-flex align-items-center justify-content-center bg-gradient rounded-circle mb-3" 
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #344e41, #588157) !important;">
                            <i class="fas fa-envelope-open-text text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        
                        <span class="sec-subtitle justify-content-center text-theme d-block mb-2">Apply Now</span>
                        <h2 class="sec-title mb-3" style="font-size: 1.8rem; font-weight: 700;">Interested in Our Internship Program?</h2>
                        
                        <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.8;">
                            We'd love to hear from you! Send us your application along with your resume/CV.
                        </p>
                        
                        <div class="bg-light rounded-3 p-4 mb-4 border">
                            <h5 class="fw-bold mb-3" style="color: #344e41;">
                                <i class="fas fa-paper-plane me-2 text-primary"></i>Send Your Application To:
                            </h5>
                            <a href="mailto:info@spitech.co.in" class="btn btn-primary btn-lg px-5 py-3 rounded-3 fw-bold" 
                               style="background: linear-gradient(135deg, #344e41 0%, #588157 100%); border: none; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3);">
                                <i class="fas fa-envelope me-2"></i>info@spitech.co.in
                            </a>
                        </div>
                        
                        <div class="row g-3 mt-4">
                            <div class="col-md-4">
                                <div class="d-flex flex-column align-items-center p-3">
                                    <div class="mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #344e41, #588157); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-file-alt text-white" style="font-size: 1.3rem;"></i>
                                    </div>
                                    <p class="small text-muted mb-0 fw-semibold">Attach Resume</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex flex-column align-items-center p-3">
                                    <div class="mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #2196F3, #1976D2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-briefcase text-white" style="font-size: 1.3rem;"></i>
                                    </div>
                                    <p class="small text-muted mb-0 fw-semibold">Mention Domain</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex flex-column align-items-center p-3">
                                    <div class="mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #FF9800, #F57C00); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-clock text-white" style="font-size: 1.3rem;"></i>
                                    </div>
                                    <p class="small text-muted mb-0 fw-semibold">Response in 48hrs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.internship-card {
    transition: all 0.3s ease;
}
.internship-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}
.feature-box {
    transition: all 0.3s ease;
}
.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
}

/* Decorative Circles Animation */
.position-absolute[style*="border-radius: 50%"] {
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% {
        transform: translate(30%, -30%) scale(1);
    }
    50% {
        transform: translate(35%, -25%) scale(1.05);
    }
}

/* Email Button Hover Effect */
.btn-primary {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(52, 78, 65, 0.4) !important;
    background: linear-gradient(135deg, #2d4238 0%, #4a6b4d 100%);
}
</style>
@endpush

@push('scripts')
<script>
function selectInternship(domain) {
    document.getElementById('domain').value = domain;
    document.getElementById('apply-form').scrollIntoView({ behavior: 'smooth' });
}

// Form submission handling
document.getElementById('internshipApplicationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
    
    fetch('{{ route("internship.apply") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.message);
            this.reset();
        } else {
            alert('❌ Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ An error occurred. Please try again later.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
@endpush
