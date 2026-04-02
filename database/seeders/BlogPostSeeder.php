<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Top 10 Web Development Trends in 2025',
                'slug' => 'top-10-web-development-trends-2025',
                'short_description' => 'Discover the latest web development trends that are shaping the future of technology and how businesses can leverage them for success.',
                'content' => '<p>Web development is constantly evolving, and staying ahead of the curve is essential for success. In 2025, we\'re seeing exciting advancements in AI integration, progressive web apps, and modern frameworks.</p>
                
                <h3>1. AI-Powered Development</h3>
                <p>Artificial Intelligence is revolutionizing how we build websites. From automated code generation to intelligent testing, AI tools are making development faster and more efficient.</p>
                
                <h3>2. Progressive Web Apps (PWAs)</h3>
                <p>PWAs continue to gain traction, offering app-like experiences directly in the browser. They provide offline functionality, push notifications, and seamless user experiences.</p>
                
                <h3>3. Modern JavaScript Frameworks</h3>
                <p>React, Vue, and Angular are evolving with better performance optimizations. Server Components and Islands Architecture are changing how we think about rendering.</p>
                
                <blockquote>The future of web development is not just about writing code—it\'s about creating intelligent, responsive, and user-centric experiences.</blockquote>
                
                <p>At SpiTech, we stay at the forefront of these trends to deliver cutting-edge solutions to our clients. Whether you need a simple website or a complex web application, our team has the expertise to bring your vision to life.</p>',
                'author_name' => 'Admin',
                'category' => 'Web Development',
                'tags' => ['web development', 'trends', 'technology', 'AI', 'PWA'],
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'order' => 1,
                'view_count' => 245,
            ],
            [
                'title' => 'How to Boost Your SEO with Content Marketing',
                'slug' => 'boost-seo-content-marketing-guide',
                'short_description' => 'Learn proven content marketing strategies to improve your search engine rankings and drive organic traffic to your website.',
                'content' => '<p>Search Engine Optimization (SEO) and content marketing go hand in hand. Creating high-quality, valuable content is one of the most effective ways to improve your search rankings and attract organic traffic.</p>
                
                <h3>Understanding SEO Fundamentals</h3>
                <p>SEO isn\'t just about keywords anymore. Google\'s algorithms now prioritize user experience, content quality, and E-A-T (Expertise, Authoritativeness, Trustworthiness).</p>
                
                <h3>Content Types That Rank Well</h3>
                <ul>
                    <li><strong>How-to Guides:</strong> Step-by-step tutorials that solve specific problems</li>
                    <li><strong>List Posts:</strong> Curated lists of tips, tools, or resources</li>
                    <li><strong>Case Studies:</strong> Real-world examples demonstrating results</li>
                    <li><strong>Industry Insights:</strong> Original research and data-driven content</li>
                </ul>
                
                <blockquote>Content is fire, but SEO is gasoline. Together, they create an unstoppable force that drives sustainable growth.</blockquote>
                
                <h3>Best Practices for 2025</h3>
                <p>Focus on creating comprehensive, well-researched content that provides genuine value. Use schema markup, optimize for voice search, and ensure your content is mobile-friendly.</p>
                
                <p>Our digital marketing experts at SpiTech can help you develop a content strategy that boosts your SEO and drives measurable results.</p>',
                'author_name' => 'Admin',
                'category' => 'Digital Marketing',
                'tags' => ['SEO', 'content marketing', 'digital marketing', 'traffic'],
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'order' => 2,
                'view_count' => 189,
            ],
            [
                'title' => 'Mobile App Development: Native vs Cross-Platform',
                'slug' => 'mobile-app-native-vs-cross-platform',
                'short_description' => 'Confused between native and cross-platform app development? This comprehensive guide will help you make the right choice for your business.',
                'content' => '<p>Choosing the right approach for mobile app development is crucial for your project\'s success. The debate between native and cross-platform development continues to evolve in 2025.</p>
                
                <h3>Native App Development</h3>
                <p>Native apps are built specifically for one platform (iOS or Android) using platform-specific languages like Swift or Kotlin.</p>
                
                <div class="pros-cons">
                    <h4>Advantages:</h4>
                    <ul>
                        <li>Better performance and speed</li>
                        <li>Full access to device features</li>
                        <li>Superior user experience</li>
                        <li>Better security</li>
                    </ul>
                </div>
                
                <h3>Cross-Platform Development</h3>
                <p>Cross-platform frameworks like React Native and Flutter allow you to write code once and deploy to both iOS and Android.</p>
                
                <div class="pros-cons">
                    <h4>Advantages:</h4>
                    <ul>
                        <li>Faster development time</li>
                        <li>Lower cost</li>
                        <li>Code reusability</li>
                        <li>Easier maintenance</li>
                    </ul>
                </div>
                
                <blockquote>The best choice depends on your specific needs, budget, and target audience. There\'s no one-size-fits-all answer.</blockquote>
                
                <p>At SpiTech, we have expertise in both approaches and can guide you toward the solution that best fits your requirements and goals.</p>',
                'author_name' => 'Admin',
                'category' => 'Mobile Apps',
                'tags' => ['mobile apps', 'native apps', 'cross-platform', 'React Native', 'Flutter'],
                'is_published' => true,
                'published_at' => now()->subDays(15),
                'order' => 3,
                'view_count' => 312,
            ],
            [
                'title' => 'E-commerce Best Practices for 2025',
                'slug' => 'ecommerce-best-practices-2025',
                'short_description' => 'Maximize your online sales with these proven e-commerce strategies. From UX optimization to conversion rate improvement tactics.',
                'content' => '<p>The e-commerce landscape is more competitive than ever. To succeed in 2025, online stores need to focus on user experience, personalization, and seamless checkout processes.</p>
                
                <h3>1. Optimize for Mobile</h3>
                <p>Over 70% of e-commerce traffic now comes from mobile devices. Ensure your site is fully responsive with fast loading times and easy navigation.</p>
                
                <h3>2. Simplify Checkout Process</h3>
                <p>Cart abandonment is a major challenge. Reduce friction by offering guest checkout, multiple payment options, and transparent shipping costs.</p>
                
                <h3>3. Personalization is Key</h3>
                <p>Use AI and machine learning to provide personalized product recommendations, targeted offers, and customized shopping experiences.</p>
                
                <h3>4. High-Quality Product Images</h3>
                <p>Invest in professional photography. Include multiple angles, zoom functionality, and even AR features to let customers visualize products.</p>
                
                <blockquote>In e-commerce, trust is everything. Every element of your site should build confidence and make purchasing decisions easier.</blockquote>
                
                <h3>5. Customer Reviews and Social Proof</h3>
                <p>Display authentic customer reviews prominently. User-generated content and social proof significantly influence buying decisions.</p>
                
                <p>Whether you\'re building a new online store or optimizing an existing one, SpiTech\'s e-commerce experts can help you implement these best practices and drive more sales.</p>',
                'author_name' => 'Admin',
                'category' => 'E-commerce',
                'tags' => ['e-commerce', 'online store', 'conversion optimization', 'UX design'],
                'is_published' => true,
                'published_at' => now()->subDays(20),
                'order' => 4,
                'view_count' => 276,
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::create($post);
        }

        $this->command->info('✅ 4 demo blog posts created successfully!');
    }
}
