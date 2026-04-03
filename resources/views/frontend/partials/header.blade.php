<!--==============================
    Header Area
  ==============================-->
<header class="vs-header header-layout1">
    <!-- Desktop Header Top -->
    <div class="header-top d-none d-md-block">
        <div class="container">
            <div class="row justify-content-md-between justify-content-center align-items-center">
                <div class="col-auto">
                    <div class="header-links d-md-inline d-none">
                        <ul>
                            <li class="d-lg-inline d-none"><i class="fas fa-map-marker-alt"></i><a href="#">14/178,
                                    Samanvaya Bhawan, Bilaspur, CG</a></li>
                            <li><i class="fas fa-envelope"></i><a href="mailto:info@spitech.in">info@spitech.in</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="header-right">
                        <!-- Search Icon -->
                       
                        
                        <div class="header-social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Marquee -->
    <div class="mobile-marquee d-md-none">
        <div class="marquee-content">
            <span> Spitech Web Services - Leading IT, AI & Digital Marketing Solutions in Bilaspur</span>
          
        </div>
    </div>
    <div class="sticky-wrapper header-bottom">
        <div class="sticky-active">
            <div class="container">
                <div class="menu-top">
                    <div class="row justify-content-between align-items-center gx-sm-0">
                        <div class="col-auto">
                            <div class="header-logo">
                                <a href="{{ route('home') }}"><img
                                        src="{{ asset('assets/img/spitech/logo.png') }}"
                                        alt="SpiTech Web Services"
                                        class="logo"></a>
                            </div>
                        </div>
                        <div class="col-auto">
                            @php
                                $serviceCategories = \App\Models\ServiceCategory::getMegamenuStructure();
                            @endphp

                            <nav class="main-menu menu-style1 d-none d-lg-block">
                                <ul>
                                    <li class="menu-item-has-children active">
                                        <a href="{{ route('home') }}">Home</a>
                                    </li>

                                    {{-- Who We Are Menu --}}
                                    <li class="menu-item-has-children tcs-mega-menu-wrap">
                                        <a href="#">Who we are <i class="fas fa-chevron-down"></i></a>
                                        <div class="tcs-mega-menu">
                                            <div class="tcs-mega-menu-inner">
                                                <div class="tcs-mega-intro">
                                                    <h3>Discover<br>SpiTech</h3>
                                                    <p>We deliver excellence and create value for customers through
                                                        innovative technology solutions.</p>
                                                    <a href="{{ route('about-us') }}" class="tcs-intro-link">Explore
                                                        More <i class="fas fa-arrow-right"></i></a>
                                                </div>
                                                <div class="tcs-mega-left">
                                                    <ul class="tcs-parent-cats">
                                                        <li class="active" data-target="about-us"><a
                                                                href="{{ route('about-us') }}">About Us <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                        <li data-target="our-team"><a href="{{ route('our-team') }}">Our
                                                                Team <i class="fas fa-chevron-right"></i></a></li>
                                                        @php
                                                            $industries = \App\Models\Industry::where('is_active', true)
                                                                ->orderBy('order')
                                                                ->limit(4)
                                                                ->get();
                                                        @endphp
                                                        @if($industries->count() > 0)
                                                        <li class="menu-item-has-children" data-target="industries-dropdown">
                                                            <a href="#">Industries <i class="fas fa-chevron-right"></i></a>
                                                        </li>
                                                        @endif
                                                        <li data-target="culture"><a
                                                                href="{{ route('our-culture') }}">Culture <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                    </ul>
                                                </div>
                                                <div class="tcs-mega-right">
                                                    <div class="tcs-sub-cats active" id="about-us">
                                                        <div class="tcs-cards-grid">
                                                            <a href="{{ route('about-us') }}" class="tcs-card"><i
                                                                    class="fas fa-building"></i><span>Company
                                                                    Overview</span></a>
                                                            <a href="{{ route('about-us') }}" class="tcs-card"><i
                                                                    class="fas fa-history"></i><span>Our
                                                                    Story</span></a>
                                                            <a href="{{ route('about-us') }}" class="tcs-card"><i
                                                                    class="fas fa-bullseye"></i><span>Mission &
                                                                    Vision</span></a>
                                                            <a href="{{ route('about-us') }}" class="tcs-card"><i
                                                                    class="fas fa-gem"></i><span>Core Values</span></a>
                                                            <a href="{{ route('about-us') }}" class="tcs-card"><i
                                                                    class="fas fa-star"></i><span>Why Choose
                                                                    Us</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="our-team">
                                                        <div class="tcs-cards-grid">
                                                            <a href="{{ route('our-team') }}" class="tcs-card"><i
                                                                    class="fas fa-crown"></i><span>Leadership</span></a>
                                                            <a href="{{ route('our-team') }}" class="tcs-card"><i
                                                                    class="fas fa-code"></i><span>Development
                                                                    Team</span></a>
                                                            <a href="{{ route('our-team') }}" class="tcs-card"><i
                                                                    class="fas fa-paint-brush"></i><span>Design
                                                                    Team</span></a>
                                                            <a href="{{ route('our-team') }}" class="tcs-card"><i
                                                                    class="fas fa-bullhorn"></i><span>Marketing
                                                                    Team</span></a>
                                                            <a href="{{ route('careers') }}" class="tcs-card"><i
                                                                    class="fas fa-user-plus"></i><span>Join Our
                                                                    Team</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="culture">
                                                        <div class="tcs-cards-grid">
                                                            <a href="{{ route('our-culture') }}#environment"
                                                                class="tcs-card"><i
                                                                    class="fas fa-laptop-code"></i><span>Work
                                                                    Environment</span></a>
                                                            <a href="{{ route('our-culture') }}#learning"
                                                                class="tcs-card"><i
                                                                    class="fas fa-book-reader"></i><span>Learning &
                                                                    Development</span></a>
                                                            <a href="{{ route('our-culture') }}#events" class="tcs-card"><i
                                                                    class="fas fa-users"></i><span>Team
                                                                    Events</span></a>
                                                            <a href="{{ route('our-culture') }}#diversity"
                                                                class="tcs-card"><i
                                                                    class="fas fa-hands-helping"></i><span>Diversity &
                                                                    Inclusion</span></a>
                                                            <a href="{{ route('our-culture') }}#csr"
                                                                class="tcs-card"><i class="fas fa-leaf"></i><span>CSR
                                                                    Activities</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="industries-dropdown">
                                                        <div class="tcs-cards-grid">
                                                            @foreach($industries as $industry)
                                                            <a href="{{ route('industry-details', $industry->slug) }}" class="tcs-card">
                                                                @if($industry->icon_class)
                                                                    <i class="{{ $industry->icon_class }}"></i>
                                                                @else
                                                                    <i class="bi bi-building"></i>
                                                                @endif
                                                                <span>{{ $industry->name }}</span>
                                                            </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    {{-- Dynamic Services Menu --}}
                                    @if ($serviceCategories->isNotEmpty())
                                        <li class="menu-item-has-children tcs-mega-menu-wrap">
                                            <a href="#">Services <i class="fas fa-chevron-down"></i></a>
                                            <div class="tcs-mega-menu">
                                                <div class="tcs-mega-menu-inner">
                                                    <div class="tcs-mega-intro">
                                                        <h3>Our<br>Services</h3>
                                                        <p>Comprehensive digital solutions to transform your business
                                                            and drive growth.</p>
                                                        <a href="{{ url('/services') }}" class="tcs-intro-link">View
                                                            All Services <i class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                    <div class="tcs-mega-left">
                                                        <ul class="tcs-parent-cats">
                                                            @foreach ($serviceCategories as $index => $category)
                                                                <li data-target="{{ $category->slug }}"
                                                                    class="{{ $index === 0 ? 'active' : '' }}">
                                                                    <a href="#{{ $category->slug }}">{{ $category->name }}
                                                                        <i class="fas fa-chevron-right"></i></a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    <div class="tcs-mega-right">
                                                        @foreach ($serviceCategories as $index => $category)
                                                            <div class="tcs-sub-cats {{ $index === 0 ? 'active' : '' }}"
                                                                id="{{ $category->slug }}">
                                                                <div class="tcs-cards-grid">
                                                                    @forelse($category->children as $childCategory)
                                                                        @if ($childCategory->services->isNotEmpty())
                                                                            @foreach ($childCategory->services->take(8) as $service)
                                                                                <a href="{{ route('service-details', $service->slug) }}"
                                                                                    class="tcs-card">
                                                                                    <i
                                                                                        class="{{ $service->icon_class ?? 'fas fa-circle' }}"></i>
                                                                                    <span>{{ $service->name }}</span>
                                                                                </a>
                                                                            @endforeach
                                                                        @endif
                                                                    @empty
                                                                        @foreach ($category->services->take(8) as $service)
                                                                            <a href="{{ route('service-details', $service->slug) }}"
                                                                                class="tcs-card">
                                                                                <i
                                                                                    class="{{ $service->icon_class ?? 'fas fa-circle' }}"></i>
                                                                                <span>{{ $service->name }}</span>
                                                                            </a>
                                                                        @endforeach
                                                                    @endforelse
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endif

                                    {{-- Products Menu --}}
                                    @php
                                        $productCategories = \App\Models\ProductCategory::getHierarchicalStructure();
                                        // Collect all child categories (actual products) from all parent categories
                                        $allChildProducts = collect();
                                        foreach ($productCategories as $cat) {
                                            foreach ($cat->children as $child) {
                                                $allChildProducts->push($child);
                                            }
                                        }
                                    @endphp
                                    @if ($productCategories->isNotEmpty() || $allChildProducts->isNotEmpty())
                                        <li class="menu-item-has-children tcs-mega-menu-wrap">
                                            <a href="#">Products <i class="fas fa-chevron-down"></i></a>
                                            <div class="tcs-mega-menu">
                                                <div class="tcs-mega-menu-inner">
                                                    <div class="tcs-mega-intro">
                                                        <h3>Our<br>Products</h3>
                                                        <p>Explore our range of software products designed to empower
                                                            your business.</p>
                                                        <a href="{{ route('products.index') }}"
                                                            class="tcs-intro-link">View All Products <i
                                                                class="fas fa-arrow-right"></i></a>
                                                    </div>
                                                    <div class="tcs-mega-left">
                                                        <ul class="tcs-parent-cats">
                                                            <li class="active" data-target="all-products">
                                                                <a href="{{ route('products.index') }}">
                                                                    All Products <i class="fas fa-chevron-right"></i>
                                                                </a>
                                                            </li>
                                                            @foreach ($productCategories as $category)
                                                                <li data-target="{{ $category->slug }}">
                                                                    <a
                                                                        href="{{ route('products.index', ['category' => $category->slug]) }}">
                                                                        {{ $category->name }}
                                                                        @if ($category->icon_class)
                                                                            <i
                                                                                class="{{ $category->icon_class }}"></i>
                                                                        @else
                                                                            <i class="fas fa-chevron-right"></i>
                                                                        @endif
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    <div class="tcs-mega-right">
                                                        <div class="tcs-sub-cats active" id="all-products">
                                                            <div class="tcs-cards-grid">
                                                                @forelse($allChildProducts as $product)
                                                                    <a href="{{ route('products.show', $product->slug) }}"
                                                                        class="tcs-card">
                                                                        @if ($product->icon_class)
                                                                            <i class="{{ $product->icon_class }}"></i>
                                                                        @else
                                                                            <i class="fas fa-box"></i>
                                                                        @endif
                                                                        <span>{{ $product->name }}</span>
                                                                    </a>
                                                                @empty
                                                                    <p class="text-muted small">No products available
                                                                        yet.</p>
                                                                @endforelse
                                                            </div>
                                                        </div>
                                                        @foreach ($productCategories as $category)
                                                            <div class="tcs-sub-cats" id="{{ $category->slug }}">
                                                                <div class="tcs-cards-grid">
                                                                    @forelse($category->children as $product)
                                                                        <a href="{{ route('products.show', $product->slug) }}"
                                                                            class="tcs-card">
                                                                            @if ($product->icon_class)
                                                                                <i
                                                                                    class="{{ $product->icon_class }}"></i>
                                                                            @else
                                                                                <i class="fas fa-box"></i>
                                                                            @endif
                                                                            <span>{{ $product->name }}</span>
                                                                        </a>
                                                                    @empty
                                                                        <p class="text-muted small">No products in this
                                                                            category yet.</p>
                                                                    @endforelse
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endif
                                    <li class="menu-item-has-children tcs-mega-menu-wrap">
                                        <a href="#">Careers <i class="fas fa-chevron-down"></i></a>
                                        <div class="tcs-mega-menu">
                                            <div class="tcs-mega-menu-inner">
                                                <div class="tcs-mega-intro">
                                                    <h3>Build Your<br>Career</h3>
                                                    <p>Join our team and be part of something extraordinary. Explore exciting opportunities and grow with us.</p>
                                                    <a href="{{ route('careers') }}" class="tcs-intro-link">View Openings <i
                                                            class="fas fa-arrow-right"></i></a>
                                                </div>
                                                <div class="tcs-mega-left">
                                                    <ul class="tcs-parent-cats">
                                                        <li class="active" data-target="openings"><a
                                                                href="{{ route('current-openings') }}">Current Openings <i
                                                                    class="fas fa-chevron-right"></i></a></li>
                                                        <li data-target="internships"><a href="{{ route('internship-programs') }}">Internships
                                                                <i class="fas fa-chevron-right"></i></a></li>
                                                    </ul>
                                                </div>
                                                <div class="tcs-mega-right">
                                                    <div class="tcs-sub-cats active" id="openings">
                                                        <div class="tcs-cards-grid">
                                                            <a href="{{ route('current-openings') }}" class="tcs-card"><i
                                                                    class="bi bi-briefcase-fill"></i><span>Job Openings</span></a>
                                                            <a href="{{ route('current-openings') }}" class="tcs-card"><i
                                                                    class="bi bi-search"></i><span>Search Jobs</span></a>
                                                            <a href="{{ route('current-openings') }}" class="tcs-card"><i
                                                                    class="bi bi-filter"></i><span>Filter by Role</span></a>
                                                            <a href="{{ route('current-openings') }}" class="tcs-card"><i
                                                                    class="bi bi-sort-down"></i><span>Sort by Location</span></a>
                                                            <a href="{{ route('submit-resume') }}" class="tcs-card"><i
                                                                    class="bi bi-cloud-upload"></i><span>Apply Now</span></a>
                                                        </div>
                                                    </div>
                                                    <div class="tcs-sub-cats" id="internships">
                                                        <div class="tcs-cards-grid">
                                                            <a href="{{ route('internship-programs') }}" class="tcs-card"><i
                                                                    class="bi bi-pc-display"></i><span>Technical Internships</span></a>
                                                            <a href="{{ route('internship-programs') }}" class="tcs-card"><i
                                                                    class="bi bi-palette"></i><span>Design Internships</span></a>
                                                            <a href="{{ route('internship-programs') }}" class="tcs-card"><i
                                                                    class="bi bi-megaphone"></i><span>Marketing Internships</span></a>
                                                            <a href="{{ route('internship-programs') }}" class="tcs-card"><i
                                                                    class="bi bi-currency-rupee"></i><span>Business Internships</span></a>
                                                            <a href="{{ route('submit-resume') }}" class="tcs-card"><i
                                                                    class="bi bi-file-earmark-arrow-up"></i><span>Apply for Internship</span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact') }}">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                            <button class="vs-menu-toggle d-inline-block d-lg-none"><i
                                    class="far fa-bars"></i></button>
                        </div>
                    </div>
                </div>
            </div>
