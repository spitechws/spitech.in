<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'module' => 'dashboard', 'description' => 'Access to view dashboard'],
            
            // Sliders
            ['name' => 'View Sliders', 'slug' => 'view-sliders', 'module' => 'sliders', 'description' => 'View sliders list'],
            ['name' => 'Create Sliders', 'slug' => 'create-sliders', 'module' => 'sliders', 'description' => 'Create new sliders'],
            ['name' => 'Edit Sliders', 'slug' => 'edit-sliders', 'module' => 'sliders', 'description' => 'Edit existing sliders'],
            ['name' => 'Delete Sliders', 'slug' => 'delete-sliders', 'module' => 'sliders', 'description' => 'Delete sliders'],
            
            // Services
            ['name' => 'View Services', 'slug' => 'view-services', 'module' => 'services', 'description' => 'View services list'],
            ['name' => 'Create Services', 'slug' => 'create-services', 'module' => 'services', 'description' => 'Create new services'],
            ['name' => 'Edit Services', 'slug' => 'edit-services', 'module' => 'services', 'description' => 'Edit existing services'],
            ['name' => 'Delete Services', 'slug' => 'delete-services', 'module' => 'services', 'description' => 'Delete services'],
            
            // Partners
            ['name' => 'View Partners', 'slug' => 'view-partners', 'module' => 'partners', 'description' => 'View partners list'],
            ['name' => 'Create Partners', 'slug' => 'create-partners', 'module' => 'partners', 'description' => 'Create new partners'],
            ['name' => 'Edit Partners', 'slug' => 'edit-partners', 'module' => 'partners', 'description' => 'Edit existing partners'],
            ['name' => 'Delete Partners', 'slug' => 'delete-partners', 'module' => 'partners', 'description' => 'Delete partners'],
            
            // Blog Posts
            ['name' => 'View Blog Posts', 'slug' => 'view-blog-posts', 'module' => 'blog', 'description' => 'View blog posts list'],
            ['name' => 'Create Blog Posts', 'slug' => 'create-blog-posts', 'module' => 'blog', 'description' => 'Create new blog posts'],
            ['name' => 'Edit Blog Posts', 'slug' => 'edit-blog-posts', 'module' => 'blog', 'description' => 'Edit existing blog posts'],
            ['name' => 'Delete Blog Posts', 'slug' => 'delete-blog-posts', 'module' => 'blog', 'description' => 'Delete blog posts'],
            
            // Industries
            ['name' => 'View Industries', 'slug' => 'view-industries', 'module' => 'industries', 'description' => 'View industries list'],
            ['name' => 'Create Industries', 'slug' => 'create-industries', 'module' => 'industries', 'description' => 'Create new industries'],
            ['name' => 'Edit Industries', 'slug' => 'edit-industries', 'module' => 'industries', 'description' => 'Edit existing industries'],
            ['name' => 'Delete Industries', 'slug' => 'delete-industries', 'module' => 'industries', 'description' => 'Delete industries'],
            ['name' => 'Delete Blog Posts', 'slug' => 'delete-blog-posts', 'module' => 'blog', 'description' => 'Delete blog posts'],
            
            // FAQs
            ['name' => 'View FAQs', 'slug' => 'view-faqs', 'module' => 'faqs', 'description' => 'View FAQs list'],
            ['name' => 'Create FAQs', 'slug' => 'create-faqs', 'module' => 'faqs', 'description' => 'Create new FAQs'],
            ['name' => 'Edit FAQs', 'slug' => 'edit-faqs', 'module' => 'faqs', 'description' => 'Edit existing FAQs'],
            ['name' => 'Delete FAQs', 'slug' => 'delete-faqs', 'module' => 'faqs', 'description' => 'Delete FAQs'],
            
            // Testimonials
            ['name' => 'View Testimonials', 'slug' => 'view-testimonials', 'module' => 'testimonials', 'description' => 'View testimonials list'],
            ['name' => 'Create Testimonials', 'slug' => 'create-testimonials', 'module' => 'testimonials', 'description' => 'Create new testimonials'],
            ['name' => 'Edit Testimonials', 'slug' => 'edit-testimonials', 'module' => 'testimonials', 'description' => 'Edit existing testimonials'],
            ['name' => 'Delete Testimonials', 'slug' => 'delete-testimonials', 'module' => 'testimonials', 'description' => 'Delete testimonials'],
            
            // Contact Messages
            ['name' => 'View Contact Messages', 'slug' => 'view-contact-messages', 'module' => 'contact-messages', 'description' => 'View contact messages'],
            ['name' => 'Manage Contact Messages', 'slug' => 'manage-contact-messages', 'module' => 'contact-messages', 'description' => 'Manage contact messages (mark as read, delete)'],
            
            // Service Enquiries
            ['name' => 'View Service Enquiries', 'slug' => 'view-service-enquiries', 'module' => 'service-enquiries', 'description' => 'View service enquiries'],
            ['name' => 'Manage Service Enquiries', 'slug' => 'manage-service-enquiries', 'module' => 'service-enquiries', 'description' => 'Manage service enquiries (mark as read, delete)'],
            
            // Settings
            ['name' => 'View Settings', 'slug' => 'view-settings', 'module' => 'settings', 'description' => 'View settings'],
            ['name' => 'Manage Settings', 'slug' => 'manage-settings', 'module' => 'settings', 'description' => 'Manage website settings'],
            
            // Users
            ['name' => 'View Users', 'slug' => 'view-users', 'module' => 'users', 'description' => 'View users list'],
            ['name' => 'Create Users', 'slug' => 'create-users', 'module' => 'users', 'description' => 'Create new users'],
            ['name' => 'Edit Users', 'slug' => 'edit-users', 'module' => 'users', 'description' => 'Edit existing users'],
            ['name' => 'Delete Users', 'slug' => 'delete-users', 'module' => 'users', 'description' => 'Delete users'],
            
            // Roles & Permissions
            ['name' => 'View Roles', 'slug' => 'view-roles', 'module' => 'roles', 'description' => 'View roles list'],
            ['name' => 'Create Roles', 'slug' => 'create-roles', 'module' => 'roles', 'description' => 'Create new roles'],
            ['name' => 'Edit Roles', 'slug' => 'edit-roles', 'module' => 'roles', 'description' => 'Edit existing roles'],
            ['name' => 'Delete Roles', 'slug' => 'delete-roles', 'module' => 'roles', 'description' => 'Delete roles'],
            ['name' => 'Manage Permissions', 'slug' => 'manage-permissions', 'module' => 'roles', 'description' => 'Manage role permissions'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
