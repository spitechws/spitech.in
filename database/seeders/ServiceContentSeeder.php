<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all child categories and create sample services for them
        
        $childCategories = ServiceCategory::where('is_parent', false)->get();
        
        foreach ($childCategories as $category) {
            // Create 2-3 sample services for each child category
            $services = $this->getSampleServices($category);
            
            foreach ($services as $serviceData) {
                Service::create($serviceData);
            }
        }
        
        $this->command->info('✅ Sample Services created for all categories!');
        $this->command->info('📊 Created ' . Service::count() . ' total services');
    }
    
    /**
     * Get sample service data based on category
     */
    private function getSampleServices($category)
    {
        $services = [];
        
        switch ($category->slug) {
            case 'php-development':
                $services[] = [
                    'name' => 'Custom PHP Development',
                    'slug' => 'custom-php-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-filetype-php',
                    'short_description' => 'Tailored PHP solutions for your business needs with clean, efficient code.',
                    'description' => '<p>We provide custom PHP development services to build robust web applications tailored to your specific business requirements.</p>',
                    'features' => json_encode(['Custom Web Applications', 'API Development', 'Database Integration', 'Third-party Integrations']),
                    'status' => 'active',
                    'order' => 1,
                ];
                $services[] = [
                    'name' => 'PHP Framework Development',
                    'slug' => 'php-framework-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-layers',
                    'short_description' => 'Expert development using modern PHP frameworks for scalable applications.',
                    'description' => '<p>Leverage the power of PHP frameworks to build scalable, maintainable web applications.</p>',
                    'features' => json_encode(['Laravel Development', 'Symfony Solutions', 'CodeIgniter Apps', 'CakePHP Projects']),
                    'status' => 'active',
                    'order' => 2,
                ];
                break;
                
            case 'laravel-development':
                $services[] = [
                    'name' => 'Laravel Web Application Development',
                    'slug' => 'laravel-web-app-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-lightning-charge',
                    'short_description' => 'Build powerful web applications with Laravel framework expertise.',
                    'description' => '<p>Harness the elegance and power of Laravel to create modern, secure web applications.</p>',
                    'features' => json_encode(['Custom Laravel Apps', 'Eloquent ORM', 'Blade Templates', 'Artisan CLI']),
                    'status' => 'active',
                    'order' => 1,
                ];
                $services[] = [
                    'name' => 'Laravel API Development',
                    'slug' => 'laravel-api-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-plug',
                    'short_description' => 'RESTful API development using Laravel for seamless integrations.',
                    'description' => '<p>Create robust RESTful APIs with Laravel to power your mobile apps and third-party integrations.</p>',
                    'features' => json_encode(['RESTful APIs', 'API Authentication', 'OAuth Integration', 'API Documentation']),
                    'status' => 'active',
                    'order' => 2,
                ];
                break;
                
            case 'wordpress-development':
                $services[] = [
                    'name' => 'Custom WordPress Development',
                    'slug' => 'custom-wordpress-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-wordpress',
                    'short_description' => 'Custom WordPress themes and plugins tailored to your brand.',
                    'description' => '<p>Get custom WordPress solutions including theme development, plugin customization, and full website builds.</p>',
                    'features' => json_encode(['Custom Themes', 'Plugin Development', 'WooCommerce Setup', 'WordPress Migration']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'seo-services':
                $services[] = [
                    'name' => 'Complete SEO Optimization',
                    'slug' => 'complete-seo-optimization',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-graph-up-arrow',
                    'short_description' => 'Boost your search rankings with comprehensive SEO strategies.',
                    'description' => '<p>Improve your online visibility with our complete SEO services including on-page, off-page, and technical SEO.</p>',
                    'features' => json_encode(['Keyword Research', 'On-Page SEO', 'Off-Page SEO', 'Technical SEO Audit']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'social-media-marketing':
                $services[] = [
                    'name' => 'Social Media Management',
                    'slug' => 'social-media-management',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-people',
                    'short_description' => 'Engage your audience across all social media platforms.',
                    'description' => '<p>Complete social media management services to build your brand and engage your target audience.</p>',
                    'features' => json_encode(['Content Creation', 'Community Management', 'Analytics & Reporting', 'Paid Social Campaigns']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'bulk-sms-services':
                $services[] = [
                    'name' => 'Bulk SMS Platform',
                    'slug' => 'bulk-sms-platform',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-chat-text',
                    'short_description' => 'Send thousands of SMS instantly with our bulk messaging platform.',
                    'description' => '<p>Reach your customers instantly with our reliable bulk SMS platform featuring high delivery rates.</p>',
                    'features' => json_encode(['Instant Delivery', 'High Success Rate', 'Contact Management', 'SMS Scheduling']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'promotional-sms':
                $services[] = [
                    'name' => 'Promotional SMS Campaigns',
                    'slug' => 'promotional-sms-campaigns',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-megaphone',
                    'short_description' => 'Promote your brand with targeted SMS marketing campaigns.',
                    'description' => '<p>Reach millions of customers with promotional SMS and boost your brand awareness.</p>',
                    'features' => json_encode(['Mass SMS Broadcasting', 'Targeted Marketing', 'Custom Templates', 'Campaign Analytics']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'transactional-sms':
                $services[] = [
                    'name' => 'Transactional SMS Gateway',
                    'slug' => 'transactional-sms-gateway',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-envelope-check',
                    'short_description' => 'Send automated transactional messages for business operations.',
                    'description' => '<p>Automate critical business communications with transactional SMS for orders, payments, and updates.</p>',
                    'features' => json_encode(['Order Confirmations', 'Payment Alerts', 'Shipping Updates', 'Account Notifications']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'otp-sms-services':
                $services[] = [
                    'name' => 'OTP Verification Service',
                    'slug' => 'otp-verification-service',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-shield-check',
                    'short_description' => 'Secure OTP verification for user authentication.',
                    'description' => '<p>Enhance security with instant OTP delivery for user registration, login, and transactions.</p>',
                    'features' => json_encode(['Instant OTP Delivery', 'High Success Rate', 'API Integration', 'Fraud Prevention']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'whatsapp-business-api':
                $services[] = [
                    'name' => 'WhatsApp Business API Setup',
                    'slug' => 'whatsapp-business-api-setup',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-whatsapp',
                    'short_description' => 'Get verified WhatsApp Business API for professional communication.',
                    'description' => '<p>Setup WhatsApp Business API to communicate with customers professionally at scale.</p>',
                    'features' => json_encode(['API Setup', 'Green Tick Verification', 'Chatbot Integration', 'Broadcast Messaging']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'blue-tick-verification':
                $services[] = [
                    'name' => 'WhatsApp Green Tick Verification',
                    'slug' => 'whatsapp-green-tick-verification',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-patch-check',
                    'short_description' => 'Get official WhatsApp verification badge for your business.',
                    'description' => '<p>Build trust with customers by getting the official WhatsApp green tick verification badge.</p>',
                    'features' => json_encode(['Verification Assistance', 'Business Profile Setup', 'Compliance Support', 'Fast Approval']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'bulk-whatsapp-messaging':
                $services[] = [
                    'name' => 'Bulk WhatsApp Messaging',
                    'slug' => 'bulk-whatsapp-messaging-service',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-send',
                    'short_description' => 'Send bulk WhatsApp messages to engage customers effectively.',
                    'description' => '<p>Reach customers on WhatsApp with personalized bulk messaging campaigns for higher engagement.</p>',
                    'features' => json_encode(['Personalized Messages', 'Media Sharing', 'Click Tracking', 'Delivery Reports']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'whatsapp-automation':
                $services[] = [
                    'name' => 'WhatsApp Automation Tools',
                    'slug' => 'whatsapp-automation-tools',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-robot',
                    'short_description' => 'Automate WhatsApp responses and customer interactions.',
                    'description' => '<p>Streamline customer communication with automated WhatsApp responses and workflows.</p>',
                    'features' => json_encode(['Auto Responses', 'Message Scheduling', 'Workflow Automation', 'Multi-agent Support']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            case 'chatbot-integration':
                $services[] = [
                    'name' => 'WhatsApp Chatbot Development',
                    'slug' => 'whatsapp-chatbot-development',
                    'category_id' => $category->id,
                    'icon_class' => 'bi bi-chat-heart',
                    'short_description' => 'AI-powered chatbots for WhatsApp customer support.',
                    'description' => '<p>Deploy intelligent chatbots on WhatsApp to provide 24/7 customer support and engagement.</p>',
                    'features' => json_encode(['AI-Powered Responses', 'Natural Language Processing', 'Custom Flows', 'Analytics Dashboard']),
                    'status' => 'active',
                    'order' => 1,
                ];
                break;
                
            default:
                // Generic service for other categories
                $services[] = [
                    'name' => $category->name . ' Services',
                    'slug' => $category->slug . '-services',
                    'category_id' => $category->id,
                    'icon_class' => $category->icon_class ?? 'bi bi-circle',
                    'short_description' => 'Professional ' . $category->name . ' solutions for your business.',
                    'description' => '<p>Get expert ' . $category->name . ' services to grow your business with cutting-edge solutions.</p>',
                    'features' => json_encode(['Professional Service', 'Expert Team', 'Quality Assurance', '24/7 Support']),
                    'status' => 'active',
                    'order' => 1,
                ];
        }
        
        return $services;
    }
}
