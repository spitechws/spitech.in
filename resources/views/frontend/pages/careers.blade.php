@extends('frontend.layouts.app')

@section('title', 'Careers - Join Our Team | SpiTech')
@section('description', 'Build your career with SpiTech. Explore job openings, internship programs, and grow with India\'s leading IT company.')
@section('keywords', 'Careers, Job Openings, IT Jobs, Internship, Work at SpiTech, Digital Marketing Jobs, Developer Jobs Bilaspur')

@section('content')

@php
    $breadcrumbPage = 'careers';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Hero Section
============================== -->
<section class="service-hero space" style="background: linear-gradient(rgba(52, 78, 65, 0.9), rgba(88, 129, 87, 0.85)), url('assets/img/careers/careers-hero.jpg') center/cover no-repeat; position: relative;">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-8">
                <div class="hero-content text-white">
                    <h1 class="display-4 fw-bold mb-4">Build Your Dream Career Here</h1>
                    <p class="lead mb-4">Join a team of passionate professionals, work on exciting projects, and grow your skills in a supportive environment.</p>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i>Competitive Salary</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i>Growth Opportunities</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i>Flexible Work Environment</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i>Continuous Learning</li>
                    </ul>
                    <a href="#openings" class="vs-btn style-white me-3">View Openings</a>
                    <a href="#culture" class="vs-btn style-border">Our Culture</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
