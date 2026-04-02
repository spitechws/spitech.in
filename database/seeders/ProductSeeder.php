<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // SpiTech ERP & CRM Software
        Product::create([
            'name' => 'SpiTech ERP & CRM Software',
            'slug' => 'spitech-erp-crm-software',
            'category_id' => 1,
            'image' => 'products/erp-crm.jpg',
            'short_description' => 'Complete ERP and CRM solution for modern businesses. Streamline operations, manage customers, and boost productivity.',
            'description' => '<p>SpiTech ERP & CRM Software is a comprehensive business management solution designed to streamline your operations and enhance customer relationships. Our integrated platform combines enterprise resource planning with customer relationship management to give you a complete view of your business.</p><h3>Key Benefits:</h3><ul><li>Centralized data management for all business operations</li><li>Real-time analytics and reporting</li><li>Improved customer satisfaction and retention</li><li>Automated workflows to reduce manual tasks</li><li>Scalable architecture that grows with your business</li></ul><p>Whether you\'re a small startup or an established enterprise, SpiTech ERP & CRM provides the tools you need to succeed in today\'s competitive market.</p>',
            'features' => [
                ['title' => 'Sales Management', 'description' => 'Track leads, manage opportunities, and close deals faster'],
                ['title' => 'Customer Support', 'description' => 'Provide exceptional support with ticketing system'],
                ['title' => 'Inventory Control', 'description' => 'Real-time inventory tracking and management'],
                ['title' => 'Financial Analytics', 'description' => 'Comprehensive financial reporting and insights'],
                ['title' => 'Team Collaboration', 'description' => 'Improve communication across departments'],
                ['title' => 'Mobile Access', 'description' => 'Access your data anytime, anywhere'],
            ],
            'icon_class' => 'bi bi-layers',
            'status' => 'active',
            'order' => 1,
        ]);

        // SpiTech Real Estate ERP
        Product::create([
            'name' => 'SpiTech Real Estate ERP Software',
            'slug' => 'spitech-real-estate-erp',
            'category_id' => 2,
            'image' => 'products/real-estate-erp.jpg',
            'short_description' => 'End-to-end real estate management software for property developers, brokers, and facility managers.',
            'description' => '<p>SpiTech Real Estate ERP Software is a specialized solution designed for real estate businesses of all sizes. From property management to sales and leasing, our software handles every aspect of your real estate operations.</p><h3>Core Features:</h3><ul><li>Property listing and management</li><li>Client and lead management</li><li>Contract and agreement tracking</li><li>Rent collection and financial management</li><li>Maintenance request handling</li><li>Document management system</li></ul><p>Maximize your property portfolio performance with our comprehensive real estate management platform.</p>',
            'features' => [
                ['title' => 'Property Management', 'description' => 'Manage multiple properties from one dashboard'],
                ['title' => 'Lead Tracking', 'description' => 'Capture and nurture property inquiries'],
                ['title' => 'Contract Management', 'description' => 'Digital contract creation and tracking'],
                ['title' => 'Rent Collection', 'description' => 'Automated rent collection and reminders'],
                ['title' => 'Maintenance Portal', 'description' => 'Handle maintenance requests efficiently'],
                ['title' => 'Financial Reports', 'description' => 'ROI analysis and financial insights'],
            ],
            'icon_class' => 'bi bi-buildings',
            'status' => 'active',
            'order' => 1,
        ]);

        // SpiTech Dal Mill ERP
        Product::create([
            'name' => 'SpiTech Dal Mill ERP Software',
            'slug' => 'spitech-dal-mill-erp',
            'category_id' => 3,
            'image' => 'products/dal-mill-erp.jpg',
            'short_description' => 'Specialized ERP for dal mill operations. Manage procurement, processing, inventory, and distribution efficiently.',
            'description' => '<p>SpiTech Dal Mill ERP Software is specifically designed for pulse processing units and dal mills. Our software helps you manage the entire production cycle from raw material procurement to finished goods distribution.</p><h3>Industry-Specific Features:</h3><ul><li>Raw material procurement and grading</li><li>Processing and production tracking</li><li>Quality control and testing</li><li>Packaging and labeling management</li><li>Inventory and warehouse management</li><li>Distribution and dispatch tracking</li></ul><p>Optimize your dal mill operations with our specialized ERP solution built for the pulses industry.</p>',
            'features' => [
                ['title' => 'Procurement Module', 'description' => 'Manage farmer purchases and quality grading'],
                ['title' => 'Production Tracking', 'description' => 'Monitor milling and processing operations'],
                ['title' => 'Quality Control', 'description' => 'Maintain quality standards and testing'],
                ['title' => 'Inventory Management', 'description' => 'Track raw material and finished goods'],
                ['title' => 'Order Processing', 'description' => 'Handle wholesale and retail orders'],
                ['title' => 'Dispatch Management', 'description' => 'Efficient delivery and logistics tracking'],
            ],
            'icon_class' => 'bi bi-grid-3x3-gap',
            'status' => 'active',
            'order' => 1,
        ]);

        // Brokerage Management Software
        Product::create([
            'name' => 'Brokerage Management Software',
            'slug' => 'brokerage-management-software',
            'category_id' => 4,
            'image' => 'products/brokerage-mgmt.jpg',
            'short_description' => 'Complete brokerage management solution for financial brokers. Manage clients, trades, and compliance seamlessly.',
            'description' => '<p>SpiTech Brokerage Management Software is a comprehensive platform designed for stock brokers, commodity brokers, and financial advisors. Our software simplifies client management, trade execution, and regulatory compliance.</p><h3>Trading Features:</h3><ul><li>Client onboarding and KYC management</li><li>Order management and execution</li><li>Portfolio tracking and reporting</li><li>Risk management and margin monitoring</li><li>Integration with exchanges</li><li>Compliance and audit trails</li></ul><p>Grow your brokerage business with our advanced trading and client management platform.</p>',
            'features' => [
                ['title' => 'Client Management', 'description' => 'Complete client profiles and KYC tracking'],
                ['title' => 'Order Management', 'description' => 'Fast and reliable trade execution'],
                ['title' => 'Portfolio Tracking', 'description' => 'Real-time portfolio valuation and reports'],
                ['title' => 'Risk Management', 'description' => 'Monitor exposure and margin requirements'],
                ['title' => 'Accounting Integration', 'description' => 'Automated ledger and reconciliation'],
                ['title' => 'Regulatory Compliance', 'description' => 'SEBI compliance and audit reports'],
            ],
            'icon_class' => 'bi bi-currency-exchange',
            'status' => 'active',
            'order' => 1,
        ]);

        // Cloud Hospital Management System
        Product::create([
            'name' => 'Cloud Hospital Management System (HMS)',
            'slug' => 'cloud-hospital-management-system',
            'category_id' => 5,
            'image' => 'products/hms.jpg',
            'short_description' => 'Cloud-based hospital management system for efficient healthcare delivery. Manage patients, doctors, and operations digitally.',
            'description' => '<p>SpiTech Cloud Hospital Management System (HMS) is a comprehensive healthcare solution that digitizes hospital operations from appointment scheduling to patient discharge. Our cloud-based platform ensures accessibility from anywhere while maintaining data security.</p><h3>Healthcare Modules:</h3><ul><li>Patient registration and EMR</li><li>Appointment scheduling and queue management</li><li>Doctor and staff scheduling</li><li>Pharmacy and inventory management</li><li>Laboratory information system</li><li>Billing and insurance claims</li></ul><p>Enhance patient care and operational efficiency with our modern hospital management platform.</p>',
            'features' => [
                ['title' => 'Electronic Medical Records', 'description' => 'Digital patient records and history'],
                ['title' => 'Appointment Management', 'description' => 'Online booking and scheduling'],
                ['title' => 'OPD Management', 'description' => 'Streamlined outpatient department workflow'],
                ['title' => 'IPD Management', 'description' => 'Inpatient care and bed management'],
                ['title' => 'Pharmacy Module', 'description' => 'Medicine inventory and dispensing'],
                ['title' => 'Lab Integration', 'description' => 'Laboratory tests and digital reports'],
            ],
            'icon_class' => 'bi bi-heart-pulse',
            'status' => 'active',
            'order' => 1,
        ]);

        // School ERP Software
        Product::create([
            'name' => 'School ERP Software (Cloud Based)',
            'slug' => 'school-erp-software',
            'category_id' => 6,
            'image' => 'products/school-erp.jpg',
            'short_description' => 'Cloud-based school management software for educational institutions. Automate administration, academics, and communication.',
            'description' => '<p>SpiTech School ERP Software is a complete school management solution that automates administrative tasks, enhances teaching-learning processes, and improves parent-school communication. Our cloud-based platform makes education management simple and efficient.</p><h3>Educational Features:</h3><ul><li>Student admission and registration</li><li>Attendance tracking and reports</li><li>Timetable and scheduling</li><li>Examination and grade management</li><li>Homework and assignment tracking</li><li>Parent-teacher communication portal</li></ul><p>Transform your educational institution with our modern school management platform designed for the digital age.</p>',
            'features' => [
                ['title' => 'Student Information System', 'description' => 'Complete student profiles and records'],
                ['title' => 'Attendance Management', 'description' => 'Automated attendance tracking and alerts'],
                ['title' => 'Exam & Grading', 'description' => 'Conduct exams and generate report cards'],
                ['title' => 'Fee Management', 'description' => 'Online fee collection and tracking'],
                ['title' => 'Transport Management', 'description' => 'Bus routing and vehicle tracking'],
                ['title' => 'Mobile App Access', 'description' => 'Parent and teacher mobile apps'],
            ],
            'icon_class' => 'bi bi-book',
            'status' => 'active',
            'order' => 1,
        ]);

        $this->command->info('✅ Products seeded successfully!');
        $this->command->info('📦 Created ' . Product::count() . ' products');
    }
}
