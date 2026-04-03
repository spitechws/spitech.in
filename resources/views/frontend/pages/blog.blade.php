@extends('frontend.layouts.app')

@section('title', 'Blog - Insights & Updates | SpiTech')
@section('description', 'Read the latest insights, trends, and updates from SpiTech on web development, digital marketing, and IT solutions.')
@section('keywords', 'SpiTech Blog, IT Insights, Digital Marketing Tips, Web Development Trends, SEO Updates')

@push('styles')
<style>
    .blog-hero {
        background: linear-gradient(135deg, #0e3556 0%, #1a4a6e 100%);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    
    .blog-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
    }
    
    .blog-hero h1 {
        color: #fff;
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    
    .blog-hero p {
        color: rgba(255,255,255,0.9);
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .blog-card-modern {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .blog-card-modern:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    
    .blog-card-modern .blog-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 250px;
    }
    
    .blog-card-modern .blog-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .blog-card-modern:hover .blog-img-wrapper img {
        transform: scale(1.1);
    }
    
    .blog-card-modern .category-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: linear-gradient(135deg, #00d4ff, #7b2cbf);
        color: #fff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .blog-card-modern .blog-content {
        padding: 30px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .blog-card-modern .blog-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: #666;
    }
    
    .blog-card-modern .blog-meta i {
        color: var(--theme-color2);
        margin-right: 5px;
    }
    
    .blog-card-modern .blog-title {
        font-size: 15px;
        font-weight: 500;
        color: #0e3556;
        margin-bottom: 15px;
        line-height: 1.4;
    }
    
    .blog-card-modern .blog-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .blog-card-modern .blog-title a:hover {
        color: var(--theme-color2);
    }
    
    .blog-card-modern .blog-excerpt {
        color: #666;
        line-height: 1.7;
        margin-bottom: 20px;
        flex: 1;
    }
    
    .blog-card-modern .read-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--theme-color2);
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .blog-card-modern .read-more-btn:hover {
        gap: 15px;
        color: #0e3556;
    }
    
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #f8f9fa;
        border-radius: 20px;
    }
    
    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }
    
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 50px;
    }
    
    .pagination-wrapper .pagination {
        gap: 10px;
    }
    
    .pagination-wrapper .page-link {
        border: none;
        padding: 12px 20px;
        border-radius: 10px;
        color: #0e3556;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .pagination-wrapper .page-link:hover {
        background: var(--theme-color2);
        color: #fff;
    }
    
    .pagination-wrapper .page-item.active .page-link {
        background: linear-gradient(135deg, #0e3556, #1a4a6e);
        color: #fff;
    }
    
    @media (max-width: 768px) {
        .blog-hero h1 {
            font-size: 2rem;
        }
        
        .blog-hero p {
            font-size: 1rem;
        }
        
        .blog-card-modern .blog-title {
            font-size: 1.2rem;
        }
    }
</style>
@endpush

@section('content')

@php
    $breadcrumbPage = 'blog';
@endphp
@include('frontend.partials.breadcrumb')



<!--==============================
    Blog Section
==============================-->
<section class="blog-section space" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-4">
            @forelse($posts as $post)
            <div class="col-lg-4 col-md-6">
                <div class="blog-card-modern wow animate__fadeInUp" data-wow-delay="0.{{ $loop->iteration }}s">
                    <div class="blog-img-wrapper">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                        @if($post->category)
                        <span class="category-badge">{{ $post->category }}</span>
                        @endif
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fal fa-calendar-alt"></i>{{ $post->created_at->format('M d, Y') }}</span>
                            <span><i class="fal fa-user"></i>{{ $post->author_name }}</span>
                        </div>
                        <h3 class="blog-title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                        <p class="blog-excerpt">{{ Str::limit(strip_tags($post->short_description), 120) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="read-more-btn">
                            Read More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <h3>No Blog Posts Yet</h3>
                    <p>Check back soon for insightful articles and updates!</p>
                </div>
            </div>
            @endforelse
        </div>
        
        @if($posts->hasMorePages())
        <div class="pagination-wrapper">
            {{ $posts->links() }}
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Initialize wow.js for animations
    new WOW().init();
</script>
@endpush
