@extends('frontend.layouts.app')

@section('title', 'Submit Resume | SpiTech')
@section('description', 'Submit your resume to SpiTech for future job opportunities. Join our talent pool and get considered for upcoming positions.')
@section('keywords', 'Submit Resume, Career Opportunities, IT Jobs, Job Application, SpiTech Careers')

@section('content')

@php
    $breadcrumbPage = 'submit-resume';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Submit Resume Section
==============================-->
<section class="space" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white rounded-4 shadow-lg border-0 p-4 p-md-5 position-relative overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="position-absolute top-0 end-0 bg-success opacity-10" style="width: 200px; height: 200px; border-radius: 50%; transform: translate(30%, -30%);"></div>
                    <div class="position-absolute bottom-0 start-0 bg-primary opacity-10" style="width: 150px; height: 150px; border-radius: 50%; transform: translate(-30%, 30%);"></div>
                    
                    <div class="text-center mb-5 position-relative">
                        <div class="d-inline-flex align-items-center justify-content-center bg-gradient rounded-circle mb-3" 
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #344e41, #588157) !important;">
                            <i class="fas fa-file-upload text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        
                        <span class="sec-subtitle justify-content-center text-theme d-block mb-2">Join Our Talent Pool</span>
                        <h2 class="sec-title mb-3" style="font-size: 2rem; font-weight: 700;">Submit Your Resume</h2>
                        
                        <p class="text-muted mb-4" style="font-size: 1.1rem; line-height: 1.8; max-width: 700px; margin: 0 auto;">
                            Don't see a position that matches your skills? Submit your resume anyway! We'll keep it on file and reach out when the right opportunity comes up.
                        </p>
                    </div>
                    
                    <!-- Information Boxes -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="d-flex flex-column align-items-center p-4 bg-light rounded-3 border text-center h-100">
                                <div class="mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #344e41, #588157); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-file-alt text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #344e41;">Accepted Formats</h5>
                                <p class="text-muted mb-0 small">PDF, DOC, DOCX (Max 5MB)</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex flex-column align-items-center p-4 bg-light rounded-3 border text-center h-100">
                                <div class="mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #2196F3, #1976D2); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-clock text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #344e41;">Response Time</h5>
                                <p class="text-muted mb-0 small">We'll review within 5-7 business days</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex flex-column align-items-center p-4 bg-light rounded-3 border text-center h-100">
                                <div class="mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #FF9800, #F57C00); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-shield-alt text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #344e41;">Data Privacy</h5>
                                <p class="text-muted mb-0 small">Your information is secure and confidential</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="bg-light rounded-3 p-4 mb-4 border text-center">
                        <h5 class="fw-bold mb-3" style="color: #344e41;">
                            <i class="fas fa-envelope me-2"></i>Prefer to Email?
                        </h5>
                        <p class="text-muted mb-3">You can also send your resume directly to our HR team:</p>
                        <a href="mailto:info@spitech.co.in" class="btn btn-primary btn-lg px-5 py-3 rounded-3 fw-bold" 
                           style="background: linear-gradient(135deg, #344e41 0%, #588157 100%); border: none; font-size: 1.1rem; box-shadow: 0 4px 15px rgba(52, 78, 65, 0.3);">
                            <i class="fas fa-envelope me-2"></i>info@spitech.co.in
                        </a>
                    </div>
                    
                    <!-- Additional Information -->
                    <div class="alert alert-info border-0 rounded-3 mb-0" style="background: linear-gradient(135deg, rgba(52, 78, 65, 0.05), rgba(88, 129, 87, 0.05)); border-left: 4px solid #344e41;">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-info-circle text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-2" style="color: #344e41;">What happens next?</h6>
                                <ul class="mb-0 small text-muted" style="line-height: 1.8;">
                                    <li>Our HR team will review your resume and skills</li>
                                    <li>You'll be added to our talent database</li>
                                    <li>We'll contact you when a matching position opens</li>
                                    <li>Your data will be kept confidential and secure</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--==============================
    CTA Section
==============================-->
<section class="py-5" style="background: linear-gradient(135deg, #344e41 0%, #588157 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-center text-lg-start mb-4 mb-lg-0">
                <h3 class="text-white mb-2" style="font-weight: 700;">Want to explore current opportunities?</h3>
                <p class="text-white-50 mb-0">Check out our latest job openings and find your perfect role.</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <a href="{{ route('current-openings') }}" class="btn btn-light btn-lg px-5 py-3 rounded-3 fw-bold" style="font-size: 1.1rem;">
                    <i class="fas fa-briefcase me-2"></i>View Open Positions
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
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

/* Button Hover Effect */
.btn-primary {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(52, 78, 65, 0.4) !important;
    background: linear-gradient(135deg, #2d4238 0%, #4a6b4d 100%);
}

.btn-light:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 255, 255, 0.3) !important;
}
</style>
@endpush
