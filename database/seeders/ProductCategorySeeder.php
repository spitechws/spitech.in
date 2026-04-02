<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        // ERP & CRM Software (PARENT)
        $erpCrm = ProductCategory::create([
            'name' => 'ERP & CRM Software',
            'slug' => 'erp-crm-software',
            'icon_class' => 'bi bi-building',
            'is_parent' => true,
            'order' => 1,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Complete ERP and CRM solutions for businesses',
        ]);

        ProductCategory::create([
            'name' => 'SpiTech ERP & CRM Software',
            'slug' => 'spitech-erp-crm-software',
            'parent_id' => $erpCrm->id,
            'icon_class' => 'bi bi-layers',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        // Real Estate Solutions (PARENT)
        $realEstate = ProductCategory::create([
            'name' => 'Real Estate Solutions',
            'slug' => 'real-estate-solutions',
            'icon_class' => 'bi bi-house-door',
            'is_parent' => true,
            'order' => 2,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Real estate management software solutions',
        ]);

        ProductCategory::create([
            'name' => 'SpiTech Real Estate ERP Software',
            'slug' => 'spitech-real-estate-erp',
            'parent_id' => $realEstate->id,
            'icon_class' => 'bi bi-buildings',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        // Industry Specific ERP (PARENT)
        $industryErp = ProductCategory::create([
            'name' => 'Industry Specific ERP',
            'slug' => 'industry-specific-erp',
            'icon_class' => 'bi bi-factory',
            'is_parent' => true,
            'order' => 3,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Specialized ERP solutions for specific industries',
        ]);

        ProductCategory::create([
            'name' => 'SpiTech Dal Mill ERP Software',
            'slug' => 'spitech-dal-mill-erp',
            'parent_id' => $industryErp->id,
            'icon_class' => 'bi bi-grid-3x3-gap',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        // Business Management (PARENT)
        $businessMgmt = ProductCategory::create([
            'name' => 'Business Management',
            'slug' => 'business-management',
            'icon_class' => 'bi bi-briefcase',
            'is_parent' => true,
            'order' => 4,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Business management and brokerage solutions',
        ]);

        ProductCategory::create([
            'name' => 'Brokerage Management Software',
            'slug' => 'brokerage-management-software',
            'parent_id' => $businessMgmt->id,
            'icon_class' => 'bi bi-currency-exchange',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        // Healthcare Solutions (PARENT)
        $healthcare = ProductCategory::create([
            'name' => 'Healthcare Solutions',
            'slug' => 'healthcare-solutions',
            'icon_class' => 'bi bi-hospital',
            'is_parent' => true,
            'order' => 5,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'Hospital and healthcare management systems',
        ]);

        ProductCategory::create([
            'name' => 'Cloud Hospital Management System (HMS)',
            'slug' => 'cloud-hospital-management-system',
            'parent_id' => $healthcare->id,
            'icon_class' => 'bi bi-heart-pulse',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        // Education Solutions (PARENT)
        $education = ProductCategory::create([
            'name' => 'Education Solutions',
            'slug' => 'education-solutions',
            'icon_class' => 'bi bi-mortarboard',
            'is_parent' => true,
            'order' => 6,
            'show_in_menu' => true,
            'status' => 'active',
            'description' => 'School and educational institution management',
        ]);

        ProductCategory::create([
            'name' => 'School ERP Software (Cloud Based)',
            'slug' => 'school-erp-software',
            'parent_id' => $education->id,
            'icon_class' => 'bi bi-book',
            'is_parent' => false,
            'order' => 1,
            'status' => 'active',
        ]);

        $this->command->info('✅ Product Categories seeded successfully!');
        $this->command->info('📊 Created ' . ProductCategory::count() . ' categories');
    }
}
