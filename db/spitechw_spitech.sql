-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 02, 2026 at 04:33 PM
-- Server version: 8.0.37
-- PHP Version: 8.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spitechw_spitech`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_logs`
--

CREATE TABLE `admin_login_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `platform` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `logout_at` timestamp NULL DEFAULT NULL,
  `session_duration` int DEFAULT NULL COMMENT 'in minutes',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_login_logs`
--

INSERT INTO `admin_login_logs` (`id`, `user_id`, `ip_address`, `user_agent`, `browser`, `device`, `platform`, `location`, `login_at`, `logout_at`, `session_duration`, `created_at`, `updated_at`) VALUES
(1, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'Chrome 146.0.0.0', 'Desktop', 'Windows 10/11', 'Localhost', '2026-03-21 05:35:31', NULL, NULL, '2026-03-21 05:35:31', '2026-03-21 05:35:31'),
(2, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'Chrome 146.0.0.0', 'Desktop', 'Windows 10/11', 'Localhost', '2026-03-21 22:25:32', '2026-03-22 00:26:37', 121, '2026-03-21 22:25:32', '2026-03-22 00:26:37'),
(3, 2, '223.181.81.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'Chrome 146.0.0.0', 'Desktop', 'Windows 10/11', 'Raipur, India', '2026-03-23 02:54:37', '2026-03-23 03:10:35', 15, '2026-03-23 02:54:37', '2026-03-23 03:10:35'),
(4, 2, '223.181.81.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'Chrome 146.0.0.0', 'Desktop', 'Windows 10/11', 'Raipur, India', '2026-03-23 03:10:53', NULL, NULL, '2026-03-23 03:10:53', '2026-03-23 03:10:53'),
(5, 2, '223.181.81.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'Chrome 146.0.0.0', 'Desktop', 'Windows 10/11', 'Raipur, India', '2026-03-23 03:40:10', NULL, NULL, '2026-03-23 03:40:10', '2026-03-23 03:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin',
  `category` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `view_count` int NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `short_description`, `content`, `featured_image`, `author_name`, `category`, `tags`, `view_count`, `is_published`, `published_at`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Why Every Business Needs a Website in 2026 (Complete Guide)', 'why-every-business-needs-website-2026', 'Discover why having a professional website is crucial for your business success in 2026. Learn how SpiTech Web Services can help you establish a strong online presence in Bilaspur and beyond.', '<h2>Introduction: The Digital Revolution in 2026</h2>\r\n<p>In today\'s fast-paced digital world, having a website is no longer optional—it\'s essential for survival. Whether you\'re running a small shop in <strong>Bilaspur</strong>, a manufacturing unit in <strong>Raipur</strong>, or a service business anywhere in <strong>Chhattisgarh</strong>, your customers are online searching for products and services like yours.</p>\r\n\r\n<h2>1. Your Customers Are Already Online</h2>\r\n<p>Over 97% of people search online for local businesses before making a purchase. In Bilaspur alone, thousands search Google daily for \"best shops near me\" and \"services in Chhattisgarh\". Without a website, you\'re invisible!</p>\r\n\r\n<h2>2. 24/7 Online Presence</h2>\r\n<p>Your physical shop closes at 9 PM, but your website works round the clock. Customers can browse products, learn about services, and contact you anytime—even while you sleep!</p>\r\n\r\n<h2>3. Build Credibility and Trust</h2>\r\n<p>A professional website instantly establishes trust. It shows you\'re legitimate, care about customer experience, and are modern and accessible.</p>\r\n\r\n<h2>4. Cost-Effective Marketing</h2>\r\n<p>Traditional advertising costs ₹50,000-₹2,00,000/month. A website + digital marketing costs just ₹10,000-₹25,000/month with better reach!</p>\r\n\r\n<h2>5. Reach Beyond Your City</h2>\r\n<p>Expand from Bilaspur to Raipur, Durg, and across India. Many local businesses have successfully expanded statewide through their online presence.</p>\r\n\r\n<h2>Ready to Get Started?</h2>\r\n<p><strong>👉 Contact SpiTech Web Services for Complete IT Solutions</strong></p>\r\n<p>📞 Call: [Your Number] | 📧 Email: info@spitech.co.in | 📍 Bilaspur, Chhattisgarh</p>\r\n\r\n<p><em>Special Offer: FREE domain + Google My Business setup + 10% discount for first-time clients!</em></p>', 'blog/1774092242_Pk3b9vTeiW.jpg', 'SpiTech Team', 'Web Development', '[\"website, business growth, digital presence, Bilaspur, 2026\"]', 34, 1, '2026-03-21 05:12:00', 1, '2026-03-21 05:12:39', '2026-03-21 07:27:40'),
(2, 'What is SEO and Why Your Business Needs It in 2026', 'what-is-seo-why-business-needs-it-2026', 'Learn the basics of SEO and how it can transform your business visibility in Bilaspur, Raipur, and across Chhattisgarh. Expert tips from SpiTech Web Services.', '<h2>Introduction: What is SEO and Why Should You Care?</h2>\r\n<p>Without <strong>SEO (Search Engine Optimization)</strong>, your website is like a hidden shop in a back alley—invisible to potential customers. As we navigate through 2026, SEO has become critical for businesses in <strong>Bilaspur, Raipur, and Chhattisgarh</strong>.</p>\r\n\r\n<h2>Chapter 1: Understanding SEO Basics</h2>\r\n<p>SEO helps your website appear higher in Google searches. When someone searches \"web designer in Bilaspur,\" you want YOUR site on page 1! Top 3 results get 50%+ of all clicks.</p>\r\n\r\n<h2>Chapter 2: Local SEO - Your Secret Weapon</h2>\r\n<p>For local businesses, optimize for:</p>\r\n<ul>\r\n<li>Google Business Profile (claim & verify)</li>\r\n<li>NAP consistency (Name, Address, Phone)</li>\r\n<li>Local keywords: \"web design in Bilaspur\", \"IT services Chhattisgarh\"</li>\r\n<li>Customer reviews</li>\r\n</ul>\r\n\r\n<h2>Chapter 3: On-Page SEO</h2>\r\n<p>Optimize title tags, meta descriptions, headings, and content quality. Write for humans, use images, update regularly.</p>\r\n\r\n<h2>Real Results from Chhattisgarh</h2>\r\n<p>A Bilaspur retail store achieved #1 ranking, 300% traffic increase, and 45% sales boost in just 6 months!</p>\r\n\r\n<h2>👉 Ready to Dominate Search?</h2>\r\n<p><strong>Contact SpiTech Web Services for Complete IT Solutions</strong></p>\r\n<p>📞 Call: [Number] | 📧 info@spitech.co.in | 🆓 FREE SEO Audit worth ₹5,000!</p>', 'blog/1774092261_Mda57FJFJZ.jpg', 'SpiTech Team', 'SEO', '[\"SEO, search engine optimization, Google ranking, Bilaspur SEO, digital marketing\"]', 3, 1, '2026-03-18 05:12:00', 2, '2026-03-21 05:12:39', '2026-03-21 07:40:42'),
(3, 'Complete Guide to Digital Marketing for Beginners', 'complete-guide-digital-marketing-beginners', 'Start your digital marketing journey with this comprehensive guide. Perfect for business owners in Chhattisgarh looking to grow online.', '<h2>Introduction: Welcome to the Digital Age!</h2>\r\n<p>In 2026, your business needs online visibility to survive. This guide breaks down <strong>digital marketing</strong> into simple steps for business owners in <strong>Bilaspur, Raipur, and Chhattisgarh</strong>.</p>\r\n\r\n<h2>Digital Marketing Channels</h2>\r\n<ul>\r\n<li><strong>SEO:</strong> Rank higher in Google (₹10K-40K/month)</li>\r\n<li><strong>Social Media:</strong> Facebook, Instagram (₹5K-20K/month)</li>\r\n<li><strong>Google Ads:</strong> Immediate results (₹3K+/month)</li>\r\n<li><strong>Content Marketing:</strong> Blogs, videos (₹5K-25K/month)</li>\r\n<li><strong>Email/WhatsApp:</strong> Direct communication (₹500-5K/month)</li>\r\n</ul>\r\n\r\n<h2>30-Day Launch Plan</h2>\r\n<p>Week 1: Setup GMB & social profiles | Week 2: Create content | Week 3: Launch campaigns | Week 4: Optimize</p>\r\n\r\n<h2>Success Story</h2>\r\n<p>A Bilaspur boutique grew to 15K followers and 300% revenue in 6 months using Instagram + WhatsApp!</p>\r\n\r\n<h2>👉 Transform Your Business</h2>\r\n<p><strong>Contact SpiTech Web Services for Complete IT Solutions</strong></p>\r\n<p>📞 [Number] | 📧 info@spitech.co.in | 📍 Bilaspur</p>', 'blog/1774092275_uIMve1RqdH.jpg', 'SpiTech Team', 'Digital Marketing', '[\"digital marketing, social media, online advertising, beginners guide, Chhattisgarh\"]', 0, 1, '2026-03-15 05:12:00', 3, '2026-03-21 05:12:39', '2026-03-21 05:54:35'),
(4, 'Best IT Company in Bilaspur: What to Look For?', 'best-it-company-bilaspur-what-to-look-for', 'Finding the right IT partner in Bilaspur? Learn key factors to consider before choosing an IT company for your business needs.', '<h2>Finding the Right IT Partner in Bilaspur</h2>\n<p>Choosing the right IT company is crucial. Here\'s what to look for:</p>\n\n<h2>Key Factors</h2>\n<ol>\n<li><strong>Local Presence:</strong> Choose someone in Bilaspur/Chhattisgarh for easy communication</li>\n<li><strong>Portfolio:</strong> Check past work and client testimonials</li>\n<li><strong>Services:</strong> Full-service (web, app, SEO, marketing) vs. specialized</li>\n<li><strong>Support:</strong> 24/7 maintenance and quick response</li>\n<li><strong>Pricing:</strong> Transparent, no hidden costs</li>\n<li><strong>Experience:</strong> Years in business, industry expertise</li>\n</ol>\n\n<h2>Red Flags to Avoid</h2>\n<ul>\n<li>No portfolio or case studies</li>\n<li>Unrealistic promises</li>\n<li>Poor communication</li>\n<li>No post-launch support</li>\n</ul>\n\n<h2>Why Choose SpiTech?</h2>\n<p>✅ Local Bilaspur company | ✅ 100+ successful projects | ✅ Full-service solutions | ✅ 24/7 support</p>\n\n<h2>👉 Make the Right Choice</h2>\n<p><strong>Contact SpiTech Web Services for Complete IT Solutions</strong></p>\n<p>📞 [Number] | 📧 info@spitech.co.in | 🏢 Visit us in Bilaspur</p>', 'blogs/best-it-company-bilaspur.jpg', 'SpiTech Team', 'Business Tips', '[\"IT company\", \"Bilaspur\", \"software development\", \"web development\", \"local business\"]', 0, 1, '2026-03-12 05:12:39', 4, '2026-03-21 05:12:39', '2026-03-21 05:12:39'),
(5, 'How AI is Changing Digital Marketing in 2026', 'how-ai-changing-digital-marketing-2026', 'Explore how artificial intelligence is revolutionizing digital marketing strategies. Stay ahead of the curve with SpiTech Web Services.', '<h2>AI Revolution in Digital Marketing (2026)</h2>\n<p>Artificial Intelligence is transforming how businesses market themselves. Stay ahead with these AI-powered strategies!</p>\n\n<h2>How AI Changes Marketing</h2>\n<ul>\n<li><strong>Chatbots:</strong> 24/7 customer service</li>\n<li><strong>Personalization:</strong> Custom recommendations</li>\n<li><strong>Predictive Analytics:</strong> Forecast trends</li>\n<li><strong>Content Creation:</strong> AI-written blogs, ads</li>\n<li><strong>Ad Optimization:</strong> Auto-adjust campaigns</li>\n</ul>\n\n<h2>Benefits for Chhattisgarh Businesses</h2>\n<p>Save time, reduce costs, improve targeting, and compete with bigger players—all thanks to AI tools!</p>\n\n<h2>Getting Started</h2>\n<p>Start small: Use AI for social media scheduling, email personalization, or chatbot implementation.</p>\n\n<h2>👉 Embrace AI Today</h2>\n<p><strong>Contact SpiTech Web Services for Complete IT Solutions</strong></p>\n<p>📞 [Number] | 📧 info@spitech.co.in | 🚀 AI-powered marketing solutions</p>', 'blogs/ai-digital-marketing-2026.jpg', 'SpiTech Team', 'Technology Trends', '[\"AI\", \"artificial intelligence\", \"digital marketing\", \"automation\", \"2026 trends\"]', 0, 1, '2026-03-09 05:12:39', 5, '2026-03-21 05:12:39', '2026-03-21 05:12:39');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `ip_address` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `status`, `order`, `created_at`, `updated_at`) VALUES
(1, 'What IT services does SpiTech offer?', 'SpiTech offers complete range of IT services including Web Development, Mobile App Development, Digital Marketing, SEO Services, E-commerce Solutions, Business Intelligence, Data Warehousing, Enterprise Software Implementation & IT Consulting.', 'active', 1, '2026-03-21 06:15:03', '2026-03-21 06:15:03'),
(2, 'How much does web development cost?', 'Web development cost depends on project complexity, features, and technology. We provide competitive pricing with transparent quotes. Contact us for a free consultation and customized quote based on your specific requirements.', 'active', 2, '2026-03-21 06:15:04', '2026-03-21 06:15:04'),
(3, 'What is your project delivery timeline?', 'Project timelines vary based on scope and complexity. A basic website takes 2-4 weeks, while complex applications may take 2-6 months. We commit to timely delivery and keep clients updated throughout the development process.', 'active', 3, '2026-03-21 06:15:04', '2026-03-21 06:15:04'),
(4, 'Do you provide post-development support?', 'Yes! We provide comprehensive post-development support including maintenance, updates, bug fixes, and technical assistance. We offer flexible support packages including 24/7 support options for enterprise clients.', 'active', 4, '2026-03-21 06:15:04', '2026-03-21 06:15:04'),
(5, 'Can you redesign an existing website?', 'Absolutely! We specialize in redesigning existing websites to improve performance, user experience, and modern design standards. We analyze your current site and implement improvements while maintaining your brand identity.', 'active', 5, '2026-03-21 06:15:04', '2026-03-21 06:15:04'),
(6, 'Do you offer ongoing maintenance services?', 'Yes, we provide comprehensive website maintenance services including regular updates, security patches, performance monitoring, content updates, and technical support to keep your website running smoothly.', 'active', 6, '2026-03-21 06:15:04', '2026-03-21 06:15:04'),
(7, 'How do I get started with SpiTech?', 'Getting started is easy! Simply contact us through our website or call us directly. We will schedule a consultation to discuss your project requirements, timeline, and budget, then provide you with a detailed proposal.', 'active', 7, '2026-03-21 06:15:04', '2026-03-21 06:15:04');

-- --------------------------------------------------------

--
-- Table structure for table `industries`
--

CREATE TABLE `industries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `solutions` json DEFAULT NULL,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `industries`
--

INSERT INTO `industries` (`id`, `name`, `slug`, `short_description`, `description`, `solutions`, `icon_class`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Education', 'education', 'Transforming learning with smart digital solutions', 'We provide comprehensive technology solutions for educational institutions, from schools to universities. Our platforms enable seamless online learning, efficient administration, and enhanced student engagement.', '[\"School ERP Systems\", \"Learning Management Platforms\", \"Online Exam Solutions\", \"Student Information Systems\", \"Virtual Classrooms\"]', 'bi bi-mortarboard-fill', 1, 1, '2026-03-20 05:38:07', '2026-03-20 05:54:06'),
(2, 'Real Estate', 'real-estate', 'Smart property management and real estate solutions', 'Empowering real estate businesses with cutting-edge property management systems, customer relationship tools, and automated marketing solutions to streamline operations and boost sales.', '[\"Property Management Systems\", \"CRM for Real Estate\", \"Virtual Property Tours\", \"Lead Management\", \"Automated Marketing Tools\"]', 'bi bi-building', 2, 1, '2026-03-20 05:38:07', '2026-03-20 05:54:06'),
(3, 'Healthcare', 'healthcare', 'Digital health solutions for better patient care', 'Revolutionizing healthcare delivery through innovative technology solutions. From hospital management to telemedicine platforms, we help healthcare providers deliver better patient outcomes.', '[\"Hospital Management Systems\", \"Telemedicine Platforms\", \"Electronic Health Records\", \"Appointment Scheduling\", \"Patient Engagement Apps\"]', 'bi bi-heart-pulse', 3, 1, '2026-03-20 05:38:08', '2026-03-20 05:54:06'),
(4, 'Retail & E-commerce', 'retail-ecommerce', 'Omnichannel retail solutions for modern commerce', 'Enabling retailers to thrive in the digital age with integrated e-commerce platforms, inventory management, and customer analytics solutions that drive growth and profitability.', '[\"E-commerce Platforms\", \"Inventory Management\", \"POS Systems\", \"Customer Analytics\", \"Multi-channel Integration\"]', 'bi bi-shop', 4, 1, '2026-03-20 05:38:08', '2026-03-20 05:54:06'),
(5, 'Finance & Banking', 'finance-banking', 'Secure fintech solutions for digital banking', 'Providing robust financial technology solutions that ensure security, compliance, and exceptional user experiences for banks, NBFCs, and fintech startups.', '[\"Core Banking Solutions\", \"Payment Gateways\", \"Loan Management Systems\", \"Fraud Detection\", \"Mobile Banking Apps\"]', 'bi bi-bank', 5, 1, '2026-03-20 05:38:08', '2026-03-20 05:54:06'),
(6, 'Manufacturing', 'manufacturing', 'Industry 4.0 solutions for smart manufacturing', 'Transforming manufacturing operations with IoT-enabled solutions, production planning systems, and quality control automation to enhance efficiency and reduce costs.', '[\"Production Planning\", \"Quality Control Systems\", \"IoT Monitoring\", \"Supply Chain Optimization\", \"Predictive Maintenance\"]', 'bi bi-factory', 6, 1, '2026-03-20 05:38:08', '2026-03-20 05:54:06');

-- --------------------------------------------------------

--
-- Table structure for table `internship_applications`
--

CREATE TABLE `internship_applications` (
  `id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `college` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `graduation_year` int DEFAULT NULL,
  `skills` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `domain` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date DEFAULT NULL,
  `why_internship` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `projects` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `resume_path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','reviewed','shortlisted','rejected','hired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internship_applications`
--

INSERT INTO `internship_applications` (`id`, `full_name`, `email`, `phone`, `whatsapp`, `qualification`, `college`, `graduation_year`, `skills`, `domain`, `duration`, `mode`, `start_date`, `why_internship`, `projects`, `resume_path`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 'Sachin Dubey', 'digitechno616@gmail.com', '9721653636', NULL, '12th', NULL, NULL, NULL, 'Digital Marketing', '3 months', 'On-site', NULL, 'tttt', NULL, 'internships/resumes/juW5LfHMM2evI1G2SCsGJYlNWb2y1TPTFj4S9hqk.pdf', 'pending', NULL, '2026-03-21 01:28:29', '2026-03-21 01:28:29');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `job_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Full-time',
  `location` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `experience_level` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_salary` decimal(10,2) DEFAULT NULL,
  `max_salary` decimal(10,2) DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `responsibilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `requirements` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `benefits` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `vacancies` int NOT NULL DEFAULT '1',
  `deadline` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `slug`, `job_type`, `location`, `department`, `experience_level`, `min_salary`, `max_salary`, `description`, `responsibilities`, `requirements`, `benefits`, `vacancies`, `deadline`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Senior PHP Developer', 'senior-php-developer', 'Full-time', 'Bilaspur', 'Technology', 'Senior', 6.00, 10.00, 'We are looking for an experienced PHP Developer to join our growing team. The ideal candidate will have strong expertise in PHP, Laravel framework, and modern web development practices.\n\nAs a Senior PHP Developer, you will be responsible for designing, coding, and modifying websites or web applications according to client specifications. You will also be involved in the entire application life cycle from concept formulation to deployment.', '• Design, build, and maintain efficient, reusable, and reliable PHP code\n• Integration of data storage solutions\n• Develop back-end components\n• Connect applications with third-party web services\n• Support front-end developers by integrating their work with server-side logic\n• Implement security and data protection measures\n• Troubleshoot and debug applications\n• Perform performance tests and optimize applications', '• Proven experience as PHP Developer (5+ years)\n• Strong understanding of OOP principles and design patterns\n• Proficient understanding of code versioning tools (Git)\n• Good knowledge of relational databases (MySQL, PostgreSQL)\n• Experience with PHP frameworks (Laravel, CodeIgniter)\n• Familiarity with SQL/NoSQL databases\n• Understanding of MVC design patterns\n• Basic understanding of front-end technologies (HTML, CSS, JavaScript)', '• Competitive salary package\n• Health insurance\n• Flexible working hours\n• Professional development opportunities\n• Friendly and collaborative work environment\n• Modern office facilities\n• Team outings and events', 2, '2026-04-19', 1, 1, '2026-03-20 05:45:43', '2026-03-20 05:45:43'),
(2, 'Digital Marketing Executive', 'digital-marketing-executive', 'Full-time', 'Bilaspur', 'Marketing', 'Mid-Level', 3.00, 5.00, 'We are seeking a creative and analytical Digital Marketing Executive to develop and implement marketing campaigns across various digital channels. The successful candidate will help us build brand awareness and drive customer engagement.\n\nYou will be responsible for managing our online presence, creating content strategies, and analyzing campaign performance to optimize results.', '• Develop and execute digital marketing campaigns\n• Manage social media accounts and create engaging content\n• Optimize website content for search engines (SEO)\n• Create and manage PPC advertising campaigns\n• Monitor and analyze campaign performance metrics\n• Prepare reports on digital marketing performance\n• Identify trends and insights to optimize spending and performance\n• Collaborate with designers and content creators', '• Bachelor\'s degree in Marketing, Business, or related field (3-5 years experience)\n• Proven experience in digital marketing role\n• Strong knowledge of SEO, SEM, and social media platforms\n• Experience with Google Analytics and Google Ads\n• Excellent copywriting and content creation skills\n• Analytical mindset with ability to interpret data\n• Knowledge of email marketing platforms\n• Creative thinking and problem-solving abilities', '• Attractive salary with performance bonuses\n• Health and wellness benefits\n• Creative work environment\n• Learning and development budget\n• Latest marketing tools and software\n• Work-life balance\n• Career growth opportunities', 1, '2026-04-14', 1, 2, '2026-03-20 05:45:43', '2026-03-20 05:45:43'),
(3, 'UI/UX Designer', 'ui-ux-designer', 'Full-time', 'Remote', 'Design', 'Junior', 2.50, 4.00, 'We\'re looking for a talented UI/UX Designer to create beautiful and functional digital experiences. You\'ll work on web and mobile applications, ensuring intuitive navigation and visually appealing interfaces.\n\nThe ideal candidate has a strong portfolio demonstrating user-centered design principles and proficiency in modern design tools.', '• Create wireframes, prototypes, and high-fidelity mockups\n• Conduct user research and usability testing\n• Design user interfaces for web and mobile applications\n• Develop and maintain design systems and style guides\n• Collaborate with developers to ensure design implementation\n• Gather and evaluate user feedback\n• Stay updated with latest design trends and best practices\n• Present design concepts to stakeholders', '• Bachelor\'s degree in Design, HCI, or related field (1-3 years experience)\n• Strong portfolio showcasing UI/UX design projects\n• Proficiency in Figma, Adobe XD, or Sketch\n• Knowledge of Adobe Creative Suite (Photoshop, Illustrator)\n• Understanding of user-centered design principles\n• Basic HTML/CSS knowledge is a plus\n• Excellent communication and presentation skills\n• Ability to work independently and in teams', '• Remote work flexibility\n• Competitive compensation\n• Creative freedom\n• Access to premium design tools\n• Online learning subscriptions\n• Collaborative team culture\n• Regular design workshops', 1, '2026-04-09', 1, 3, '2026-03-20 05:45:43', '2026-03-20 05:45:43'),
(4, 'Web Development Intern', 'web-development-intern', 'Internship', 'Bilaspur', 'Technology', 'Fresher', 10000.00, 15000.00, 'Exciting internship opportunity for aspiring Web Developers! This 6-month internship program will provide hands-on experience in modern web development technologies and practices.\n\nYou\'ll work alongside experienced developers, contribute to real projects, and learn industry best practices. Successful interns may receive full-time employment offers.', '• Assist in developing web applications using PHP/Laravel\n• Write clean, maintainable code under supervision\n• Participate in code reviews and team meetings\n• Debug and troubleshoot issues\n• Learn and apply best practices in web development\n• Document code and technical processes\n• Collaborate with team members on project tasks\n• Continuously learn new technologies and frameworks', '• Currently pursuing or recently completed B.Tech/MCA in Computer Science\n• Basic knowledge of PHP, HTML, CSS, and JavaScript\n• Familiarity with MySQL or other databases\n• Eagerness to learn and grow as a developer\n• Good problem-solving skills\n• Ability to work collaboratively in a team\n• Strong communication skills\n• Portfolio or GitHub projects (preferred but not required)', '• Monthly stipend\n• Mentorship from senior developers\n• Real-world project experience\n• Certificate of completion\n• Opportunity for PPO (Pre-Placement Offer)\n• Flexible learning schedule\n• Access to online courses\n• Friendly work environment', 3, '2026-04-04', 1, 4, '2026-03-20 05:45:43', '2026-03-20 05:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint UNSIGNED NOT NULL,
  `job_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `linkedin` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `portfolio_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_letter` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `custom_fields` json DEFAULT NULL,
  `resume_path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume_filename` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume_size` int NOT NULL,
  `status` enum('pending','reviewed','shortlisted','rejected','hired') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `job_id`, `full_name`, `email`, `phone`, `linkedin`, `portfolio_url`, `cover_letter`, `custom_fields`, `resume_path`, `resume_filename`, `resume_size`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sachin dubey', 'sachindubey7172@gmail.com', '09721653636', 'https://www.tcs.com/', 'https://www.tcs.com/', 'Lorem ipsum dolor sit amet consectetur adipiscing elit convallis, rutrum facilisis aliquam conubia luctus sagittis phasellus vestibulum torquent, massa elementum fames curabitur primis mus iaculis. Ligula blandit pellentesque turpis ante platea consequat class commodo tortor auctor, netus sed risus gravida volutpat metus ullamcorper faucibus himenaeos neque, vehicula cursus iaculis sodales facilisis porttitor enim ridiculus mauris. Cursus metus sagittis nibh litora senectus integer quisque risus, mollis mattis tellus ornare gravida congue quis class neque, parturient curabitur hac ligula tempor varius montes.', '{\"skills\": \"html\", \"github_url\": \"https://www.tcs.com/\", \"years_experience\": \"1-2\"}', 'job_applications/resumes/1774074647_YD3smcQNR3_dummy-pdf_2.pdf', '1774074647_YD3smcQNR3_dummy-pdf_2.pdf', 7, 'reviewed', NULL, '2026-03-21 01:00:47', '2026-03-21 01:03:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_06_083542_add_role_to_users_table', 1),
(6, '2026_01_06_084427_add_profile_image_to_users_table', 1),
(7, '2026_01_06_085914_create_settings_table', 1),
(8, '2026_01_06_090809_add_additional_fields_to_users_table', 1),
(9, '2026_01_06_094111_create_sliders_table', 1),
(10, '2026_01_06_100110_create_contact_messages_table', 1),
(11, '2026_01_06_115851_create_categories_table', 1),
(12, '2026_01_07_060233_create_services_table', 1),
(13, '2026_01_07_063124_create_workings_table', 1),
(14, '2026_01_07_063515_create_faqs_table', 1),
(15, '2026_01_07_064132_create_partners_table', 1),
(16, '2026_01_20_074334_create_permissions_table', 1),
(17, '2026_01_20_074341_create_roles_table', 1),
(18, '2026_01_20_074348_create_role_permissions_table', 1),
(19, '2026_01_20_094607_change_users_role_column_to_string', 1),
(20, '2026_03_17_000001_add_icon_to_services_table', 1),
(21, '2026_03_17_000002_update_contact_messages_table', 1),
(22, '2026_03_17_125052_create_blog_posts_table', 1),
(23, '2026_03_19_000001_create_service_categories_table', 1),
(24, '2026_03_19_000002_add_category_and_icon_to_services_table', 1),
(25, '2026_03_19_000003_create_product_categories_table', 1),
(26, '2026_03_19_000004_create_products_table', 1),
(27, '2026_03_19_084903_create_stats_table', 1),
(28, '2026_03_20_085728_create_service_enquiries_table', 2),
(29, '2026_03_20_105035_create_tools_table', 3),
(30, '2026_03_20_105235_create_industries_table', 3),
(31, '2026_03_20_110032_create_jobs_table', 4),
(32, '2026_03_20_110038_create_job_applications_table', 4),
(33, '2026_03_20_113643_create_internship_applications_table', 5),
(34, '2026_03_20_114220_create_team_members_table', 5),
(35, '2026_03_21_000001_create_admin_login_logs_table', 6),
(36, '2026_03_21_000001_add_google_maps_settings', 7),
(37, '2026_03_22_050414_create_testimonials_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

CREATE TABLE `partners` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `portal_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `name`, `logo`, `short_description`, `description`, `portal_url`, `status`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Sachin Dubey', 'partners/1774003748_fTsTiSOwST.png', NULL, NULL, 'https://preview.themeforest.net/', 'active', 1, '2026-03-20 05:19:08', '2026-03-20 05:19:08');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES
(1, 'View Dashboard', 'view-dashboard', 'dashboard', 'Access to view dashboard', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(2, 'View Sliders', 'view-sliders', 'sliders', 'View sliders list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(3, 'Create Sliders', 'create-sliders', 'sliders', 'Create new sliders', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(4, 'Edit Sliders', 'edit-sliders', 'sliders', 'Edit existing sliders', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(5, 'Delete Sliders', 'delete-sliders', 'sliders', 'Delete sliders', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(6, 'View Services', 'view-services', 'services', 'View services list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(7, 'Create Services', 'create-services', 'services', 'Create new services', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(8, 'Edit Services', 'edit-services', 'services', 'Edit existing services', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(9, 'Delete Services', 'delete-services', 'services', 'Delete services', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(10, 'View Partners', 'view-partners', 'partners', 'View partners list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(11, 'Create Partners', 'create-partners', 'partners', 'Create new partners', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(12, 'Edit Partners', 'edit-partners', 'partners', 'Edit existing partners', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(13, 'Delete Partners', 'delete-partners', 'partners', 'Delete partners', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(14, 'View Blog Posts', 'view-blog-posts', 'blog', 'View blog posts list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(15, 'Create Blog Posts', 'create-blog-posts', 'blog', 'Create new blog posts', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(16, 'Edit Blog Posts', 'edit-blog-posts', 'blog', 'Edit existing blog posts', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(17, 'Delete Blog Posts', 'delete-blog-posts', 'blog', 'Delete blog posts', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(18, 'View FAQs', 'view-faqs', 'faqs', 'View FAQs list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(19, 'Create FAQs', 'create-faqs', 'faqs', 'Create new FAQs', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(20, 'Edit FAQs', 'edit-faqs', 'faqs', 'Edit existing FAQs', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(21, 'Delete FAQs', 'delete-faqs', 'faqs', 'Delete FAQs', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(22, 'View Contact Messages', 'view-contact-messages', 'contact-messages', 'View contact messages', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(23, 'Manage Contact Messages', 'manage-contact-messages', 'contact-messages', 'Manage contact messages (mark as read, delete)', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(24, 'View Settings', 'view-settings', 'settings', 'View settings', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(25, 'Manage Settings', 'manage-settings', 'settings', 'Manage website settings', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(26, 'View Users', 'view-users', 'users', 'View users list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(27, 'Create Users', 'create-users', 'users', 'Create new users', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(28, 'Edit Users', 'edit-users', 'users', 'Edit existing users', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(29, 'Delete Users', 'delete-users', 'users', 'Delete users', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(30, 'View Roles', 'view-roles', 'roles', 'View roles list', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(31, 'Create Roles', 'create-roles', 'roles', 'Create new roles', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(32, 'Edit Roles', 'edit-roles', 'roles', 'Edit existing roles', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(33, 'Delete Roles', 'delete-roles', 'roles', 'Delete roles', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(34, 'Manage Permissions', 'manage-permissions', 'roles', 'Manage role permissions', '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(35, 'View Service Enquiries', 'view-service-enquiries', 'service-enquiries', 'View service enquiries', '2026-03-20 03:35:47', '2026-03-20 03:35:47'),
(36, 'Manage Service Enquiries', 'manage-service-enquiries', 'service-enquiries', 'Manage service enquiries (mark as read, delete)', '2026-03-20 03:35:47', '2026-03-20 03:35:47'),
(37, 'View Industries', 'view-industries', 'industries', 'View industries list', '2026-03-20 05:31:58', '2026-03-20 05:31:58'),
(38, 'Create Industries', 'create-industries', 'industries', 'Create new industries', '2026-03-20 05:31:58', '2026-03-20 05:31:58'),
(39, 'Edit Industries', 'edit-industries', 'industries', 'Edit existing industries', '2026-03-20 05:31:58', '2026-03-20 05:31:58'),
(40, 'Delete Industries', 'delete-industries', 'industries', 'Delete industries', '2026-03-20 05:31:58', '2026-03-20 05:31:58'),
(41, 'View Testimonials', 'view-testimonials', 'testimonials', 'View testimonials list', '2026-03-21 23:40:16', '2026-03-21 23:40:16'),
(42, 'Create Testimonials', 'create-testimonials', 'testimonials', 'Create new testimonials', '2026-03-21 23:40:16', '2026-03-21 23:40:16'),
(43, 'Edit Testimonials', 'edit-testimonials', 'testimonials', 'Edit existing testimonials', '2026-03-21 23:40:16', '2026-03-21 23:40:16'),
(44, 'Delete Testimonials', 'delete-testimonials', 'testimonials', 'Delete testimonials', '2026-03-21 23:40:16', '2026-03-21 23:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `features` json DEFAULT NULL,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `category_id`, `image`, `short_description`, `description`, `features`, `icon_class`, `status`, `order`, `created_at`, `updated_at`) VALUES
(1, 'SpiTech ERP & CRM Software', 'spitech-erp-crm-software', 1, 'products/1767704229_logo.png', 'Complete ERP and CRM solution for modern businesses. Streamline operations, manage customers, and boost productivity.', '<p>SpiTech ERP & CRM Software is a comprehensive business management solution designed to streamline your operations and enhance customer relationships. Our integrated platform combines enterprise resource planning with customer relationship management to give you a complete view of your business.</p><h3>Key Benefits:</h3><ul><li>Centralized data management for all business operations</li><li>Real-time analytics and reporting</li><li>Improved customer satisfaction and retention</li><li>Automated workflows to reduce manual tasks</li><li>Scalable architecture that grows with your business</li></ul><p>Whether you\'re a small startup or an established enterprise, SpiTech ERP & CRM provides the tools you need to succeed in today\'s competitive market.</p>', '[{\"title\": \"Sales Management\", \"description\": \"Track leads, manage opportunities, and close deals faster\"}, {\"title\": \"Customer Support\", \"description\": \"Provide exceptional support with ticketing system\"}, {\"title\": \"Inventory Control\", \"description\": \"Real-time inventory tracking and management\"}, {\"title\": \"Financial Analytics\", \"description\": \"Comprehensive financial reporting and insights\"}, {\"title\": \"Team Collaboration\", \"description\": \"Improve communication across departments\"}, {\"title\": \"Mobile Access\", \"description\": \"Access your data anytime, anywhere\"}]', 'bi bi-layers', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32'),
(2, 'SpiTech Real Estate ERP Software', 'spitech-real-estate-erp', 2, 'products/1767704882_WhatsApp Image 2025-12-23 at 2.35.31 PM.jpeg', 'End-to-end real estate management software for property developers, brokers, and facility managers.', '<p>SpiTech Real Estate ERP Software is a specialized solution designed for real estate businesses of all sizes. From property management to sales and leasing, our software handles every aspect of your real estate operations.</p><h3>Core Features:</h3><ul><li>Property listing and management</li><li>Client and lead management</li><li>Contract and agreement tracking</li><li>Rent collection and financial management</li><li>Maintenance request handling</li><li>Document management system</li></ul><p>Maximize your property portfolio performance with our comprehensive real estate management platform.</p>', '[{\"title\": \"Property Management\", \"description\": \"Manage multiple properties from one dashboard\"}, {\"title\": \"Lead Tracking\", \"description\": \"Capture and nurture property inquiries\"}, {\"title\": \"Contract Management\", \"description\": \"Digital contract creation and tracking\"}, {\"title\": \"Rent Collection\", \"description\": \"Automated rent collection and reminders\"}, {\"title\": \"Maintenance Portal\", \"description\": \"Handle maintenance requests efficiently\"}, {\"title\": \"Financial Reports\", \"description\": \"ROI analysis and financial insights\"}]', 'bi bi-buildings', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32'),
(3, 'SpiTech Dal Mill ERP Software', 'spitech-dal-mill-erp', 3, 'products/1767704913_WhatsApp Image 2025-12-09 at 5.30.16 PM.jpeg', 'Specialized ERP for dal mill operations. Manage procurement, processing, inventory, and distribution efficiently.', '<p>SpiTech Dal Mill ERP Software is specifically designed for pulse processing units and dal mills. Our software helps you manage the entire production cycle from raw material procurement to finished goods distribution.</p><h3>Industry-Specific Features:</h3><ul><li>Raw material procurement and grading</li><li>Processing and production tracking</li><li>Quality control and testing</li><li>Packaging and labeling management</li><li>Inventory and warehouse management</li><li>Distribution and dispatch tracking</li></ul><p>Optimize your dal mill operations with our specialized ERP solution built for the pulses industry.</p>', '[{\"title\": \"Procurement Module\", \"description\": \"Manage farmer purchases and quality grading\"}, {\"title\": \"Production Tracking\", \"description\": \"Monitor milling and processing operations\"}, {\"title\": \"Quality Control\", \"description\": \"Maintain quality standards and testing\"}, {\"title\": \"Inventory Management\", \"description\": \"Track raw material and finished goods\"}, {\"title\": \"Order Processing\", \"description\": \"Handle wholesale and retail orders\"}, {\"title\": \"Dispatch Management\", \"description\": \"Efficient delivery and logistics tracking\"}]', 'bi bi-grid-3x3-gap', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32'),
(4, 'Brokerage Management Software', 'brokerage-management-software', 4, 'products/1767780957_logo.png', 'Complete brokerage management solution for financial brokers. Manage clients, trades, and compliance seamlessly.', '<p>SpiTech Brokerage Management Software is a comprehensive platform designed for stock brokers, commodity brokers, and financial advisors. Our software simplifies client management, trade execution, and regulatory compliance.</p><h3>Trading Features:</h3><ul><li>Client onboarding and KYC management</li><li>Order management and execution</li><li>Portfolio tracking and reporting</li><li>Risk management and margin monitoring</li><li>Integration with exchanges</li><li>Compliance and audit trails</li></ul><p>Grow your brokerage business with our advanced trading and client management platform.</p>', '[{\"title\": \"Client Management\", \"description\": \"Complete client profiles and KYC tracking\"}, {\"title\": \"Order Management\", \"description\": \"Fast and reliable trade execution\"}, {\"title\": \"Portfolio Tracking\", \"description\": \"Real-time portfolio valuation and reports\"}, {\"title\": \"Risk Management\", \"description\": \"Monitor exposure and margin requirements\"}, {\"title\": \"Accounting Integration\", \"description\": \"Automated ledger and reconciliation\"}, {\"title\": \"Regulatory Compliance\", \"description\": \"SEBI compliance and audit reports\"}]', 'bi bi-currency-exchange', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32'),
(5, 'Cloud Hospital Management System (HMS)', 'cloud-hospital-management-system', 5, 'products/1767704229_logo.png', 'Cloud-based hospital management system for efficient healthcare delivery. Manage patients, doctors, and operations digitally.', '<p>SpiTech Cloud Hospital Management System (HMS) is a comprehensive healthcare solution that digitizes hospital operations from appointment scheduling to patient discharge. Our cloud-based platform ensures accessibility from anywhere while maintaining data security.</p><h3>Healthcare Modules:</h3><ul><li>Patient registration and EMR</li><li>Appointment scheduling and queue management</li><li>Doctor and staff scheduling</li><li>Pharmacy and inventory management</li><li>Laboratory information system</li><li>Billing and insurance claims</li></ul><p>Enhance patient care and operational efficiency with our modern hospital management platform.</p>', '[{\"title\": \"Electronic Medical Records\", \"description\": \"Digital patient records and history\"}, {\"title\": \"Appointment Management\", \"description\": \"Online booking and scheduling\"}, {\"title\": \"OPD Management\", \"description\": \"Streamlined outpatient department workflow\"}, {\"title\": \"IPD Management\", \"description\": \"Inpatient care and bed management\"}, {\"title\": \"Pharmacy Module\", \"description\": \"Medicine inventory and dispensing\"}, {\"title\": \"Lab Integration\", \"description\": \"Laboratory tests and digital reports\"}]', 'bi bi-heart-pulse', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32'),
(6, 'School ERP Software (Cloud Based)', 'school-erp-software', 6, 'products/1767704882_WhatsApp Image 2025-12-23 at 2.35.31 PM.jpeg', 'Cloud-based school management software for educational institutions. Automate administration, academics, and communication.', '<p>SpiTech School ERP Software is a complete school management solution that automates administrative tasks, enhances teaching-learning processes, and improves parent-school communication. Our cloud-based platform makes education management simple and efficient.</p><h3>Educational Features:</h3><ul><li>Student admission and registration</li><li>Attendance tracking and reports</li><li>Timetable and scheduling</li><li>Examination and grade management</li><li>Homework and assignment tracking</li><li>Parent-teacher communication portal</li></ul><p>Transform your educational institution with our modern school management platform designed for the digital age.</p>', '[{\"title\": \"Student Information System\", \"description\": \"Complete student profiles and records\"}, {\"title\": \"Attendance Management\", \"description\": \"Automated attendance tracking and alerts\"}, {\"title\": \"Exam & Grading\", \"description\": \"Conduct exams and generate report cards\"}, {\"title\": \"Fee Management\", \"description\": \"Online fee collection and tracking\"}, {\"title\": \"Transport Management\", \"description\": \"Bus routing and vehicle tracking\"}, {\"title\": \"Mobile App Access\", \"description\": \"Parent and teacher mobile apps\"}]', 'bi bi-book', 'active', 1, '2026-03-20 03:42:13', '2026-03-20 03:43:32');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `is_parent` tinyint(1) NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  `show_in_menu` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `name`, `slug`, `description`, `icon_class`, `parent_id`, `is_parent`, `order`, `show_in_menu`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ERP & CRM Software', 'erp-crm-software', 'Complete ERP and CRM solutions for businesses', 'bi bi-building', NULL, 1, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(2, 'SpiTech ERP & CRM Software', 'spitech-erp-crm-software', NULL, 'bi bi-layers', 1, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(3, 'Real Estate Solutions', 'real-estate-solutions', 'Real estate management software solutions', 'bi bi-house-door', NULL, 1, 2, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(4, 'SpiTech Real Estate ERP Software', 'spitech-real-estate-erp', NULL, 'bi bi-buildings', 3, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(5, 'Industry Specific ERP', 'industry-specific-erp', 'Specialized ERP solutions for specific industries', 'bi bi-factory', NULL, 1, 3, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(6, 'SpiTech Dal Mill ERP Software', 'spitech-dal-mill-erp', NULL, 'bi bi-grid-3x3-gap', 5, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(7, 'Business Management', 'business-management', 'Business management and brokerage solutions', 'bi bi-briefcase', NULL, 1, 4, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(8, 'Brokerage Management Software', 'brokerage-management-software', NULL, 'bi bi-currency-exchange', 7, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(9, 'Healthcare Solutions', 'healthcare-solutions', 'Hospital and healthcare management systems', 'bi bi-hospital', NULL, 1, 5, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(10, 'Cloud Hospital Management System (HMS)', 'cloud-hospital-management-system', NULL, 'bi bi-heart-pulse', 9, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(11, 'Education Solutions', 'education-solutions', 'School and educational institution management', 'bi bi-mortarboard', NULL, 1, 6, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20'),
(12, 'School ERP Software (Cloud Based)', 'school-erp-software', NULL, 'bi bi-book', 11, 0, 1, 1, 'active', '2026-03-20 03:25:20', '2026-03-20 03:25:20');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator', 'Administrator with full access to all features', 1, '2026-03-19 08:08:31', '2026-03-19 08:08:31'),
(2, 'user', 'User', 'Regular user with limited access', 1, '2026-03-19 08:08:31', '2026-03-19 08:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 1, 4, NULL, NULL),
(5, 1, 5, NULL, NULL),
(6, 1, 6, NULL, NULL),
(7, 1, 7, NULL, NULL),
(8, 1, 8, NULL, NULL),
(9, 1, 9, NULL, NULL),
(10, 1, 10, NULL, NULL),
(11, 1, 11, NULL, NULL),
(12, 1, 12, NULL, NULL),
(13, 1, 13, NULL, NULL),
(14, 1, 14, NULL, NULL),
(15, 1, 15, NULL, NULL),
(16, 1, 16, NULL, NULL),
(17, 1, 17, NULL, NULL),
(18, 1, 18, NULL, NULL),
(19, 1, 19, NULL, NULL),
(20, 1, 20, NULL, NULL),
(21, 1, 21, NULL, NULL),
(22, 1, 22, NULL, NULL),
(23, 1, 23, NULL, NULL),
(24, 1, 24, NULL, NULL),
(25, 1, 25, NULL, NULL),
(26, 1, 26, NULL, NULL),
(27, 1, 27, NULL, NULL),
(28, 1, 28, NULL, NULL),
(29, 1, 29, NULL, NULL),
(30, 1, 30, NULL, NULL),
(31, 1, 31, NULL, NULL),
(32, 1, 32, NULL, NULL),
(33, 1, 33, NULL, NULL),
(34, 1, 34, NULL, NULL),
(35, 2, 1, NULL, NULL),
(36, 2, 18, NULL, NULL),
(37, 2, 10, NULL, NULL),
(38, 2, 6, NULL, NULL),
(39, 2, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `features` json DEFAULT NULL,
  `whatsapp_number` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `image`, `category_id`, `icon_class`, `icon`, `short_description`, `description`, `features`, `whatsapp_number`, `meta_keywords`, `meta_description`, `status`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Custom PHP Development', 'custom-php-development', NULL, 2, 'bi bi-filetype-php', NULL, 'Tailored PHP solutions for your business needs with clean, efficient code.', '<h1>Best Custom PHP Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Custom PHP Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Custom PHP Development?</h2>\r\n<p>Custom PHP Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Custom PHP Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Custom PHP Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Custom PHP Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Custom Web Applications\\\",\\\"API Development\\\",\\\"Database Integration\\\",\\\"Third-party Integrations\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:27'),
(2, 'PHP Framework Development', 'php-framework-development', NULL, 2, 'bi bi-layers', NULL, 'Expert development using modern PHP frameworks for scalable applications.', '<h1>Best PHP Framework Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert PHP Framework Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is PHP Framework Development?</h2>\r\n<p>PHP Framework Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our PHP Framework Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our PHP Framework Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does PHP Framework Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Laravel Development\\\",\\\"Symfony Solutions\\\",\\\"CodeIgniter Apps\\\",\\\"CakePHP Projects\\\"]\"', NULL, NULL, NULL, 'active', 2, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(3, 'Laravel Web Application Development', 'laravel-web-app-development', NULL, 3, 'bi bi-lightning-charge', NULL, 'Build powerful web applications with Laravel framework expertise.', '<h1>Best Laravel Web Application Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Laravel Web Application Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Laravel Web Application Development?</h2>\r\n<p>Laravel Web Application Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Laravel Web Application Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Laravel Web Application Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Laravel Web Application Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Custom Laravel Apps\\\",\\\"Eloquent ORM\\\",\\\"Blade Templates\\\",\\\"Artisan CLI\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(4, 'Laravel API Development', 'laravel-api-development', NULL, 3, 'bi bi-plug', NULL, 'RESTful API development using Laravel for seamless integrations.', '<h1>Best Laravel API Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Laravel API Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Laravel API Development?</h2>\r\n<p>Laravel API Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Laravel API Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Laravel API Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Laravel API Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"RESTful APIs\\\",\\\"API Authentication\\\",\\\"OAuth Integration\\\",\\\"API Documentation\\\"]\"', NULL, NULL, NULL, 'active', 2, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(5, 'Custom WordPress Development', 'custom-wordpress-development', NULL, 4, 'bi bi-wordpress', NULL, 'Custom WordPress themes and plugins tailored to your brand.', '<h1>Best Custom WordPress Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Custom WordPress Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Custom WordPress Development?</h2>\r\n<p>Custom WordPress Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Custom WordPress Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Custom WordPress Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Custom WordPress Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Custom Themes\\\",\\\"Plugin Development\\\",\\\"WooCommerce Setup\\\",\\\"WordPress Migration\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(6, 'React Services', 'react-development-services', NULL, 5, 'bi bi-filetype-jsx', NULL, 'Professional React solutions for your business.', '<h1>Best React Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert React Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is React Services?</h2>\r\n<p>React Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our React Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our React Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does React Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(7, 'Python Services', 'python-development-services', NULL, 6, 'bi bi-filetype-py', NULL, 'Professional Python solutions for your business.', '<h1>Best Python Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Python Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Python Services?</h2>\r\n<p>Python Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Python Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Python Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Python Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(8, 'Complete SEO Optimization', 'complete-seo-optimization', NULL, 8, 'bi bi-graph-up-arrow', NULL, 'Boost your search rankings with comprehensive SEO strategies.', '<h1>Best Complete SEO Optimization in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Complete SEO Optimization in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Complete SEO Optimization?</h2>\r\n<p>Complete SEO Optimization helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Complete SEO Optimization?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Complete SEO Optimization Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Complete SEO Optimization cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Keyword Research\\\",\\\"On-Page SEO\\\",\\\"Off-Page SEO\\\",\\\"Technical SEO Audit\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(9, 'Social Media Management', 'social-media-management', NULL, 9, 'bi bi-people', NULL, 'Engage your audience across all social media platforms.', '<h1>Best Social Media Management in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Social Media Management in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Social Media Management?</h2>\r\n<p>Social Media Management helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Social Media Management?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Social Media Management Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Social Media Management cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Content Creation\\\",\\\"Community Management\\\",\\\"Analytics & Reporting\\\",\\\"Paid Social Campaigns\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(10, 'Google Ads Services', 'google-ads-services', NULL, 10, 'bi bi-google', NULL, 'Professional Google Ads solutions for your business.', '<h1>Best Google Ads Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Google Ads Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Google Ads Services?</h2>\r\n<p>Google Ads Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Google Ads Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Google Ads Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Google Ads Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(11, 'Lead Generation Services', 'lead-generation-services', NULL, 11, 'bi bi-funnel', NULL, 'Professional Lead Generation solutions for your business.', '<h1>Best Lead Generation Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Lead Generation Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Lead Generation Services?</h2>\r\n<p>Lead Generation Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Lead Generation Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Lead Generation Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Lead Generation Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52');
INSERT INTO `services` (`id`, `name`, `slug`, `image`, `category_id`, `icon_class`, `icon`, `short_description`, `description`, `features`, `whatsapp_number`, `meta_keywords`, `meta_description`, `status`, `order`, `created_at`, `updated_at`) VALUES
(12, 'Web Development Services', 'web-design-dev-services', NULL, 13, 'bi bi-laptop', NULL, 'Professional Web Development solutions for your business.', '<h1>Best Web Development Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Web Development Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Web Development Services?</h2>\r\n<p>Web Development Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Web Development Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Web Development Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Web Development Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(13, 'App Development Services', 'app-design-dev-services', NULL, 14, 'bi bi-phone', NULL, 'Professional App Development solutions for your business.', '<h1>Best App Development Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert App Development Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is App Development Services?</h2>\r\n<p>App Development Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our App Development Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our App Development Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does App Development Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(14, 'UI/UX Design Services', 'ui-ux-design-services', NULL, 15, 'bi bi-brush', NULL, 'Professional UI/UX Design solutions for your business.', '<h1>Best UI/UX Design Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert UI/UX Design Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is UI/UX Design Services?</h2>\r\n<p>UI/UX Design Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our UI/UX Design Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our UI/UX Design Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does UI/UX Design Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(15, 'Logo Design Services', 'logo-design-services', NULL, 17, 'bi bi-bezier2', NULL, 'Professional Logo Design solutions for your business.', '<h1>Best Logo Design Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Logo Design Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Logo Design Services?</h2>\r\n<p>Logo Design Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Logo Design Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Logo Design Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Logo Design Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(16, 'Social Media Design Services', 'social-media-design-services', NULL, 18, 'bi bi-instagram', NULL, 'Professional Social Media Design solutions for your business.', '<h1>Best Social Media Design Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Social Media Design Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Social Media Design Services?</h2>\r\n<p>Social Media Design Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Social Media Design Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Social Media Design Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Social Media Design Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(17, 'Banner Design Services', 'banner-design-services', NULL, 19, 'bi bi-image', NULL, 'Professional Banner Design solutions for your business.', '<h1>Best Banner Design Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Banner Design Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Banner Design Services?</h2>\r\n<p>Banner Design Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Banner Design Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Banner Design Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Banner Design Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(18, 'Shopify Services', 'shopify-development-services', NULL, 21, 'bi bi-shop', NULL, 'Professional Shopify solutions for your business.', '<h1>Best Shopify Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Shopify Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Shopify Services?</h2>\r\n<p>Shopify Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Shopify Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Shopify Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Shopify Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(19, 'Magento Services', 'magento-development-services', NULL, 22, 'bi bi-box', NULL, 'Professional Magento solutions for your business.', '<h1>Best Magento Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Magento Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Magento Services?</h2>\r\n<p>Magento Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Magento Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Magento Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Magento Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(20, 'Maintenance Services', 'it-maintenance-services', NULL, 24, 'bi bi-tools', NULL, 'Professional Maintenance solutions for your business.', '<h1>Best Maintenance Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Maintenance Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Maintenance Services?</h2>\r\n<p>Maintenance Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Maintenance Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Maintenance Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Maintenance Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(21, 'Hosting Services', 'hosting-services-services', NULL, 25, 'bi bi-hdd-stack', NULL, 'Professional Hosting solutions for your business.', '<h1>Best Hosting Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Hosting Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Hosting Services?</h2>\r\n<p>Hosting Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Hosting Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Hosting Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Hosting Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(22, 'Startup Setup Services', 'startup-setup-services', NULL, 27, 'bi bi-building', NULL, 'Professional Startup Setup solutions for your business.', '<h1>Best Startup Setup Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Startup Setup Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Startup Setup Services?</h2>\r\n<p>Startup Setup Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Startup Setup Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Startup Setup Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Startup Setup Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52');
INSERT INTO `services` (`id`, `name`, `slug`, `image`, `category_id`, `icon_class`, `icon`, `short_description`, `description`, `features`, `whatsapp_number`, `meta_keywords`, `meta_description`, `status`, `order`, `created_at`, `updated_at`) VALUES
(23, 'CRM / ERP Services', 'crm-erp-services', NULL, 28, 'bi bi-database', NULL, 'Professional CRM / ERP solutions for your business.', '<h1>Best CRM / ERP Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert CRM / ERP Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is CRM / ERP Services?</h2>\r\n<p>CRM / ERP Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our CRM / ERP Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our CRM / ERP Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does CRM / ERP Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(24, 'Promotional SMS Campaigns', 'promotional-sms-campaigns', NULL, 30, 'bi bi-megaphone', NULL, 'Promote your brand with targeted SMS marketing campaigns.', '<h1>Best Promotional SMS Campaigns in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Promotional SMS Campaigns in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Promotional SMS Campaigns?</h2>\r\n<p>Promotional SMS Campaigns helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Promotional SMS Campaigns?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Promotional SMS Campaigns Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Promotional SMS Campaigns cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Mass SMS Broadcasting\\\",\\\"Targeted Marketing\\\",\\\"Custom Templates\\\",\\\"Campaign Analytics\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(25, 'Transactional SMS Gateway', 'transactional-sms-gateway', NULL, 31, 'bi bi-envelope-check', NULL, 'Send automated transactional messages for business operations.', '<h1>Best Transactional SMS Gateway in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Transactional SMS Gateway in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Transactional SMS Gateway?</h2>\r\n<p>Transactional SMS Gateway helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Transactional SMS Gateway?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Transactional SMS Gateway Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Transactional SMS Gateway cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Order Confirmations\\\",\\\"Payment Alerts\\\",\\\"Shipping Updates\\\",\\\"Account Notifications\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(26, 'OTP Verification Service', 'otp-verification-service', NULL, 32, 'bi bi-shield-check', NULL, 'Secure OTP verification for user authentication.', '<h1>Best OTP Verification Service in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert OTP Verification Service in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is OTP Verification Service?</h2>\r\n<p>OTP Verification Service helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our OTP Verification Service?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our OTP Verification Service Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does OTP Verification Service cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Instant OTP Delivery\\\",\\\"High Success Rate\\\",\\\"API Integration\\\",\\\"Fraud Prevention\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(27, 'Bulk SMS Marketing Services', 'bulk-sms-marketing-services', NULL, 33, 'bi bi-bullhorn', NULL, 'Professional Bulk SMS Marketing solutions for your business.', '<h1>Best Bulk SMS Marketing Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Bulk SMS Marketing Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Bulk SMS Marketing Services?</h2>\r\n<p>Bulk SMS Marketing Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Bulk SMS Marketing Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Bulk SMS Marketing Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Bulk SMS Marketing Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Professional Service\\\",\\\"Expert Team\\\",\\\"Quality Assurance\\\",\\\"24\\\\/7 Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(28, 'WhatsApp Business API Setup', 'whatsapp-business-api-setup', NULL, 35, 'bi bi-whatsapp', NULL, 'Get verified WhatsApp Business API for professional communication.', '<h1>Best WhatsApp Business API Setup in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert WhatsApp Business API Setup in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is WhatsApp Business API Setup?</h2>\r\n<p>WhatsApp Business API Setup helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our WhatsApp Business API Setup?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our WhatsApp Business API Setup Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does WhatsApp Business API Setup cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"API Setup\\\",\\\"Green Tick Verification\\\",\\\"Chatbot Integration\\\",\\\"Broadcast Messaging\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(29, 'WhatsApp Green Tick Verification', 'whatsapp-green-tick-verification', NULL, 36, 'bi bi-patch-check', NULL, 'Get official WhatsApp verification badge for your business.', '<h1>Best WhatsApp Green Tick Verification in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert WhatsApp Green Tick Verification in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is WhatsApp Green Tick Verification?</h2>\r\n<p>WhatsApp Green Tick Verification helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our WhatsApp Green Tick Verification?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our WhatsApp Green Tick Verification Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does WhatsApp Green Tick Verification cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Verification Assistance\\\",\\\"Business Profile Setup\\\",\\\"Compliance Support\\\",\\\"Fast Approval\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:52'),
(30, 'Bulk WhatsApp Messaging', 'bulk-whatsapp-messaging-service', NULL, 37, 'bi bi-send', NULL, 'Send bulk WhatsApp messages to engage customers effectively.', '<h1>Best Bulk WhatsApp Messaging in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Bulk WhatsApp Messaging in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Bulk WhatsApp Messaging?</h2>\r\n<p>Bulk WhatsApp Messaging helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Bulk WhatsApp Messaging?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Bulk WhatsApp Messaging Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Bulk WhatsApp Messaging cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Personalized Messages\\\",\\\"Media Sharing\\\",\\\"Click Tracking\\\",\\\"Delivery Reports\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(31, 'WhatsApp Automation Tools', 'whatsapp-automation-tools', NULL, 38, 'bi bi-robot', NULL, 'Automate WhatsApp responses and customer interactions.', '<h1>Best WhatsApp Automation Tools in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert WhatsApp Automation Tools in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is WhatsApp Automation Tools?</h2>\r\n<p>WhatsApp Automation Tools helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our WhatsApp Automation Tools?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our WhatsApp Automation Tools Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does WhatsApp Automation Tools cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Auto Responses\\\",\\\"Message Scheduling\\\",\\\"Workflow Automation\\\",\\\"Multi-agent Support\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(32, 'WhatsApp Chatbot Development', 'whatsapp-chatbot-development', NULL, 39, 'bi bi-chat-heart', NULL, 'AI-powered chatbots for WhatsApp customer support.', '<h1>Best WhatsApp Chatbot Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert WhatsApp Chatbot Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is WhatsApp Chatbot Development?</h2>\r\n<p>WhatsApp Chatbot Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our WhatsApp Chatbot Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our WhatsApp Chatbot Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does WhatsApp Chatbot Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"AI-Powered Responses\\\",\\\"Natural Language Processing\\\",\\\"Custom Flows\\\",\\\"Analytics Dashboard\\\"]\"', NULL, NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53');
INSERT INTO `services` (`id`, `name`, `slug`, `image`, `category_id`, `icon_class`, `icon`, `short_description`, `description`, `features`, `whatsapp_number`, `meta_keywords`, `meta_description`, `status`, `order`, `created_at`, `updated_at`) VALUES
(33, 'Web Development', 'web-development', NULL, 40, NULL, NULL, 'Build responsive, user-friendly websites with modern technologies that provide intuitive user experience and drive business growth.', '<h1>Best Web Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Web Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Web Development?</h2>\r\n<p>Web Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Web Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Web Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Web Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Custom Website Development\\\",\\\"Responsive Design\\\",\\\"E-commerce Solutions\\\",\\\"CMS Integration\\\",\\\"API Development\\\",\\\"Performance Optimization\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(34, 'App Development', 'app-development', NULL, 41, NULL, NULL, 'Transform your ideas into powerful mobile applications for iOS and Android platforms with cutting-edge technology.', '<h1>Best App Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert App Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is App Development?</h2>\r\n<p>App Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our App Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our App Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does App Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Native iOS Development\\\",\\\"Android App Development\\\",\\\"Cross-Platform Apps\\\",\\\"App UI\\\\/UX Design\\\",\\\"App Maintenance & Support\\\",\\\"App Store Optimization\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(35, 'Ecommerce Development', 'ecommerce-development', NULL, 42, NULL, NULL, 'Launch your online store with powerful ecommerce solutions designed to maximize sales and customer satisfaction.', '<h1>Best Ecommerce Development in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Ecommerce Development in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Ecommerce Development?</h2>\r\n<p>Ecommerce Development helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Ecommerce Development?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Ecommerce Development Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Ecommerce Development cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Custom Ecommerce Stores\\\",\\\"Shopify Development\\\",\\\"WooCommerce Solutions\\\",\\\"Payment Gateway Integration\\\",\\\"Inventory Management\\\",\\\"Multi-vendor Marketplaces\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(36, 'Digital Marketing', 'digital-marketing', NULL, 7, NULL, NULL, 'Boost your online presence with data-driven digital marketing strategies that deliver measurable results.', '<h1>Best Digital Marketing in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Digital Marketing in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Digital Marketing?</h2>\r\n<p>Digital Marketing helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Digital Marketing?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Digital Marketing Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Digital Marketing cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"SEO Services\\\",\\\"Social Media Marketing\\\",\\\"Content Strategy\\\",\\\"Email Campaigns\\\",\\\"PPC Advertising\\\",\\\"Analytics & Reporting\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 1, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(37, 'SEO Services', 'seo-services', NULL, 7, NULL, NULL, 'Improve your search engine rankings and drive organic traffic with our proven SEO strategies.', '<h1>Best SEO Services in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert SEO Services in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is SEO Services?</h2>\r\n<p>SEO Services helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our SEO Services?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our SEO Services Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does SEO Services cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"On-Page SEO\\\",\\\"Off-Page SEO\\\",\\\"Technical SEO\\\",\\\"Local SEO\\\",\\\"Keyword Research\\\",\\\"SEO Audits\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 2, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(38, 'Social Media Marketing', 'social-media-marketing', NULL, 7, NULL, NULL, 'Engage your audience and build brand loyalty through strategic social media marketing campaigns.', '<h1>Best Social Media Marketing in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Social Media Marketing in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Social Media Marketing?</h2>\r\n<p>Social Media Marketing helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Social Media Marketing?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Social Media Marketing Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Social Media Marketing cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Social Media Strategy\\\",\\\"Content Creation\\\",\\\"Community Management\\\",\\\"Paid Social Ads\\\",\\\"Influencer Marketing\\\",\\\"Performance Tracking\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 3, '2026-03-19 08:08:32', '2026-03-19 08:25:53'),
(39, 'Advertising (PPC)', 'ppc-advertising', NULL, 7, NULL, NULL, 'Get instant visibility and targeted traffic with our expert pay-per-click advertising campaigns.', '<h1>Best Advertising (PPC) in Bilaspur</h1>\r\n<p>Spitech Web Services provides expert Advertising (PPC) in Bilaspur, Chhattisgarh. We deliver high-quality solutions at affordable prices with 12+ years of experience.</p>\r\n\r\n<h2>What is Advertising (PPC)?</h2>\r\n<p>Advertising (PPC) helps businesses grow by providing professional solutions tailored to your needs. Whether you\'re a startup or established business, we have the right solution for you.</p>\r\n\r\n<h3>Why Choose Our Advertising (PPC)?</h3>\r\n<ul>\r\n<li><strong>Expert Team:</strong> 12+ years experienced professionals</li>\r\n<li><strong>Affordable Pricing:</strong> Best rates in Bilaspur</li>\r\n<li><strong>On-Time Delivery:</strong> Complete project within deadline</li>\r\n<li><strong>Quality Work:</strong> Latest technologies and best practices</li>\r\n<li><strong>24/7 Support:</strong> Round-the-clock assistance</li>\r\n</ul>\r\n\r\n<h2>Our Advertising (PPC) Include</h2>\r\n<ul>\r\n<li>Custom solutions as per your requirements</li>\r\n<li>Latest technology and modern approach</li>\r\n<li>Mobile-friendly and responsive design</li>\r\n<li>SEO optimized for better visibility</li>\r\n<li>Secure and reliable systems</li>\r\n<li>Easy to use and maintain</li>\r\n<li>Scalable for future growth</li>\r\n<li>Cost-effective packages</li>\r\n</ul>\r\n\r\n<h2>Benefits You Get</h2>\r\n<ul>\r\n<li><strong>Fast Performance:</strong> Quick loading and smooth operation</li>\r\n<li><strong>Professional Look:</strong> Modern and attractive design</li>\r\n<li><strong>Mobile Compatible:</strong> Works perfectly on all devices</li>\r\n<li><strong>SEO Ready:</strong> Google-friendly structure</li>\r\n<li><strong>Secure System:</strong> Protection from threats</li>\r\n<li><strong>Easy Maintenance:</strong> Simple to update and manage</li>\r\n</ul>\r\n\r\n<h2>Industries We Serve</h2>\r\n<ul>\r\n<li><strong>Real Estate:</strong> Property management solutions</li>\r\n<li><strong>Education:</strong> School and college management</li>\r\n<li><strong>Healthcare:</strong> Hospital and clinic systems</li>\r\n<li><strong>Retail:</strong> E-commerce and online stores</li>\r\n<li><strong>Startups:</strong> Business automation tools</li>\r\n<li><strong>Manufacturing:</strong> Production tracking systems</li>\r\n</ul>\r\n\r\n<h2>How We Work</h2>\r\n<ol>\r\n<li><strong>Understand Requirements:</strong> We discuss your needs</li>\r\n<li><strong>Planning:</strong> Create detailed project plan</li>\r\n<li><strong>Design:</strong> Show you how it will look</li>\r\n<li><strong>Development:</strong> Build with regular updates</li>\r\n<li><strong>Testing:</strong> Check everything works perfectly</li>\r\n<li><strong>Delivery:</strong> Deploy and provide training</li>\r\n</ol>\r\n\r\n<h2>Frequently Asked Questions</h2>\r\n\r\n<p><strong>Q: How much does Advertising (PPC) cost in Bilaspur?</strong><br>\r\nA: Basic packages start from ₹25,000. Medium projects range from ₹50,000 to ₹1,50,000. Large enterprise solutions start from ₹2,00,000+. Contact us for exact quote.</p>\r\n\r\n<p><strong>Q: What is the delivery time?</strong><br>\r\nA: Simple projects take 2-3 weeks. Medium projects require 6-8 weeks. Complex systems may take 3-6 months depending on requirements.</p>\r\n\r\n<p><strong>Q: Do you provide support after delivery?</strong><br>\r\nA: Yes! We provide 3 months free support after delivery. After that, we offer affordable maintenance plans.</p>\r\n\r\n<p><strong>Q: Can you work on my existing project?</strong><br>\r\nA: Absolutely! We can improve, modify, or add features to your existing systems.</p>\r\n\r\n<p><strong>Q: Will I get ownership rights?</strong><br>\r\nA: Yes! You get complete ownership including source code and all rights after final payment.</p>\r\n\r\n<h2>Get Free Consultation</h2>\r\n<p>Ready to start your project? Contact Spitech Web Services today for free consultation. We\'re here to help your business grow with the latest technology solutions.</p>\r\n\r\n<p><strong>Call Us:</strong> +91 XXXXX XXXXX<br>\r\n<strong>Email:</strong> info@spitech.in<br>\r\n<strong>Location:</strong> Bilaspur, Chhattisgarh</p>', '\"[\\\"Google Ads Management\\\",\\\"Facebook Advertising\\\",\\\"Display Advertising\\\",\\\"Remarketing Campaigns\\\",\\\"Ad Copy Writing\\\",\\\"Conversion Optimization\\\"]\"', '+91 9876543210', NULL, NULL, 'active', 4, '2026-03-19 08:08:32', '2026-03-19 08:25:53');

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Bootstrap Icon class e.g., bi bi-code',
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `is_parent` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'true = Parent category, false = Child category',
  `order` int NOT NULL DEFAULT '0',
  `show_in_menu` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Show in sidebar menu',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `slug`, `description`, `icon_class`, `parent_id`, `is_parent`, `order`, `show_in_menu`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Website Development', 'website-development', 'Professional web development services', 'bi bi-code-slash', NULL, 1, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(2, 'PHP', 'php-development', NULL, 'bi bi-filetype-php', 1, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(3, 'Laravel', 'laravel-development', NULL, 'bi bi-filetype-php', 1, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(4, 'WordPress', 'wordpress-development', NULL, 'bi bi-wordpress', 1, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(5, 'React', 'react-development', NULL, 'bi bi-filetype-jsx', 1, 0, 4, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(6, 'Python', 'python-development', NULL, 'bi bi-filetype-py', 1, 0, 5, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(7, 'Digital Marketing', 'digital-marketing', 'Complete digital marketing solutions', 'bi bi-bullseye', NULL, 1, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(8, 'SEO', 'seo-services', NULL, 'bi bi-search', 7, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(9, 'Social Media Marketing', 'social-media-marketing', NULL, 'bi bi-share', 7, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(10, 'Google Ads', 'google-ads', NULL, 'bi bi-google', 7, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(11, 'Lead Generation', 'lead-generation', NULL, 'bi bi-funnel', 7, 0, 4, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(12, 'Design & Development', 'design-development', 'Creative design and development services', 'bi bi-palette', NULL, 1, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(13, 'Web Development', 'web-design-dev', NULL, 'bi bi-laptop', 12, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(14, 'App Development', 'app-design-dev', NULL, 'bi bi-phone', 12, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(15, 'UI/UX Design', 'ui-ux-design', NULL, 'bi bi-brush', 12, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(16, 'Graphic Design & Branding', 'graphic-design-branding', 'Professional graphic design and branding', 'bi bi-pen', NULL, 1, 4, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(17, 'Logo Design', 'logo-design', NULL, 'bi bi-bezier2', 16, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(18, 'Social Media Design', 'social-media-design', NULL, 'bi bi-instagram', 16, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(19, 'Banner Design', 'banner-design', NULL, 'bi bi-image', 16, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(20, 'E-Commerce Solutions', 'ecommerce-solutions', 'Complete ecommerce solutions', 'bi bi-cart', NULL, 1, 5, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(21, 'Shopify', 'shopify-development', NULL, 'bi bi-shop', 20, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(22, 'Magento', 'magento-development', NULL, 'bi bi-box', 20, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(23, 'IT Support', 'it-support', 'Professional IT support services', 'bi bi-headset', NULL, 1, 6, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(24, 'Maintenance', 'it-maintenance', NULL, 'bi bi-tools', 23, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(25, 'Hosting', 'hosting-services', NULL, 'bi bi-hdd-stack', 23, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(26, 'Startup Solutions', 'startup-solutions', 'Complete solutions for startups', 'bi bi-rocket-takeoff', NULL, 1, 7, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(27, 'Startup Setup', 'startup-setup', NULL, 'bi bi-building', 26, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(28, 'CRM / ERP', 'crm-erp', NULL, 'bi bi-database', 26, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(29, 'Bulk SMS Services', 'bulk-sms-services', 'Professional bulk SMS solutions for business communication', 'bi bi-sms', NULL, 1, 8, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(30, 'Promotional SMS', 'promotional-sms', NULL, 'bi bi-megaphone', 29, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(31, 'Transactional SMS', 'transactional-sms', NULL, 'bi bi-envelope-check', 29, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(32, 'OTP SMS Services', 'otp-sms-services', NULL, 'bi bi-shield-check', 29, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(33, 'Bulk SMS Marketing', 'bulk-sms-marketing', NULL, 'bi bi-bullhorn', 29, 0, 4, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(34, 'WhatsApp Solutions', 'whatsapp-solutions', 'Complete WhatsApp business solutions for customer engagement', 'bi bi-whatsapp', NULL, 1, 9, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:12:22'),
(35, 'WhatsApp Business API', 'whatsapp-business-api', NULL, 'bi bi-whatsapp', 34, 0, 1, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(36, 'Blue Tick Verification', 'blue-tick-verification', NULL, 'bi bi-patch-check', 34, 0, 2, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(37, 'Bulk WhatsApp Messaging', 'bulk-whatsapp-messaging', NULL, 'bi bi-send', 34, 0, 3, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(38, 'WhatsApp Automation', 'whatsapp-automation', NULL, 'bi bi-robot', 34, 0, 4, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32'),
(39, 'Chatbot Integration', 'chatbot-integration', NULL, 'bi bi-chat-heart', 34, 0, 5, 1, 'active', '2026-03-19 08:08:32', '2026-03-19 08:08:32');

-- --------------------------------------------------------

--
-- Table structure for table `service_enquiries`
--

CREATE TABLE `service_enquiries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_enquiries`
--

INSERT INTO `service_enquiries` (`id`, `name`, `email`, `phone`, `service_name`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Sachin Dubey', 'digitechno616@gmail.com', '9111717283', 'Website Devlopements', 'test', 1, '2026-03-20 03:44:57', '2026-03-20 04:04:30');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'website_name', 'SpiTech - Software Product & IT Solution Provider', '2026-03-20 02:59:54', '2026-03-23 02:57:19'),
(2, 'website_tagline', 'SpiTech - Software Product & IT Solution Provider', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(3, 'copyright_text', 'SpiTech - Software Product & IT Solution Provider', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(4, 'maintenance_mode', '0', '2026-03-20 02:59:55', '2026-03-20 02:59:55'),
(5, 'debug_mode', '0', '2026-03-20 02:59:55', '2026-03-20 02:59:55'),
(6, 'session_timeout', '120', '2026-03-20 02:59:55', '2026-03-20 02:59:55'),
(7, 'max_file_size', '2048', '2026-03-20 02:59:55', '2026-03-20 02:59:55'),
(8, 'contact_email', 'info@spitech.in', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(9, 'contact_email_alt', 'info@spitech.in', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(10, 'contact_phone', '07752-413572', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(11, 'contact_phone_alt', '8269424219', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(12, 'whatsapp_number', '8269424219', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(13, 'contact_address', '14/178, Samanvaya Bhawan\r\nVidya Nagar, Bilaspur-495001\r\nChhattisgarh, India', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(14, 'facebook_url', 'https://www.facebook.com', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(15, 'instagram_url', 'https://www.instagram.com', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(16, 'youtube_url', 'https://www.youtube.com', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(17, 'linkedin_url', 'https://www.linkedin.com', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(18, 'twitter_url', 'https://www.twitter.com', '2026-03-20 02:59:55', '2026-03-23 02:57:19'),
(19, 'logo', 'admin/logo/1774255280_sp.png', '2026-03-20 02:59:56', '2026-03-23 03:11:20'),
(20, 'admin_panel_title', 'Spitech', '2026-03-21 05:17:24', '2026-03-21 05:18:58'),
(21, 'google_maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.6789!2d82.1593!3d22.0904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjLCsDA1JzI1LjQiTiA4MsKwMDknMzMuNSJF!5e0!3m2!1sen!2sin!4v1234567890', '2026-03-21 23:35:49', '2026-03-21 23:35:49'),
(22, 'google_maps_link', 'https://maps.google.com/?q=14/178+Samanvaya+Bhawan+Vidya+Nagar+Bilaspur', '2026-03-21 23:35:49', '2026-03-21 23:35:49'),
(23, 'office_latitude', '22.0904', '2026-03-21 23:35:49', '2026-03-21 23:35:49'),
(24, 'office_longitude', '82.1593', '2026-03-21 23:35:49', '2026-03-21 23:35:49');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint UNSIGNED NOT NULL,
  `type` enum('image','video','youtube') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_button_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_button_link` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` int NOT NULL DEFAULT '0',
  `icon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`id`, `title`, `value`, `icon`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Years Experience', 12, 'fa-award', 0, 1, '2026-03-19 08:09:00', '2026-03-19 08:09:00'),
(2, 'Happy Clients', 1000, 'fa-users', 1, 1, '2026-03-19 08:09:00', '2026-03-19 08:09:00'),
(3, 'Team Members', 30, 'fa-user-tie', 2, 1, '2026-03-19 08:09:00', '2026-03-19 08:09:00'),
(4, 'Awards Won', 300, 'fa-trophy', 3, 1, '2026-03-19 08:09:00', '2026-03-19 08:09:00'),
(5, 'Industries', 50, 'fa-industry', 4, 1, '2026-03-19 08:09:00', '2026-03-19 08:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `photo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'team',
  `order` int NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `social_links` json DEFAULT NULL,
  `experience_years` int DEFAULT NULL,
  `projects_count` int DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `designation`, `message`, `photo`, `department`, `order`, `is_featured`, `social_links`, `experience_years`, `projects_count`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Anand Dubey', 'Founder & CEO', 'Our mission is to empower businesses through innovative technology solutions. We don\'t just build software – we build lasting partnerships that drive growth and success.', NULL, 'leadership', 1, 1, NULL, 15, 500, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(2, 'Nidhi Dubey', 'Co-Founder & Marketing Head', 'Marketing is not just about selling – it\'s about creating value and building relationships. We combine creativity with data-driven strategies to help our clients stand out.', NULL, 'leadership', 2, 1, NULL, 12, 300, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(3, 'Manish Ananddani', 'Senior Full Stack Developer', 'Code is like poetry - it should be clean, elegant, and meaningful. I believe in writing solutions that are both functional and maintainable.', NULL, 'development', 1, 0, NULL, 8, 150, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(4, 'Sanshkriti', 'UI/UX Designer', 'Design is not just what it looks like and feels like. Design is how it works. I create user experiences that are intuitive and delightful.', NULL, 'design', 1, 0, NULL, 6, 120, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(5, 'Balveer', 'Backend Developer', 'A strong foundation is the key to any successful project. I specialize in building robust backend systems that scale.', NULL, 'development', 2, 0, NULL, 5, 100, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(6, 'Imran', 'Digital Marketing Specialist', 'In the digital age, your online presence is your business card. I help brands tell their story and connect with their audience.', NULL, 'marketing', 1, 0, NULL, 4, 80, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10'),
(7, 'SKD', 'DevOps Engineer', 'Automation is the future of software delivery. I ensure seamless deployments and reliable infrastructure for our applications.', NULL, 'development', 3, 0, NULL, 7, 200, 1, '2026-03-20 06:52:10', '2026-03-20 06:52:10');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint UNSIGNED NOT NULL,
  `type` enum('video','text') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `use_default_thumbnail` tinyint(1) NOT NULL DEFAULT '1',
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `type`, `name`, `designation`, `description`, `video_url`, `video_id`, `thumbnail`, `use_default_thumbnail`, `image`, `rating`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(2, 'video', 'John Doe', 'CEO at TechCorp', 'Amazing experience working with SpiTech! They delivered our project beyond expectations.', 'https://www.youtube.com/watch?v=Jw7s42Op2ao', 'Jw7s42Op2ao', NULL, 1, NULL, 5, 1, 1, '2026-03-21 23:45:56', '2026-03-21 23:47:11'),
(3, 'video', 'Namita', 'Chairman', 'Amazing experience working with SpiTech! They delivered our project beyond expectations.', 'https://www.youtube.com/watch?v=Eu1E0LZFN50', 'Eu1E0LZFN50', NULL, 1, NULL, 5, 1, 3, '2026-03-21 23:49:36', '2026-03-21 23:49:36'),
(4, 'video', 'Sachin Dubey', 'Software Engineer', 'Employee Success Story', 'https://youtu.be/RgNzIBuxPEA?si=AbIt7s6Ta8m5qgED', 'RgNzIBuxPEA', NULL, 1, NULL, 5, 1, 4, '2026-03-21 23:50:18', '2026-03-21 23:50:18');

-- --------------------------------------------------------

--
-- Table structure for table `tools`
--

CREATE TABLE `tools` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icon_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tools`
--

INSERT INTO `tools` (`id`, `name`, `slug`, `description`, `icon_class`, `logo`, `category`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'React', 'react', 'JavaScript library for building user interfaces', 'bi bi-filetype-jsx', NULL, 'Frontend', 1, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(2, 'Vue.js', 'vuejs', 'Progressive JavaScript framework', 'bi bi-filetype-js', NULL, 'Frontend', 2, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(3, 'Bootstrap', 'bootstrap', 'Frontend framework for responsive web design', 'bi bi-bootstrap', NULL, 'Frontend', 3, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(4, 'Laravel', 'laravel', 'PHP framework for web artisans', 'bi bi-filetype-php', NULL, 'Backend', 4, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(5, 'Node.js', 'nodejs', 'JavaScript runtime built on Chrome\'s V8 engine', 'bi bi-node-plus', NULL, 'Backend', 5, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(6, 'Python', 'python', 'Programming language for general-purpose programming', 'bi bi-filetype-py', NULL, 'Backend', 6, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(7, 'MySQL', 'mysql', 'Open-source relational database management system', 'bi bi-database', NULL, 'Database', 7, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(8, 'PostgreSQL', 'postgresql', 'Advanced open-source relational database', 'bi bi-database-fill', NULL, 'Database', 8, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(9, 'MongoDB', 'mongodb', 'Document-oriented NoSQL database', 'bi bi-collection', NULL, 'Database', 9, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(10, 'Git', 'git', 'Distributed version control system', 'bi bi-git', NULL, 'DevOps', 10, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(11, 'Docker', 'docker', 'Platform for developing, shipping, and running applications in containers', 'bi bi-box-seam', NULL, 'DevOps', 11, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07'),
(12, 'AWS', 'aws', 'Amazon Web Services cloud platform', 'bi bi-cloud', NULL, 'Cloud', 12, 1, '2026-03-20 05:26:07', '2026-03-20 05:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `profile_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `city` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `gender`, `date_of_birth`, `profile_image`, `role`, `status`, `address`, `city`, `state`, `country`, `pincode`, `bio`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sachin Dubey', 'admin@spitech.in', '+91 9876543210', NULL, NULL, NULL, 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$xa1HqC3U1EL849JEqREy3u/UWFzZ0KTA9t0D1at./1pAYdZQxBRkW', NULL, '2026-03-19 08:08:31', '2026-03-21 05:20:37'),
(2, 'Super Admin', 'superadmin@admin.com', '+91 9876543210', NULL, NULL, NULL, 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '$2y$10$bItmBP3zuyVjaa4jYT0creyVH14c1Qtgajs.dR4mRNoYu3VeW434a', NULL, '2026-03-23 02:46:22', '2026-03-23 02:46:22');

-- --------------------------------------------------------

--
-- Table structure for table `workings`
--

CREATE TABLE `workings` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_login_logs_user_id_index` (`user_id`),
  ADD KEY `admin_login_logs_ip_address_index` (`ip_address`),
  ADD KEY `admin_login_logs_login_at_index` (`login_at`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  ADD KEY `blog_posts_slug_index` (`slug`),
  ADD KEY `blog_posts_is_published_index` (`is_published`),
  ADD KEY `blog_posts_published_at_index` (`published_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `industries`
--
ALTER TABLE `industries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `industries_slug_unique` (`slug`);

--
-- Indexes for table `internship_applications`
--
ALTER TABLE `internship_applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jobs_slug_unique` (`slug`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_applications_job_id_foreign` (`job_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partners`
--
ALTER TABLE `partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_index` (`category_id`),
  ADD KEY `products_status_index` (`status`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_categories_slug_unique` (`slug`),
  ADD KEY `product_categories_parent_id_index` (`parent_id`),
  ADD KEY `product_categories_is_parent_index` (`is_parent`),
  ADD KEY `product_categories_status_index` (`status`),
  ADD KEY `product_categories_order_index` (`order`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`),
  ADD KEY `services_category_id_index` (`category_id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_categories_slug_unique` (`slug`),
  ADD KEY `service_categories_parent_id_index` (`parent_id`),
  ADD KEY `service_categories_is_parent_index` (`is_parent`),
  ADD KEY `service_categories_status_index` (`status`),
  ADD KEY `service_categories_order_index` (`order`);

--
-- Indexes for table `service_enquiries`
--
ALTER TABLE `service_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stats_is_active_index` (`is_active`),
  ADD KEY `stats_order_index` (`order`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tools`
--
ALTER TABLE `tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tools_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `workings`
--
ALTER TABLE `workings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `industries`
--
ALTER TABLE `industries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `internship_applications`
--
ALTER TABLE `internship_applications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `partners`
--
ALTER TABLE `partners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `service_enquiries`
--
ALTER TABLE `service_enquiries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tools`
--
ALTER TABLE `tools`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `workings`
--
ALTER TABLE `workings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
