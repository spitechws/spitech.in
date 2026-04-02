<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductCategory;

class GenerateProductContent extends Command
{
    protected $signature = 'products:generate-content {--product= : Specific product slug}';
    protected $description = 'Generate SEO-friendly content for all products';

    public function handle()
    {
        $productSlug = $this->option('product');
        
        if ($productSlug) {
            // Generate for single product
            $product = Product::where('slug', $productSlug)->first();
            if ($product) {
                $this->generateContentForProduct($product);
                $this->info("✅ Content generated for: {$product->name}");
            }
        } else {
            // Generate for all products
            $products = Product::all();
            foreach ($products as $product) {
                $this->generateContentForProduct($product);
                $this->info("✅ Content generated for: {$product->name}");
            }
            $this->info("🎉 All products content generated successfully!");
        }
        
        return 0;
    }

    private function generateContentForProduct($product)
    {
        $productName = $product->name;
        $content = $this->generateSimpleContent($productName);
        
        $product->update([
            'description' => $content
        ]);
    }

    private function generateSimpleContent($productName)
    {
        return <<<HTML
<h1>Best {$productName}</h1>
<p>SpiTech presents advanced {$productName} designed for modern businesses in Bilaspur, Chhattisgarh and across India.</p>

<h2>What is {$productName}?</h2>
<p>{$productName} is a comprehensive software solution developed by SpiTech to streamline business operations, improve efficiency, and drive growth. Built with latest technology and user-friendly interface.</p>

<h3>Key Features</h3>
<ul>
<li><strong>User-Friendly Interface:</strong> Easy to use and navigate for all team members</li>
<li><strong>Advanced Reporting:</strong> Real-time analytics and detailed reports for better decision making</li>
<li><strong>Cloud-Based:</strong> Access your data anytime, anywhere from any device</li>
<li><strong>Secure & Reliable:</strong> Enterprise-grade security with data backup and recovery</li>
<li><strong>Customizable:</strong> Tailored to match your specific business requirements</li>
<li><strong>Integration Ready:</strong> Seamlessly integrates with existing systems and tools</li>
<li><strong>Mobile Friendly:</strong> Dedicated mobile app for on-the-go access</li>
<li><strong>24/7 Support:</strong> Round-the-clock technical assistance and training</li>
</ul>

<h3>Benefits of {$productName}</h3>
<ul>
<li>Increase operational efficiency by 60-70%</li>
<li>Reduce manual work and human errors</li>
<li>Real-time visibility into business operations</li>
<li>Better resource management and cost control</li>
<li>Improved team collaboration and productivity</li>
<li>Scalable solution that grows with your business</li>
<li>Compliance with industry standards and regulations</li>
</ul>

<h3>Who Can Use This Software?</h3>
<p>{$productName} is perfect for:</p>
<ul>
<li>Small and medium businesses (SMBs)</li>
<li>Large enterprises and corporations</li>
<li>Startups looking for scalable solutions</li>
<li>Government organizations</li>
<li>Educational institutions</li>
<li>Healthcare facilities</li>
<li>Retail and e-commerce businesses</li>
</ul>

<h3>Why Choose SpiTech for {$productName}?</h3>
<ul>
<li><strong>12+ Years Experience:</strong> Proven track record in software development</li>
<li><strong>Expert Team:</strong> Certified professionals with domain expertise</li>
<li><strong>Affordable Pricing:</strong> Best ROI with flexible payment plans</li>
<li><strong>On-Time Delivery:</strong> Quick implementation and deployment</li>
<li><strong>Local Support:</strong> Based in Bilaspur with pan-India presence</li>
<li><strong>Custom Development:</strong> Solutions tailored to your needs</li>
<li><strong>Training & Support:</strong> Comprehensive training and 24/7 support</li>
</ul>

<h3>Implementation Process</h3>
<ol>
<li><strong>Requirement Analysis:</strong> Understanding your business needs</li>
<li><strong>System Configuration:</strong> Setting up and customizing the software</li>
<li><strong>Data Migration:</strong> Safe transfer of existing data</li>
<li><strong>Testing:</strong> Rigorous quality checks</li>
<li><strong>Training:</strong> Hands-on training for your team</li>
<li><strong>Go-Live:</strong> Smooth deployment and launch</li>
<li><strong>Ongoing Support:</strong> Continuous maintenance and updates</li>
</ol>

<h3>Technical Specifications</h3>
<ul>
<li><strong>Platform:</strong> Web-based, Cloud-hosted</li>
<li><strong>Database:</strong> MySQL/PostgreSQL/MongoDB</li>
<li><strong>Technology:</strong> PHP/Laravel, React, Node.js</li>
<li><strong>Security:</strong> SSL encryption, role-based access</li>
<li><strong>Hosting:</strong> AWS/Azure/Google Cloud options</li>
<li><strong>Browser Support:</strong> Chrome, Firefox, Safari, Edge</li>
<li><strong>Mobile Apps:</strong> Android and iOS applications</li>
</ul>

<h3>Pricing & Packages</h3>
<p>We offer flexible pricing plans based on your requirements:</p>
<ul>
<li><strong>Basic Plan:</strong> Starting from ₹50,000 (for small businesses)</li>
<li><strong>Standard Plan:</strong> Starting from ₹1,00,000 (for growing businesses)</li>
<li><strong>Premium Plan:</strong> Starting from ₹2,00,000 (for enterprises)</li>
<li><strong>Custom Plan:</strong> Tailored solution with custom pricing</li>
</ul>
<p>All plans include installation, training, and 3 months free support.</p>

<h3>Frequently Asked Questions</h3>
<p><strong>Q: Is this software customizable for my business?</strong><br>
A: Yes! We offer complete customization to match your specific requirements.</p>

<p><strong>Q: Do you provide training?</strong><br>
A: Absolutely! We provide comprehensive training for your entire team.</p>

<p><strong>Q: What about data security?</strong><br>
A: We use enterprise-grade security with encryption and regular backups.</p>

<p><strong>Q: Can I access it from mobile?</strong><br>
A: Yes! Mobile apps available for both Android and iOS.</p>

<p><strong>Q: What is the implementation time?</strong><br>
A: Typically 2-6 weeks depending on customization requirements.</p>

<h3>Get Started Today</h3>
<p>Ready to transform your business with {$productName}? Contact SpiTech today for a free demo and consultation. Our experts will help you choose the right plan and ensure smooth implementation.</p>

<p><strong>Call us:</strong> +91 98765 43210<br>
<strong>Email:</strong> info@spitech.in<br>
<strong>Location:</strong> Bilaspur, Chhattisgarh</p>
HTML;
    }
}
