<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
Route::get('/services', [App\Http\Controllers\Frontend\ServicesController::class, 'index'])->name('services.index');

// About Us & Career Pages
Route::get('/about-us', [App\Http\Controllers\Frontend\AboutUsController::class, 'index'])->name('about-us');
Route::get('/careers', [App\Http\Controllers\Frontend\CareersController::class, 'index'])->name('careers');
Route::get('/csr-activities', [App\Http\Controllers\Frontend\CareersController::class, 'csrActivities'])->name('csr-activities');
Route::get('/diversity-inclusion', [App\Http\Controllers\Frontend\CareersController::class, 'diversityInclusion'])->name('diversity-inclusion');
Route::get('/life-at-spitech', [App\Http\Controllers\Frontend\CareersController::class, 'lifeAtSpitech'])->name('life-at-spitech');
Route::get('/our-team', [App\Http\Controllers\Frontend\CareersController::class, 'ourTeam'])->name('our-team');
Route::get('/team-events', [App\Http\Controllers\Frontend\CareersController::class, 'teamEvents'])->name('team-events');
Route::get('/work-environment', [App\Http\Controllers\Frontend\CareersController::class, 'workEnvironment'])->name('work-environment');
Route::get('/internship-programs', [App\Http\Controllers\Frontend\CareersController::class, 'internshipPrograms'])->name('internship-programs');
Route::get('/current-openings', [App\Http\Controllers\Frontend\CareersController::class, 'currentOpenings'])->name('current-openings');
Route::get('/submit-resume', [App\Http\Controllers\Frontend\CareersController::class, 'submitResume'])->name('submit-resume');
Route::get('/learning-development', [App\Http\Controllers\Frontend\CareersController::class, 'learningDevelopment'])->name('learning-development');
Route::get('/our-culture', [App\Http\Controllers\Frontend\CareersController::class, 'ourCulture'])->name('our-culture');

