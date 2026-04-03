<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Service;

class GenerateServiceContent extends Command
{
    protected $signature = 'services:generate-content {--service= : Specific service slug}';
    protected $description = 'Generate SEO-friendly content for all services';

    public function handle()
    {
        $serviceSlug = $this->option('service');
        
        if ($serviceSlug) {
            $service = Service::where('slug', $serviceSlug)->first();
            if ($service) {
                $this->generateContentForService($service);
                $this->info("✅ Content generated for: {$service->name}");
            } else {
                $this->error("Service not found: {$serviceSlug}");
            }
        } else {
            $services = Service::all();
            foreach ($services as $service) {
                $this->generateContentForService($service);
                $this->info("✅ Content generated for: {$service->name}");
            }
            $this->info("🎉 All services content generated successfully!");
        }
        
        return 0;
    }

    private function generateContentForService($service)
    {
        $serviceName = $service->name;
        $parentName = $service->category ? $service->category->name : 'Web Services';
        
        // Remove common suffixes for cleaner name
        $cleanName = str_replace(['Services', 'Development', 'Solutions'], '', $serviceName);
        $cleanName = trim($cleanName);
        
        $content = $this->generateSimpleContent($serviceName, $parentName, $cleanName);
        
        $service->update([
            'description' => $content
        ]);
    }

    private function generateSimpleContent($serviceName, $parentName, $cleanName)
    {
        return <<<HTML
<h1>Best {$serviceName} in Bilaspur</h1>
<p>Spitech Web Services provides expert {$serviceName} in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>

<h2>What is {$serviceName}?</h2>
<p>{$serviceName} helps businesses grow by providing professional solutions tailored to your needs. Whether you're a startup or established business, we have the right solution for you.</p>

<h3>Why Choose Our {$serviceName}?</h3>
<ul>
<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>
<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>
<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>
<li><strong>Quality Work:</strong> Latest technologies and best practices</li>
<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>
</ul>

<h2>Our {$serviceName} Include</h2>
<ul>
<li>Custom solutions as per your requirements</li>
<li>Latest technology and modern approach</li>
<li>Mobile-friendly and responsive design</li>
<li>SEO optimized for better visibility</li>
<li>Secure and reliable systems</li>
<li>Easy to use and maintain</li>
<li>Scalable for future growth</li>
<li>Cost-effective packages</li>
</ul>

<h2>Benefits You Get</h2>
<ul>
<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>
<li><strong>Professional Look:</strong> Modern and attractive design</li>
<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>
<li><strong>SEO Ready:</strong> Google-friendly structure</li>
<li><strong>Secure System:</strong> Protection from threats</li>
<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>
</ul>

<h2>Industries We Serve</h2>
<ul>
<li><strong>Real Estate:</strong> Property management solutions</li>
<li><strong>Education:</strong> School and college management</li>
<li><strong>Healthcare:</strong> Hospital and clinic systems</li>
<li><strong>Retail:</strong> E-commerce and online stores</li>
<li><strong>Startups:</strong> Business automation tools</li>
<li><strong>Manufacturing:</strong> Production tracking systems</li>
</ul>

<h2>How We Work</h2>
<ol>
<li><strong>Understand Requirements:</strong> We discuss your needs</li>
<li><strong>Planning:</strong> Create detailed project plan</li>
<li><strong>Design:</strong> Show you how it will look</li>
<li><strong>Development:</strong> Build with regular updates</li>
<li><strong>Testing:</strong> Check everything works perfectly</li>
<li><strong>Delivery:</strong> Deploy and provide training</li>
</ol>

<h2>Frequently Asked Questions</h2>

<p><strong>Q: How much does {$serviceName} cost in Bilaspur?</strong><br>
A: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>

<p><strong>Q: What is the delivery time?</strong><br>
A: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>

<p><strong>Q: Do you provide support after delivery?</strong><br>
A: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>

<p><strong>Q: Can you work on my existing project?</strong><br>
A: Absolutely! We can improve, modify, or add features to your existing systems.</p>

<p><strong>Q: Will I get ownership rights?</strong><br>
A: Yes! You get complete ownership including source code and all rights after final payment.</p>

<h2>Get Free Consultation</h2>
<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We're here to help your business grow with the latest technology solutions.</p>

<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>
<strong>Email:</strong> info@spitech.in<br>
<strong>Location:</strong> Bilaspur, Chhattisgarh</p>
HTML;
    }
}
