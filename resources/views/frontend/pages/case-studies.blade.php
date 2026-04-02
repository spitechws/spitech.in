@extends('frontend.layouts.app')

@section('title', 'Case Studies - Our Success Stories | SpiTech')
@section('description', 'Explore SpiTech\'s successful projects and case studies showcasing our expertise in web development, app development, and digital marketing.')
@section('keywords', 'Case Studies, Success Stories, Portfolio, Client Projects, Web Development Cases')

@section('content')

@php
    $breadcrumbPage = 'case-studies';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Case Studies Section
============================== -->
<section class="case-studies-section space">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="sec-title">Our Success Stories</h2>
                <p class="lead">Discover how we've helped clients achieve their goals</p>
            </div>
        </div>
        <!-- Case studies will be added here -->
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Case studies coming soon!
        </div>
    </div>
</section>

@endsection