</header>

{{-- Mobile Menu --}}
<div class="vs-menu-wrapper">
    <div class="vs-menu-area text-center">
        <div class="mobile-logo">
            
            <button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
        </div>
        <div class="vs-mobile-menu">
            <ul>
                <li class="menu-item-has-children">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                
                {{-- Who We Are Mobile Menu --}}
                <li class="menu-item-has-children">
                    <a href="#">Who we are</a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('about-us') }}">About Us</a></li>
                        <li><a href="{{ route('our-team') }}">Our Team</a></li>
                        @php
                            $mobileIndustries = \App\Models\Industry::where('is_active', true)
                                ->orderBy('order')
                                ->get();
                        @endphp
                        @if($mobileIndustries->count() > 0)
                            <li class="menu-item-has-children">
                                <a href="#">Industries</a>
                                <ul class="sub-menu">
                                    @foreach($mobileIndustries as $industry)
                                        <li><a href="{{ route('industry-details', $industry->slug) }}">{{ $industry->name }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @endif
                        <li><a href="{{ route('our-culture') }}">Culture</a></li>
                    </ul>
                </li>

                {{-- Dynamic Services Mobile Menu --}}
                @if ($serviceCategories->isNotEmpty())
                    <li class="menu-item-has-children">
                        <a href="#">Services</a>
                        <ul class="sub-menu">
                            @foreach ($serviceCategories as $category)
                                @if ($category->children->isNotEmpty())
                                    <li class="menu-item-has-children">
                                        <a href="#">{{ $category->name }}</a>
                                        <ul class="sub-menu">
                                            @foreach ($category->children as $childCategory)
                                                @if ($childCategory->services->isNotEmpty())
                                                    @foreach ($childCategory->services as $service)
                                                        <li><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></li>
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    @if ($category->services->isNotEmpty())
                                        <li class="menu-item-has-children">
                                            <a href="#">{{ $category->name }}</a>
                                            <ul class="sub-menu">
                                                @foreach ($category->services as $service)
                                                    <li><a href="{{ route('service-details', $service->slug) }}">{{ $service->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @endif
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @endif

                {{-- Products Mobile Menu --}}
                @php
                    $mobileProductCategories = \App\Models\ProductCategory::getHierarchicalStructure();
                    $mobileChildProducts = collect();
                    foreach ($mobileProductCategories as $cat) {
                        foreach ($cat->children as $child) {
                            $mobileChildProducts->push($child);
                        }
                    }
                @endphp
                @if ($mobileProductCategories->isNotEmpty() || $mobileChildProducts->isNotEmpty())
                    <li class="menu-item-has-children">
                        <a href="#">Products</a>
                        <ul class="sub-menu">
                            <li><a href="{{ route('products.index') }}">All Products</a></li>
                            @foreach ($mobileProductCategories as $category)
                                @if ($category->icon_class)
                                    <li><a href="{{ route('products.index', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                                @endif
                            @endforeach
                            @forelse($mobileChildProducts as $product)
                                <li><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></li>
                            @empty
                            @endforelse
                        </ul>
                    </li>
                @endif
                
                {{-- Careers Mobile Menu --}}
                <li class="menu-item-has-children">
                    <a href="#">Careers</a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('current-openings') }}">Current Openings</a></li>
                        <li><a href="{{ route('internship-programs') }}">Internships</a></li>
                        <li><a href="{{ route('careers') }}">All Careers</a></li>
                    </ul>
                </li>
                
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>
    </div>
</div>


