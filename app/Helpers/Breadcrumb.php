<?php

namespace App\Helpers;

class Breadcrumb
{
    /**
     * Generate breadcrumb data for different pages
     * 
     * @param string $page Page identifier
     * @return array Breadcrumb items with label and route
     */
    public static function generate($page, $data = [])
    {
        $breadcrumbs = [];
        
        switch ($page) {
            // Services related
            case 'services':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Services', 'route' => null]
                ];
                break;
                
            case 'service-details':
                $serviceName = $data['service_name'] ?? 'Service Details';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Services', 'route' => 'services.index'],
                    ['label' => $serviceName, 'route' => null]
                ];
                break;
                
            // Products related
            case 'products':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Products', 'route' => null]
                ];
                break;
                
            case 'product-details':
                $productName = $data['product_name'] ?? 'Product Details';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Products', 'route' => 'products.index'],
                    ['label' => $productName, 'route' => null]
                ];
                break;
                
            // Careers related
            case 'careers':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => null]
                ];
                break;
                
            case 'current-openings':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => 'careers'],
                    ['label' => 'Current Openings', 'route' => null]
                ];
                break;
                
            case 'job-details':
                $jobTitle = $data['job_title'] ?? 'Job Details';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => 'careers'],
                    ['label' => 'Current Openings', 'route' => 'current-openings'],
                    ['label' => $jobTitle, 'route' => null]
                ];
                break;
                
            case 'apply-job':
                $jobTitle = $data['job_title'] ?? 'Apply Job';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => 'careers'],
                    ['label' => 'Current Openings', 'route' => 'current-openings'],
                    ['label' => $jobTitle, 'route' => null],
                    ['label' => 'Apply', 'route' => null]
                ];
                break;
                
            case 'internship-programs':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => 'careers'],
                    ['label' => 'Internship Programs', 'route' => null]
                ];
                break;
                
            case 'submit-resume':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Careers', 'route' => 'careers'],
                    ['label' => 'Submit Resume', 'route' => null]
                ];
                break;
                
            // About Us related
            case 'about-us':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => null]
                ];
                break;
                
            case 'our-team':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Our Team', 'route' => null]
                ];
                break;
                
            case 'csr-activities':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'CSR Activities', 'route' => null]
                ];
                break;
                
            case 'diversity-inclusion':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Diversity & Inclusion', 'route' => null]
                ];
                break;
                
            case 'life-at-spitech':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Life at SpiTech', 'route' => null]
                ];
                break;
                
            case 'team-events':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Team Events', 'route' => null]
                ];
                break;
                
            case 'work-environment':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Work Environment', 'route' => null]
                ];
                break;
                
            case 'learning-development':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'About Us', 'route' => 'about-us'],
                    ['label' => 'Learning & Development', 'route' => null]
                ];
                break;
                
            // Contact
            case 'contact':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Contact Us', 'route' => null]
                ];
                break;
                
            // Blog/Resources
            case 'blog':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Blog', 'route' => null]
                ];
                break;
                
            case 'blog-details':
                $blogTitle = $data['blog_title'] ?? 'Blog Details';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Blog', 'route' => 'blog'],
                    ['label' => $blogTitle, 'route' => null]
                ];
                break;
                
            case 'resources':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Resources', 'route' => null]
                ];
                break;
                
            case 'news':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'News', 'route' => null]
                ];
                break;
                
            case 'case-studies':
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Case Studies', 'route' => null]
                ];
                break;
                
            // Industry
            case 'industry-details':
                $industryName = $data['industry_name'] ?? 'Industry Details';
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => 'Industries', 'route' => 'industries.index'],
                    ['label' => $industryName, 'route' => null]
                ];
                break;
                
            default:
                // Default breadcrumb - just Home and current page
                $pageTitle = $data['page_title'] ?? ucfirst(str_replace('-', ' ', $page));
                $breadcrumbs = [
                    ['label' => 'Home', 'route' => 'home'],
                    ['label' => $pageTitle, 'route' => null]
                ];
        }
        
        return $breadcrumbs;
    }
    
    /**
     * Render breadcrumb HTML
     * 
     * @param array $items Breadcrumb items
     * @return string HTML string
     */
    public static function render($items)
    {
        $html = '<div class="breadcumb-wrapper" data-bg-src="assets/img/bg/breadcumb-bg.png">';
        $html .= '<div class="container z-index-common">';
        $html .= '<div class="breadcumb-content">';
        $html .= '<div class="breadcumb-menu-wrap justify-content-center d-flex">';
        $html .= '<div class="breadcumb-menu">';
        
        foreach ($items as $index => $item) {
            if ($item['route'] !== null) {
                $html .= '<span><a href="' . route($item['route']) . '">' . e($item['label']) . '</a></span>';
            } else {
                $html .= '<span>' . e($item['label']) . '</span>';
            }
            
            // Add separator if not last item
            if ($index < count($items) - 1) {
                // Separator is handled by CSS in original design
            }
        }
        
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
}
