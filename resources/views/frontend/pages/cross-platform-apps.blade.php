@extends('frontend.layouts.app')

@section('title', 'Web Development Services - SpiTech')
@section('description', 'Professional web development services at SpiTech. Custom websites, e-commerce solutions, and enterprise applications.')
@section('keywords', 'Web Development, Website Design, E-commerce Development, Custom Web Applications')

@section('content')

@php
    $breadcrumbPage = 'cross-platform-apps';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Service Content
============================== -->
<section class="service-details space">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="sec-title">Professional Web Development Services</h2>
                <p class="lead">We build custom websites that drive business growth</p>
            </div>
            <div class="col-lg-8 mx-auto">
                <div class="service-content-wrapper">
                    <p>We specialize in creating high-performance, scalable, and secure web applications tailored to your business needs. Our expert team delivers end-to-end web development solutions.</p>
                    
                    <h3 class="mt-4">Our Services Include:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>Custom Website Development</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>E-commerce Solutions</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>CMS Development (WordPress, Laravel)</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>Responsive & Mobile-First Design</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>API Integration & Development</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-theme me-2"></i>Website Maintenance & Support</li>
                    </ul>
                    
                    <div class="text-center mt-5">
                        <a href="{{ route('contact') }}" class="vs-btn">Get a Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
