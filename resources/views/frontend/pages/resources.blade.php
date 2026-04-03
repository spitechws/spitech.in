@extends('frontend.layouts.app')

@section('title', 'Resources - Tools & Guides | SpiTech')
@section('description', 'Access helpful resources, guides, and tools from SpiTech to enhance your digital presence and business growth.')
@section('keywords', 'Resources, Guides, Tools, Digital Marketing Resources, Web Development Guides')

@section('content')

@php
    $breadcrumbPage = 'resources';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Resources Section
============================== -->
<section class="resources-section space">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="sec-title">Helpful Resources</h2>
                <p class="lead">Tools and guides to help you succeed</p>
            </div>
        </div>
        <!-- Resources will be added here -->
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Resources coming soon!
        </div>
    </div>
</section>

@endsection
