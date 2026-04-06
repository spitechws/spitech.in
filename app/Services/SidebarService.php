<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class SidebarService
{
    /**
     * Get menu items based on user permissions
     */
    public static function getMenuItems()
    {
        $user = Auth::user();
        
        if (!$user) {
            return [];
        }

        $menuItems = [
            [
                'title' => 'Dashboard',
                'icon' => 'bi-speedometer2',
                'route' => 'admin.dashboard',
                'permission' => 'view-dashboard',
                'active' => request()->routeIs('admin.dashboard'),
            ],
            [
                'title' => 'Visit Website',
                'icon' => 'bi-globe',
                'route' => 'home',
                'permission' => null,
                'active' => false,
                'target' => '_blank',
            ],
            [
                'title' => 'Website Module',
                'icon' => 'bi-window-desktop',
                'permission' => null,
                'children' => [
                    [
                        'title' => 'Home Sliders',
                        'route' => 'admin.sliders.index',
                        'permission' => ['view-sliders', 'create-sliders', 'edit-sliders', 'delete-sliders'],
                        'active' => request()->routeIs('admin.sliders.*'),
                    ],
                    [
                        'title' => 'Services',
                        'route' => 'admin.services.index',
                        'permission' => ['view-services', 'create-services', 'edit-services', 'delete-services'],
                        'active' => request()->routeIs('admin.services.*') || request()->routeIs('admin.service-categories.*'),
                    ],
                    [
                        'title' => 'Products',
                        'route' => 'admin.products.index',
                        'permission' => ['view-products', 'create-products', 'edit-products', 'delete-products'],
                        'active' => request()->routeIs('admin.products.*') || request()->routeIs('admin.product-categories.*'),
                    ],
                    [
                        'title' => 'Industries',
                        'route' => 'admin.industries.index',
                        'permission' => ['view-industries', 'create-industries', 'edit-industries', 'delete-industries'],
                        'active' => request()->routeIs('admin.industries.*'),
                    ],
                    [
                        'title' => 'Team Members',
                        'route' => 'admin.team-members.index',
                        'permission' => ['view-team-members', 'create-team-members', 'edit-team-members', 'delete-team-members'],
                        'active' => request()->routeIs('admin.team-members.*'),
                    ],
                    [
                        'title' => 'Tools We Use',
                        'route' => 'admin.tools.index',
                        'permission' => ['view-tools', 'create-tools', 'edit-tools', 'delete-tools'],
                        'active' => request()->routeIs('admin.tools.*'),
                    ],
                    [
                        'title' => 'Testimonials',
                        'route' => 'admin.testimonial.index',
                        'permission' => ['view-testimonials', 'create-testimonials', 'edit-testimonials', 'delete-testimonials'],
                        'active' => request()->routeIs('admin.testimonial.*'),
                    ],
                    [
                        'title' => 'Blog Posts',
                        'route' => 'admin.blog.index',
                        'permission' => ['view-blog-posts', 'create-blog-posts', 'edit-blog-posts', 'delete-blog-posts'],
                        'active' => request()->routeIs('admin.blog.*'),
                    ],
                    [
                        'title' => 'Partners & Portals',
                        'route' => 'admin.partners.index',
                        'permission' => ['view-partners', 'create-partners', 'edit-partners', 'delete-partners'],
                        'active' => request()->routeIs('admin.partners.*'),
                    ],
                    [
                        'title' => 'FAQs',
                        'route' => 'admin.faqs.index',
                        'permission' => ['view-faqs', 'create-faqs', 'edit-faqs', 'delete-faqs'],
                        'active' => request()->routeIs('admin.faqs.*'),
                    ],
                    [
                        'title' => 'Our Strength Stats',
                        'route' => 'admin.stats.index',
                        'permission' => ['view-stats', 'create-stats', 'edit-stats', 'delete-stats'],
                        'active' => request()->routeIs('admin.stats.*'),
                    ],
                    [
                        'title' => 'Contact',
                        'route' => 'admin.contact-messages.index',
                        'permission' => ['view-contact-messages', 'manage-contact-messages'],
                        'active' => request()->routeIs('admin.contact-messages.*'),
                    ],
                    [
                        'title' => 'Jobs & Careers',
                        'route' => 'admin.jobs.index',
                        'permission' => ['view-jobs', 'create-jobs', 'edit-jobs', 'delete-jobs', 'view-job-applications', 'manage-job-applications'],
                        'active' => request()->routeIs('admin.jobs.*') || request()->routeIs('admin.internships.*'),
                    ],
                ],
            ],
           
            [
                'title' => 'Administration',
                'icon' => 'bi-shield-lock',
                'permission' => null,
                'children' => [
                    [
                        'title' => 'Admin Users',
                        'route' => 'admin.users.index',
                        'permission' => ['view-users', 'create-users', 'edit-users', 'delete-users'],
                        'active' => request()->routeIs('admin.users.*'),
                    ],
                    [
                        'title' => 'Roles & Permissions',
                        'route' => 'admin.roles.index',
                        'permission' => ['view-roles', 'create-roles', 'edit-roles', 'delete-roles', 'manage-permissions'],
                        'active' => request()->routeIs('admin.roles.*'),
                    ],
                ],
            ],
            [
                'title' => 'Settings',
                'icon' => 'bi-sliders',
                'permission' => null,
                'children' => [
                    [
                        'title' => 'Website Settings',
                        'route' => 'admin.settings.index',
                        'permission' => ['view-settings', 'manage-settings'],
                        'active' => request()->routeIs('admin.settings.index'),
                    ],
                    [
                        'title' => 'Master Settings',
                        'route' => 'admin.master-settings.index',
                        'permission' => 'manage-settings',
                        'active' => request()->routeIs('admin.master-settings.*'),
                    ],
                    [
                        'title' => 'Login Activity',
                        'route' => 'admin.settings.login-activity.index',
                        'permission' => 'view-dashboard',
                        'active' => request()->routeIs('admin.settings.login-activity.*'),
                    ],
                ],
            ],
        ];

        // Filter menu items based on permissions
        return self::filterMenuItems($menuItems, $user);
    }

    /**
     * Filter menu items based on user permissions
     */
    private static function filterMenuItems($menuItems, $user)
    {
        $filtered = [];

        foreach ($menuItems as $item) {
            // If item has children, filter children first
            if (isset($item['children'])) {
                $filteredChildren = [];
                foreach ($item['children'] as $child) {
                    if (self::hasAnyPermission($user, $child['permission'] ?? null)) {
                        $filteredChildren[] = $child;
                    }
                }
                
                // Only add parent if it has at least one visible child
                if (count($filteredChildren) > 0) {
                    $item['children'] = $filteredChildren;
                    $filtered[] = $item;
                }
            } else {
                // Single menu item - check permission
                if (self::hasAnyPermission($user, $item['permission'] ?? null)) {
                    $filtered[] = $item;
                }
            }
        }

        return $filtered;
    }

    /**
     * Permission can be null (allow), string, or array of strings.
     * Returns true if user has ANY of the permissions.
     */
    private static function hasAnyPermission($user, $permission)
    {
        if (!$permission) {
            return true;
        }

        if (is_array($permission)) {
            foreach ($permission as $perm) {
                if ($user->hasPermission($perm)) {
                    return true;
                }
            }
            return false;
        }

        return $user->hasPermission($permission);
    }
}

