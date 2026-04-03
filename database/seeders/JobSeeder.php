<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Job;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Senior PHP Developer',
                'slug' => 'senior-php-developer',
                'job_type' => 'Full-time',
                'location' => 'Bilaspur',
                'department' => 'Technology',
                'experience_level' => 'Senior',
                'min_salary' => 6.00,
                'max_salary' => 10.00,
                'description' => "We are looking for an experienced PHP Developer to join our growing team. The ideal candidate will have strong expertise in PHP, Laravel framework, and modern web development practices.\n\nAs a Senior PHP Developer, you will be responsible for designing, coding, and modifying websites or web applications according to client specifications. You will also be involved in the entire application life cycle from concept formulation to deployment.",
                'responsibilities' => "• Design, build, and maintain efficient, reusable, and reliable PHP code\n• Integration of data storage solutions\n• Develop back-end components\n• Connect applications with third-party web services\n• Support front-end developers by integrating their work with server-side logic\n• Implement security and data protection measures\n• Troubleshoot and debug applications\n• Perform performance tests and optimize applications",
                'requirements' => "• Proven experience as PHP Developer (5+ years)\n• Strong understanding of OOP principles and design patterns\n• Proficient understanding of code versioning tools (Git)\n• Good knowledge of relational databases (MySQL, PostgreSQL)\n• Experience with PHP frameworks (Laravel, CodeIgniter)\n• Familiarity with SQL/NoSQL databases\n• Understanding of MVC design patterns\n• Basic understanding of front-end technologies (HTML, CSS, JavaScript)",
                'benefits' => "• Competitive salary package\n• Health insurance\n• Flexible working hours\n• Professional development opportunities\n• Friendly and collaborative work environment\n• Modern office facilities\n• Team outings and events",
                'vacancies' => 2,
                'deadline' => date('Y-m-d', strtotime('+30 days')),
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Digital Marketing Executive',
                'slug' => 'digital-marketing-executive',
                'job_type' => 'Full-time',
                'location' => 'Bilaspur',
                'department' => 'Marketing',
                'experience_level' => 'Mid-Level',
                'min_salary' => 3.00,
                'max_salary' => 5.00,
                'description' => "We are seeking a creative and analytical Digital Marketing Executive to develop and implement marketing campaigns across various digital channels. The successful candidate will help us build brand awareness and drive customer engagement.\n\nYou will be responsible for managing our online presence, creating content strategies, and analyzing campaign performance to optimize results.",
                'responsibilities' => "• Develop and execute digital marketing campaigns\n• Manage social media accounts and create engaging content\n• Optimize website content for search engines (SEO)\n• Create and manage PPC advertising campaigns\n• Monitor and analyze campaign performance metrics\n• Prepare reports on digital marketing performance\n• Identify trends and insights to optimize spending and performance\n• Collaborate with designers and content creators",
                'requirements' => "• Bachelor's degree in Marketing, Business, or related field (3-5 years experience)\n• Proven experience in digital marketing role\n• Strong knowledge of SEO, SEM, and social media platforms\n• Experience with Google Analytics and Google Ads\n• Excellent copywriting and content creation skills\n• Analytical mindset with ability to interpret data\n• Knowledge of email marketing platforms\n• Creative thinking and problem-solving abilities",
                'benefits' => "• Attractive salary with performance bonuses\n• Health and wellness benefits\n• Creative work environment\n• Learning and development budget\n• Latest marketing tools and software\n• Work-life balance\n• Career growth opportunities",
                'vacancies' => 1,
                'deadline' => date('Y-m-d', strtotime('+25 days')),
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'UI/UX Designer',
                'slug' => 'ui-ux-designer',
                'job_type' => 'Full-time',
                'location' => 'Remote',
                'department' => 'Design',
                'experience_level' => 'Junior',
                'min_salary' => 2.50,
                'max_salary' => 4.00,
                'description' => "We're looking for a talented UI/UX Designer to create beautiful and functional digital experiences. You'll work on web and mobile applications, ensuring intuitive navigation and visually appealing interfaces.\n\nThe ideal candidate has a strong portfolio demonstrating user-centered design principles and proficiency in modern design tools.",
                'responsibilities' => "• Create wireframes, prototypes, and high-fidelity mockups\n• Conduct user research and usability testing\n• Design user interfaces for web and mobile applications\n• Develop and maintain design systems and style guides\n• Collaborate with developers to ensure design implementation\n• Gather and evaluate user feedback\n• Stay updated with latest design trends and best practices\n• Present design concepts to stakeholders",
                'requirements' => "• Bachelor's degree in Design, HCI, or related field (1-3 years experience)\n• Strong portfolio showcasing UI/UX design projects\n• Proficiency in Figma, Adobe XD, or Sketch\n• Knowledge of Adobe Creative Suite (Photoshop, Illustrator)\n• Understanding of user-centered design principles\n• Basic HTML/CSS knowledge is a plus\n• Excellent communication and presentation skills\n• Ability to work independently and in teams",
                'benefits' => "• Remote work flexibility\n• Competitive compensation\n• Creative freedom\n• Access to premium design tools\n• Online learning subscriptions\n• Collaborative team culture\n• Regular design workshops",
                'vacancies' => 1,
                'deadline' => date('Y-m-d', strtotime('+20 days')),
                'is_active' => true,
                'order' => 3,
            ],
            [
                'title' => 'Web Development Intern',
                'slug' => 'web-development-intern',
                'job_type' => 'Internship',
                'location' => 'Bilaspur',
                'department' => 'Technology',
                'experience_level' => 'Fresher',
                'min_salary' => 10000,
                'max_salary' => 15000,
                'description' => "Exciting internship opportunity for aspiring Web Developers! This 6-month internship program will provide hands-on experience in modern web development technologies and practices.\n\nYou'll work alongside experienced developers, contribute to real projects, and learn industry best practices. Successful interns may receive full-time employment offers.",
                'responsibilities' => "• Assist in developing web applications using PHP/Laravel\n• Write clean, maintainable code under supervision\n• Participate in code reviews and team meetings\n• Debug and troubleshoot issues\n• Learn and apply best practices in web development\n• Document code and technical processes\n• Collaborate with team members on project tasks\n• Continuously learn new technologies and frameworks",
                'requirements' => "• Currently pursuing or recently completed B.Tech/MCA in Computer Science\n• Basic knowledge of PHP, HTML, CSS, and JavaScript\n• Familiarity with MySQL or other databases\n• Eagerness to learn and grow as a developer\n• Good problem-solving skills\n• Ability to work collaboratively in a team\n• Strong communication skills\n• Portfolio or GitHub projects (preferred but not required)",
                'benefits' => "• Monthly stipend\n• Mentorship from senior developers\n• Real-world project experience\n• Certificate of completion\n• Opportunity for PPO (Pre-Placement Offer)\n• Flexible learning schedule\n• Access to online courses\n• Friendly work environment",
                'vacancies' => 3,
                'deadline' => date('Y-m-d', strtotime('+15 days')),
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}