// Contact
Route::get('/contact', [App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [App\Http\Controllers\Frontend\ContactController::class, 'submit'])->name('contact.submit');

// Service Enquiry
Route::post('/service-enquiry', [App\Http\Controllers\Frontend\ServiceEnquiryController::class, 'store'])->name('service-enquiry.store');

// Careers
Route::get('/careers', [App\Http\Controllers\Frontend\CareersController::class, 'index'])->name('careers');
Route::get('/current-openings', [App\Http\Controllers\Frontend\JobController::class, 'currentOpenings'])->name('current-openings');
Route::get('/job/{slug}', [App\Http\Controllers\Frontend\JobController::class, 'jobDetails'])->name('job-details');
Route::get('/apply-job/{jobId}', [App\Http\Controllers\Frontend\JobController::class, 'applyForm'])->name('apply-job-form');
Route::post('/apply-job/{jobId}', [App\Http\Controllers\Frontend\JobController::class, 'submitApplication'])->name('apply-job-submit');

// Internship Programs
Route::post('/internship-apply', [App\Http\Controllers\Frontend\CareersController::class, 'submitInternshipApplication'])->name('internship.apply');

// Insights
Route::get('/blog', [App\Http\Controllers\Frontend\BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [App\Http\Controllers\Frontend\BlogController::class, 'show'])->name('blog.show')->where('slug', '[\w-]+');
Route::get('/case-studies', [App\Http\Controllers\Frontend\CaseStudiesController::class, 'index'])->name('case-studies');
Route::get('/resources', [App\Http\Controllers\Frontend\ResourcesController::class, 'index'])->name('resources');
Route::get('/news', [App\Http\Controllers\Frontend\NewsController::class, 'index'])->name('news');

// Services - Web Development
Route::get('/web-development', [App\Http\Controllers\Frontend\WebDevelopmentController::class, 'index'])->name('web-development');
Route::get('/service/{slug}', [App\Http\Controllers\Frontend\ServicesController::class, 'show'])->name('service-details');

// Industries
Route::get('/industry/{slug}', [App\Http\Controllers\Frontend\IndustryController::class, 'show'])->name('industry-details');
Route::get('/mobile-app-development', [App\Http\Controllers\Frontend\MobileAppDevelopmentController::class, 'index'])->name('mobile-app-development');

// Products
Route::get('/products', [App\Http\Controllers\Frontend\ProductsController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [App\Http\Controllers\Frontend\ProductsController::class, 'show'])->name('products.show')->where('slug', '[\w-]+');

// Services - Mobile App Development
Route::get('/ecommerce-development', [App\Http\Controllers\Frontend\EcommerceDevelopmentController::class, 'index'])->name('ecommerce-development');
Route::get('/wordpress-development', [App\Http\Controllers\Frontend\WordpressDevelopmentController::class, 'index'])->name('wordpress-development');
Route::get('/shopify-development', [App\Http\Controllers\Frontend\ShopifyDevelopmentController::class, 'index'])->name('shopify-development');
Route::get('/magento-development', [App\Http\Controllers\Frontend\MagentoDevelopmentController::class, 'index'])->name('magento-development');
Route::get('/php-development', [App\Http\Controllers\Frontend\PhpDevelopmentController::class, 'index'])->name('php-development');
Route::get('/laravel-development', [App\Http\Controllers\Frontend\LaravelDevelopmentController::class, 'index'])->name('laravel-development');
Route::get('/woocommerce-development', [App\Http\Controllers\Frontend\WoocommerceDevelopmentController::class, 'index'])->name('woocommerce-development');

// Services - App Development
Route::get('/ios-app-development', [App\Http\Controllers\Frontend\IosAppDevelopmentController::class, 'index'])->name('ios-app-development');
Route::get('/android-app-development', [App\Http\Controllers\Frontend\AndroidAppDevelopmentController::class, 'index'])->name('android-app-development');
Route::get('/cross-platform-apps', [App\Http\Controllers\Frontend\CrossPlatformAppsController::class, 'index'])->name('cross-platform-apps');
Route::get('/app-maintenance', [App\Http\Controllers\Frontend\AppMaintenanceController::class, 'index'])->name('app-maintenance');

// Services - Digital Marketing
Route::get('/digital-marketing', [App\Http\Controllers\Frontend\DigitalMarketingController::class, 'index'])->name('digital-marketing');
Route::get('/seo-services', [App\Http\Controllers\Frontend\SeoServicesController::class, 'index'])->name('seo-services');
Route::get('/local-seo', [App\Http\Controllers\Frontend\LocalSeoController::class, 'index'])->name('local-seo');
Route::get('/email-marketing', [App\Http\Controllers\Frontend\EmailMarketingController::class, 'index'])->name('email-marketing');
Route::get('/content-marketing', [App\Http\Controllers\Frontend\ContentMarketingController::class, 'index'])->name('content-marketing');
Route::get('/lead-generation', [App\Http\Controllers\Frontend\LeadGenerationController::class, 'index'])->name('lead-generation');
Route::get('/social-media-marketing', [App\Http\Controllers\Frontend\SocialMediaMarketingController::class, 'index'])->name('social-media-marketing');
Route::get('/ppc-advertising', [App\Http\Controllers\Frontend\PpcAdvertisingController::class, 'index'])->name('ppc-advertising');

// Portfolio placeholder
Route::get('/portfolio', function() {
    return redirect()->route('case-studies');
})->name('portfolio');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Jobs Management
    Route::resource('jobs', \App\Http\Controllers\Admin\JobController::class);
    Route::get('job-applications', [\App\Http\Controllers\Admin\JobController::class, 'applications'])->name('jobs.applications');
    Route::get('job-application/{id}', [\App\Http\Controllers\Admin\JobController::class, 'viewApplication'])->name('jobs.applications.view');
    Route::post('job-application/{id}/status', [\App\Http\Controllers\Admin\JobController::class, 'updateApplicationStatus'])->name('jobs.applications.update-status');

    // Internship Applications Management
    Route::get('internships', [\App\Http\Controllers\Admin\InternshipController::class, 'index'])->name('internships.index');
    Route::get('internships/{id}', [\App\Http\Controllers\Admin\InternshipController::class, 'show'])->name('internships.show');
    Route::post('internships/{id}/status', [\App\Http\Controllers\Admin\InternshipController::class, 'updateStatus'])->name('internships.update-status');
    Route::get('internships/{id}/download-resume', [\App\Http\Controllers\Admin\InternshipController::class, 'downloadResume'])->name('internships.download-resume');

    // Test Upload System Route (accessible without auth for testing)
    Route::get('/test-upload', function() {
        return view('admin.test-upload');
    })->name('test-upload');
    
    // Auth Routes
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
                
        // Contact Messages
        Route::resource('contact-messages', App\Http\Controllers\Admin\ContactMessageController::class)->except(['create', 'store', 'edit', 'update'])->parameters(['contact-messages' => 'message']);
        Route::post('contact-messages/{message}/mark-as-read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-as-read');
        
        // Service Enquiries
        Route::resource('service-enquiry', App\Http\Controllers\Admin\ServiceEnquiryController::class)->except(['create', 'store', 'edit', 'update'])->parameters(['service-enquiry' => 'serviceEnquiry']);
        Route::post('service-enquiry/{serviceEnquiry}/mark-as-read', [App\Http\Controllers\Admin\ServiceEnquiryController::class, 'markAsRead'])->name('service-enquiry.mark-as-read');
        
        // Industries Management
        Route::resource('industries', App\Http\Controllers\Admin\IndustryController::class)->parameters(['industries' => 'industry']);
        
        // Team Members Management
        Route::resource('team-members', App\Http\Controllers\Admin\TeamMemberController::class)->parameters(['team-members' => 'teamMember']);
                
        // Blog Management
        Route::resource('blog', App\Http\Controllers\Admin\BlogController::class)->parameters(['blog' => 'post']);
                
        // Profile Routes
        Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'showPasswordForm'])->name('profile.password');
        Route::put('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password.update');
        
        // Settings Routes
        Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
        
        // Login Activity Routes
        Route::get('/settings/login-activity', [App\Http\Controllers\Admin\LoginActivityController::class, 'index'])->name('settings.login-activity.index');
        Route::get('/settings/login-activity/{id}', [App\Http\Controllers\Admin\LoginActivityController::class, 'show'])->name('settings.login-activity.show');
        
        // Master Settings Routes
        Route::get('/master-settings', [App\Http\Controllers\Admin\MasterSettingsController::class, 'index'])->name('master-settings.index');
        Route::put('/master-settings', [App\Http\Controllers\Admin\MasterSettingsController::class, 'update'])->name('master-settings.update');
        
        // Admin Users Routes
        Route::resource('users', App\Http\Controllers\Admin\AdminUserController::class)->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.store',
            'show' => 'users.show',
            'edit' => 'users.edit',
            'update' => 'users.update',
            'destroy' => 'users.destroy',
        ]);
        
        // Roles & Permissions Routes
        Route::resource('roles', App\Http\Controllers\Admin\RoleController::class)->names([
            'index' => 'roles.index',
            'create' => 'roles.create',
            'store' => 'roles.store',
            'show' => 'roles.show',
            'edit' => 'roles.edit',
            'update' => 'roles.update',
            'destroy' => 'roles.destroy',
        ]);
        
        // Tools Routes
        Route::resource('tools', App\Http\Controllers\Admin\ToolController::class)->names([
            'index' => 'tools.index',
            'create' => 'tools.create',
            'store' => 'tools.store',
            'show' => 'tools.show',
            'edit' => 'tools.edit',
            'update' => 'tools.update',
            'destroy' => 'tools.destroy',
        ]);
        
        // Sliders Routes
        Route::resource('sliders', App\Http\Controllers\Admin\SliderController::class)->names([
            'index' => 'sliders.index',
            'create' => 'sliders.create',
            'store' => 'sliders.store',
            'show' => 'sliders.show',
            'edit' => 'sliders.edit',
            'update' => 'sliders.update',
            'destroy' => 'sliders.destroy',
        ]);
        
        // Testimonials Routes
        Route::resource('testimonials', App\Http\Controllers\Admin\TestimonialController::class)->names([
            'index' => 'testimonial.index',
            'create' => 'testimonial.create',
            'store' => 'testimonial.store',
            'show' => 'testimonial.show',
            'edit' => 'testimonial.edit',
            'update' => 'testimonial.update',
            'destroy' => 'testimonial.destroy',
        ]);
        
        // Services Management Routes
        Route::resource('services', App\Http\Controllers\Admin\ServiceManagementController::class)->parameters(['services' => 'service']);
        
        // Service Categories Management Routes
        Route::post('service-categories', [App\Http\Controllers\Admin\ServiceCategoryController::class, 'store'])->name('service-categories.store');
        Route::put('service-categories/{service_category}', [App\Http\Controllers\Admin\ServiceCategoryController::class, 'update'])->name('service-categories.update');
        Route::delete('service-categories/{service_category}', [App\Http\Controllers\Admin\ServiceCategoryController::class, 'destroy'])->name('service-categories.destroy');
        Route::resource('service-categories', App\Http\Controllers\Admin\ServiceCategoryController::class)->except(['store', 'update', 'destroy']);
        
        // Products Management Routes
        Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->parameters(['products' => 'product']);
        
        // Product Categories Management Routes - Redirect to Products page with categories tab
        Route::get('product-categories', function () {
            return redirect()->route('admin.products.index', ['tab' => 'categories']);
        })->name('product-categories.index');
        Route::post('product-categories', [App\Http\Controllers\Admin\ProductCategoryController::class, 'store'])->name('product-categories.store');
        Route::put('product-categories/{product_category}', [App\Http\Controllers\Admin\ProductCategoryController::class, 'update'])->name('product-categories.update');
        Route::delete('product-categories/{product_category}', [App\Http\Controllers\Admin\ProductCategoryController::class, 'destroy'])->name('product-categories.destroy');
        Route::get('product-categories/create', [App\Http\Controllers\Admin\ProductCategoryController::class, 'create'])->name('product-categories.create');
        Route::get('product-categories/{product_category}/edit', [App\Http\Controllers\Admin\ProductCategoryController::class, 'edit'])->name('product-categories.edit');
        
        // FAQs Routes
        Route::resource('faqs', App\Http\Controllers\Admin\FaqController::class)->names([
            'index' => 'faqs.index',
            'create' => 'faqs.create',
            'store' => 'faqs.store',
            'show' => 'faqs.show',
            'edit' => 'faqs.edit',
            'update' => 'faqs.update',
            'destroy' => 'faqs.destroy',
        ]);
        
        // Partners Routes
        Route::resource('partners', App\Http\Controllers\Admin\PartnerController::class)->names([
            'index' => 'partners.index',
            'create' => 'partners.create',
            'store' => 'partners.store',
            'show' => 'partners.show',
            'edit' => 'partners.edit',
            'update' => 'partners.update',
            'destroy' => 'partners.destroy',
        ]);
        
        // Stats Routes (Our Strength Section)
        Route::resource('stats', App\Http\Controllers\Admin\StatController::class)->names([
            'index' => 'stats.index',
            'create' => 'stats.create',
            'store' => 'stats.store',
            'show' => 'stats.show',
            'edit' => 'stats.edit',
            'update' => 'stats.update',
            'destroy' => 'stats.destroy',
        ]);
        
    });
    
    // Redirect /admin to login
    Route::get('/', function () {
        return redirect()->route('admin.login');
    });
});
