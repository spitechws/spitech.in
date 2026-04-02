<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Service Categories first
        $webDevCategory = ServiceCategory::firstOrCreate(
            ['slug' => 'web-development'],
            [
                'name' => 'Web Development',
                'description' => 'Custom web development services',
                'icon_class' => 'bi bi-code',
                'is_parent' => true,
                'order' => 1,
                'show_in_menu' => true,
                'status' => 'active',
            ]
        );

        $appDevCategory = ServiceCategory::firstOrCreate(
            ['slug' => 'app-development'],
            [
                'name' => 'App Development',
                'description' => 'Mobile and web application development',
                'icon_class' => 'bi bi-phone',
                'is_parent' => true,
                'order' => 2,
                'show_in_menu' => true,
                'status' => 'active',
            ]
        );

        $ecommerceCategory = ServiceCategory::firstOrCreate(
            ['slug' => 'ecommerce'],
            [
                'name' => 'Ecommerce',
                'description' => 'Ecommerce solutions and online stores',
                'icon_class' => 'bi bi-cart',
                'is_parent' => true,
                'order' => 3,
                'show_in_menu' => true,
                'status' => 'active',
            ]
        );

        $digitalMarketingCategory = ServiceCategory::firstOrCreate(
            ['slug' => 'digital-marketing'],
            [
                'name' => 'Digital Marketing',
                'description' => 'Complete digital marketing solutions',
                'icon_class' => 'bi bi-megaphone',
                'is_parent' => true,
                'order' => 4,
                'show_in_menu' => true,
                'status' => 'active',
            ]
        );

        $services = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'category_id' => $webDevCategory->id,
                'short_description' => 'Build responsive, user-friendly websites with modern technologies that provide intuitive user experience and drive business growth.',
                'description' => '<p>We specialize in creating custom web solutions tailored to your business needs. Our team of expert developers uses cutting-edge technologies to build scalable, secure, and high-performance websites.</p><h3>Our Web Development Process</h3><p>We follow a systematic approach to ensure quality delivery:</p><ul><li>Requirement Analysis & Planning</li><li>UI/UX Design</li><li>Frontend & Backend Development</li><li>Testing & Quality Assurance</li><li>Deployment & Support</li></ul><p>Whether you need a simple brochure website or a complex web application, we have the expertise to bring your vision to life.</p>',
                'features' => json_encode(['Custom Website Development', 'Responsive Design', 'E-commerce Solutions', 'CMS Integration', 'API Development', 'Performance Optimization']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'App Development',
                'slug' => 'app-development',
                'category_id' => $appDevCategory->id,
                'short_description' => 'Transform your ideas into powerful mobile applications for iOS and Android platforms with cutting-edge technology.',
                'description' => '<p>Our mobile app development services help businesses reach their customers on the go. We create native and cross-platform mobile applications that deliver exceptional user experiences.</p><h3>Platform Expertise</h3><ul><li>iOS App Development (Swift, Objective-C)</li><li>Android App Development (Kotlin, Java)</li><li>Cross-Platform Solutions (Flutter, React Native)</li></ul><p>From concept to deployment, we handle every aspect of mobile app development to ensure your app stands out in the crowded marketplace.</p>',
                'features' => json_encode(['Native iOS Development', 'Android App Development', 'Cross-Platform Apps', 'App UI/UX Design', 'App Maintenance & Support', 'App Store Optimization']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'Ecommerce Development',
                'slug' => 'ecommerce-development',
                'category_id' => $ecommerceCategory->id,
                'short_description' => 'Launch your online store with powerful ecommerce solutions designed to maximize sales and customer satisfaction.',
                'description' => '<p>We build robust ecommerce platforms that help you sell products online effectively. Our solutions are secure, scalable, and optimized for conversions.</p><h3>Ecommerce Platforms We Work With</h3><ul><li>Shopify</li><li>WooCommerce</li><li>Magento</li><li>Custom Ecommerce Solutions</li></ul><p>We integrate payment gateways, inventory management, and other essential features to make your online store successful.</p>',
                'features' => json_encode(['Custom Ecommerce Stores', 'Shopify Development', 'WooCommerce Solutions', 'Payment Gateway Integration', 'Inventory Management', 'Multi-vendor Marketplaces']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'category_id' => $digitalMarketingCategory->id,
                'short_description' => 'Boost your online presence with data-driven digital marketing strategies that deliver measurable results.',
                'description' => '<p>Our digital marketing experts help businesses grow their online presence and reach their target audience effectively. We use data-driven strategies to maximize your ROI.</p><h3>Our Digital Marketing Services</h3><ul><li>Search Engine Optimization (SEO)</li><li>Social Media Marketing</li><li>Content Marketing</li><li>Email Marketing</li><li>Lead Generation</li></ul><p>We create comprehensive marketing campaigns that align with your business goals and budget.</p>',
                'features' => json_encode(['SEO Services', 'Social Media Marketing', 'Content Strategy', 'Email Campaigns', 'PPC Advertising', 'Analytics & Reporting']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 1,
            ],
            [
                'name' => 'SEO Services',
                'slug' => 'seo-services',
                'category_id' => $digitalMarketingCategory->id,
                'short_description' => 'Improve your search engine rankings and drive organic traffic with our proven SEO strategies.',
                'description' => '<p>Our SEO experts help your website rank higher in search engine results, driving more organic traffic and potential customers to your business.</p><h3>SEO Services Include</h3><ul><li>On-Page SEO Optimization</li><li>Off-Page SEO & Link Building</li><li>Technical SEO Audit</li><li>Local SEO</li><li>Content Optimization</li></ul><p>We use white-hat techniques and stay updated with the latest algorithm changes to ensure sustainable rankings.</p>',
                'features' => json_encode(['On-Page SEO', 'Off-Page SEO', 'Technical SEO', 'Local SEO', 'Keyword Research', 'SEO Audits']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 2,
            ],
            [
                'name' => 'Social Media Marketing',
                'slug' => 'social-media-marketing',
                'category_id' => $digitalMarketingCategory->id,
                'short_description' => 'Engage your audience and build brand loyalty through strategic social media marketing campaigns.',
                'description' => '<p>Leverage the power of social media to connect with your audience, build brand awareness, and drive business growth. Our social media experts create engaging content and manage your presence across all major platforms.</p><h3>Platforms We Manage</h3><ul><li>Facebook & Instagram</li><li>LinkedIn & Twitter</li><li>YouTube & TikTok</li><li>Pinterest & Snapchat</li></ul><p>We create platform-specific strategies that resonate with your target audience and deliver results.</p>',
                'features' => json_encode(['Social Media Strategy', 'Content Creation', 'Community Management', 'Paid Social Ads', 'Influencer Marketing', 'Performance Tracking']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 3,
            ],
            [
                'name' => 'Advertising (PPC)',
                'slug' => 'ppc-advertising',
                'category_id' => $digitalMarketingCategory->id,
                'short_description' => 'Get instant visibility and targeted traffic with our expert pay-per-click advertising campaigns.',
                'description' => '<p>Our PPC advertising services help you reach your ideal customers quickly. We create and manage targeted ad campaigns across multiple platforms to maximize your advertising budget.</p><h3>PPC Platforms</h3><ul><li>Google Ads (Search, Display, Shopping)</li><li>Facebook & Instagram Ads</li><li>LinkedIn Ads</li><li>YouTube Advertising</li></ul><p>We continuously optimize your campaigns to improve click-through rates, conversion rates, and ROI.</p>',
                'features' => json_encode(['Google Ads Management', 'Facebook Advertising', 'Display Advertising', 'Remarketing Campaigns', 'Ad Copy Writing', 'Conversion Optimization']),
                'whatsapp_number' => '+91 9876543210',
                'status' => 'active',
                'order' => 4,
            ],
        ];

        foreach ($services as $serviceData) {
            Service::updateOrCreate(
                ['slug' => $serviceData['slug']],
                $serviceData
            );
        }
        
        $this->command->info('✅ Service categories and services seeded successfully!');
    }
}
