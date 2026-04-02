<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Services (ROOT) - This is just a container, not shown in menu
        
        // 1. Website Development (PARENT)
        $webDev = ServiceCategory::create([
            'name' => 'Website Development',
            'slug' => 'website-development',
            'icon_class' => 'bi bi-code-slash',
            'is_parent' => true,
            'order' => 1,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Professional web development services',
        ]);

        // Child categories of Website Development
        ServiceCategory::create(['name' => 'PHP', 'slug' => 'php-development', 'parent_id' => $webDev->id, 'icon_class' => 'bi bi-filetype-php', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Laravel', 'slug' => 'laravel-development', 'parent_id' => $webDev->id, 'icon_class' => 'bi bi-filetype-php', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'WordPress', 'slug' => 'wordpress-development', 'parent_id' => $webDev->id, 'icon_class' => 'bi bi-wordpress', 'is_parent' => false, 'order' => 3, 'status' => 'active']);
        ServiceCategory::create(['name' => 'React', 'slug' => 'react-development', 'parent_id' => $webDev->id, 'icon_class' => 'bi bi-filetype-jsx', 'is_parent' => false, 'order' => 4, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Python', 'slug' => 'python-development', 'parent_id' => $webDev->id, 'icon_class' => 'bi bi-filetype-py', 'is_parent' => false, 'order' => 5, 'status' => 'active']);

        // 2. Digital Marketing (PARENT)
        $digitalMarketing = ServiceCategory::create([
            'name' => 'Digital Marketing',
            'slug' => 'digital-marketing',
            'icon_class' => 'bi bi-bullseye',
            'is_parent' => true,
            'order' => 2,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Complete digital marketing solutions',
        ]);

        ServiceCategory::create(['name' => 'SEO', 'slug' => 'seo-services', 'parent_id' => $digitalMarketing->id, 'icon_class' => 'bi bi-search', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Social Media Marketing', 'slug' => 'social-media-marketing', 'parent_id' => $digitalMarketing->id, 'icon_class' => 'bi bi-share', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Google Ads', 'slug' => 'google-ads', 'parent_id' => $digitalMarketing->id, 'icon_class' => 'bi bi-google', 'is_parent' => false, 'order' => 3, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Lead Generation', 'slug' => 'lead-generation', 'parent_id' => $digitalMarketing->id, 'icon_class' => 'bi bi-funnel', 'is_parent' => false, 'order' => 4, 'status' => 'active']);

        // 3. Design & Development (PARENT)
        $designDev = ServiceCategory::create([
            'name' => 'Design & Development',
            'slug' => 'design-development',
            'icon_class' => 'bi bi-palette',
            'is_parent' => true,
            'order' => 3,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Creative design and development services',
        ]);

        ServiceCategory::create(['name' => 'Web Development', 'slug' => 'web-design-dev', 'parent_id' => $designDev->id, 'icon_class' => 'bi bi-laptop', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'App Development', 'slug' => 'app-design-dev', 'parent_id' => $designDev->id, 'icon_class' => 'bi bi-phone', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'UI/UX Design', 'slug' => 'ui-ux-design', 'parent_id' => $designDev->id, 'icon_class' => 'bi bi-brush', 'is_parent' => false, 'order' => 3, 'status' => 'active']);

        // 4. Graphic Design & Branding (PARENT)
        $graphicDesign = ServiceCategory::create([
            'name' => 'Graphic Design & Branding',
            'slug' => 'graphic-design-branding',
            'icon_class' => 'bi bi-pen',
            'is_parent' => true,
            'order' => 4,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Professional graphic design and branding',
        ]);

        ServiceCategory::create(['name' => 'Logo Design', 'slug' => 'logo-design', 'parent_id' => $graphicDesign->id, 'icon_class' => 'bi bi-bezier2', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Social Media Design', 'slug' => 'social-media-design', 'parent_id' => $graphicDesign->id, 'icon_class' => 'bi bi-instagram', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Banner Design', 'slug' => 'banner-design', 'parent_id' => $graphicDesign->id, 'icon_class' => 'bi bi-image', 'is_parent' => false, 'order' => 3, 'status' => 'active']);

        // 5. E-Commerce Solutions (PARENT)
        $ecommerce = ServiceCategory::create([
            'name' => 'E-Commerce Solutions',
            'slug' => 'ecommerce-solutions',
            'icon_class' => 'bi bi-cart',
            'is_parent' => true,
            'order' => 5,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Complete ecommerce solutions',
        ]);

        ServiceCategory::create(['name' => 'Shopify', 'slug' => 'shopify-development', 'parent_id' => $ecommerce->id, 'icon_class' => 'bi bi-shop', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Magento', 'slug' => 'magento-development', 'parent_id' => $ecommerce->id, 'icon_class' => 'bi bi-box', 'is_parent' => false, 'order' => 2, 'status' => 'active']);

        // 6. IT Support (PARENT)
        $itSupport = ServiceCategory::create([
            'name' => 'IT Support',
            'slug' => 'it-support',
            'icon_class' => 'bi bi-headset',
            'is_parent' => true,
            'order' => 6,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Professional IT support services',
        ]);

        ServiceCategory::create(['name' => 'Maintenance', 'slug' => 'it-maintenance', 'parent_id' => $itSupport->id, 'icon_class' => 'bi bi-tools', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Hosting', 'slug' => 'hosting-services', 'parent_id' => $itSupport->id, 'icon_class' => 'bi bi-hdd-stack', 'is_parent' => false, 'order' => 2, 'status' => 'active']);

        // 7. Startup Solutions (PARENT)
        $startupSolutions = ServiceCategory::create([
            'name' => 'Startup Solutions',
            'slug' => 'startup-solutions',
            'icon_class' => 'bi bi-rocket-takeoff',
            'is_parent' => true,
            'order' => 7,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Complete solutions for startups',
        ]);

        ServiceCategory::create(['name' => 'Startup Setup', 'slug' => 'startup-setup', 'parent_id' => $startupSolutions->id, 'icon_class' => 'bi bi-building', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'CRM / ERP', 'slug' => 'crm-erp', 'parent_id' => $startupSolutions->id, 'icon_class' => 'bi bi-database', 'is_parent' => false, 'order' => 2, 'status' => 'active']);

        // 8. Bulk SMS Services (PARENT) ⭐
        $bulkSms = ServiceCategory::create([
            'name' => 'Bulk SMS Services',
            'slug' => 'bulk-sms-services',
            'icon_class' => 'bi bi-sms',
            'is_parent' => true,
            'order' => 8,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Professional bulk SMS solutions for business communication',
        ]);

        ServiceCategory::create(['name' => 'Promotional SMS', 'slug' => 'promotional-sms', 'parent_id' => $bulkSms->id, 'icon_class' => 'bi bi-megaphone', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Transactional SMS', 'slug' => 'transactional-sms', 'parent_id' => $bulkSms->id, 'icon_class' => 'bi bi-envelope-check', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'OTP SMS Services', 'slug' => 'otp-sms-services', 'parent_id' => $bulkSms->id, 'icon_class' => 'bi bi-shield-check', 'is_parent' => false, 'order' => 3, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Bulk SMS Marketing', 'slug' => 'bulk-sms-marketing', 'parent_id' => $bulkSms->id, 'icon_class' => 'bi bi-bullhorn', 'is_parent' => false, 'order' => 4, 'status' => 'active']);

        // 9. WhatsApp Business Solutions (PARENT) 💬
        $whatsappBusiness = ServiceCategory::create([
            'name' => 'WhatsApp Business Solutions',
            'slug' => 'whatsapp-business-solutions',
            'icon_class' => 'bi bi-whatsapp',
            'is_parent' => true,
            'order' => 9,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Complete WhatsApp business solutions for customer engagement',
        ]);

        ServiceCategory::create(['name' => 'WhatsApp Business API', 'slug' => 'whatsapp-business-api', 'parent_id' => $whatsappBusiness->id, 'icon_class' => 'bi bi-whatsapp', 'is_parent' => false, 'order' => 1, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Blue Tick Verification', 'slug' => 'blue-tick-verification', 'parent_id' => $whatsappBusiness->id, 'icon_class' => 'bi bi-patch-check', 'is_parent' => false, 'order' => 2, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Bulk WhatsApp Messaging', 'slug' => 'bulk-whatsapp-messaging', 'parent_id' => $whatsappBusiness->id, 'icon_class' => 'bi bi-send', 'is_parent' => false, 'order' => 3, 'status' => 'active']);
        ServiceCategory::create(['name' => 'WhatsApp Automation', 'slug' => 'whatsapp-automation', 'parent_id' => $whatsappBusiness->id, 'icon_class' => 'bi bi-robot', 'is_parent' => false, 'order' => 4, 'status' => 'active']);
        ServiceCategory::create(['name' => 'Chatbot Integration', 'slug' => 'chatbot-integration', 'parent_id' => $whatsappBusiness->id, 'icon_class' => 'bi bi-chat-heart', 'is_parent' => false, 'order' => 5, 'status' => 'active']);

        $this->command->info('✅ Service Categories seeded successfully!');
        $this->command->info('📊 Created ' . ServiceCategory::count() . ' categories');
    }
}
