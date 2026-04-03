@extends('frontend.layouts.app')

@section('title', 'Our Culture - Life at SpiTech | Work Environment & Values')
@section('description', 'Discover the vibrant culture at SpiTech - where innovation meets collaboration. Explore our work environment, learning opportunities, team events, diversity initiatives, and CSR activities.')
@section('keywords', 'Company Culture, Work Environment, Team Building, Learning Development, Diversity Inclusion, CSR Activities, Employee Engagement, SpiTech Culture')

@push('styles')
<style>
    :root {
        --culture-primary: #0e3556;
        --culture-secondary: #588157;
        --culture-accent: #ffc107;
    }
    
    .culture-hero {
        background: linear-gradient(135deg, var(--culture-primary) 0%, #1a4a6e 100%);
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
        color: #fff;
    }
    
    .culture-hero::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 50%;
        height: 100%;
        background: radial-gradient(circle, rgba(255,193,7,0.1) 0%, transparent 70%);
        border-radius: 50% 0 0 50%;
    }
    
    .culture-hero-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.2;
    }
    
    .culture-hero-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 700px;
        line-height: 1.8;
    }
    
    /* Tab Container */
    .culture-tabs-container {
        background: #fff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        border-radius: 20px;
        overflow: hidden;
        margin: -60px auto 60px;
        position: relative;
        z-index: 10;
        max-width: 1200px;
    }
    
    /* Tab Navigation */
    .culture-tab-nav {
        display: flex;
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: var(--culture-secondary) #f1f1f1;
    }
    
    .culture-tab-btn {
        flex: 1;
        min-width: 150px;
        padding: 20px 25px;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        color: #666;
        position: relative;
        white-space: nowrap;
        font-size: 1rem;
    }
    
    .culture-tab-btn:hover {
        background: rgba(88,129,87,0.05);
        color: var(--culture-secondary);
    }
    
    .culture-tab-btn.active {
        color: var(--culture-secondary);
        background: #fff;
    }
    
    .culture-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--culture-secondary);
    }
    
    .culture-tab-btn i {
        margin-right: 8px;
        font-size: 1.1rem;
    }
    
    /* Tab Content */
    .culture-tab-content {
        display: none;
        animation: fadeInTab 0.4s ease;
    }
    
    .culture-tab-content.active {
        display: block;
    }
    
    @keyframes fadeInTab {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .tab-section {
        padding: 60px 40px;
    }
    
    .tab-header {
        text-align: center;
        margin-bottom: 50px;
    }
    
    .tab-badge {
        display: inline-block;
        padding: 8px 20px;
        background: rgba(88,129,87,0.1);
        color: var(--culture-secondary);
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .tab-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--culture-primary);
        margin-bottom: 20px;
    }
    
    .tab-description {
        font-size: 1.1rem;
        color: #666;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.8;
    }
    
    /* Cards Grid */
    .culture-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }
    
    .culture-card {
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .culture-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        border-color: var(--culture-secondary);
    }
    
    .culture-card-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--culture-secondary), #3d5a3d);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 1.5rem;
        color: #fff;
    }
    
    .culture-card-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--culture-primary);
        margin-bottom: 12px;
    }
    
    .culture-card-text {
        color: #666;
        line-height: 1.7;
    }
    
    /* Timeline for Events */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    
    .event-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        padding: 25px;
        border-radius: 16px;
        border-left: 4px solid var(--culture-secondary);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .event-card:hover {
        transform: translateX(5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .event-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--culture-primary);
        margin-bottom: 8px;
    }
    
    .event-card-frequency {
        color: var(--culture-secondary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 10px;
        display: inline-block;
        padding: 4px 12px;
        background: rgba(88,129,87,0.1);
        border-radius: 50px;
    }
    
    .event-card-text {
        color: #666;
        line-height: 1.6;
    }
    
    /* Stats */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 50px;
    }
    
    .stat-box {
        text-align: center;
        padding: 25px;
        background: linear-gradient(135deg, var(--culture-primary), #1a4a6e);
        border-radius: 16px;
        color: #fff;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.95rem;
        opacity: 0.9;
    }
    
    /* CTA */
    .culture-cta {
        background: linear-gradient(135deg, var(--culture-primary) 0%, #1a4a6e 100%);
        padding: 60px 40px;
        text-align: center;
        color: #fff;
        margin-top: 40px;
    }
    
    .culture-cta-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    .culture-cta-text {
        font-size: 1rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.8;
    }
    
    .culture-cta-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-culture-primary {
        background: var(--culture-accent);
        color: var(--culture-primary);
        padding: 14px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-culture-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255,193,7,0.4);
    }
    
    .btn-culture-outline {
        background: transparent;
        color: #fff;
        border: 2px solid #fff;
        padding: 14px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-culture-outline:hover {
        background: #fff;
        color: var(--culture-primary);
        transform: translateY(-3px);
    }
    
    @media (max-width: 768px) {
        .culture-hero-title {
            font-size: 2rem;
        }
        
        .culture-tab-btn {
            min-width: 120px;
            padding: 15px 15px;
            font-size: 0.9rem;
        }
        
        .tab-section {
            padding: 40px 20px;
        }
        
        .tab-title {
            font-size: 1.8rem;
        }
        
        .culture-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<!--==============================
    Culture Hero Section
============================== -->
<section class="culture-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-10">
                <h1 class="culture-hero-title "  style="color:white; font-size: 20px;">Life at SpiTech</h1>
                <p class="culture-hero-subtitle" style="color:white; font-size: 15px;">
                    Where innovation meets collaboration. Discover a workplace that celebrates diversity, 
                    fosters growth, and creates lasting impact through people-first culture.
                </p>
            </div>
        </div>
    </div>
</section>

<!--==============================
    Culture Tabs Container
============================== -->
<div class="container">
    <div class="culture-tabs-container">
        <!-- Tab Navigation -->
        <div class="culture-tab-nav">
            <button class="culture-tab-btn active" data-tab="environment">
                <i class="fas fa-laptop-code"></i> Environment
            </button>
            <button class="culture-tab-btn" data-tab="learning">
                <i class="fas fa-book-reader"></i> Learning & Development
            </button>
            <button class="culture-tab-btn" data-tab="events">
                <i class="fas fa-users"></i> Team Events
            </button>
            <button class="culture-tab-btn" data-tab="diversity">
                <i class="fas fa-hands-helping"></i> Diversity & Inclusion
            </button>
            <button class="culture-tab-btn" data-tab="csr">
                <i class="fas fa-leaf"></i> CSR Activities
            </button>
        </div>
        
        <!-- Tab 1: Work Environment -->
        <div id="environment" class="culture-tab-content active">
            <div class="tab-section">
                
                
                <div class="culture-grid">
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3 class="culture-card-title">Modern Office Space</h3>
                        <p class="culture-card-text">
                            State-of-the-art infrastructure with ergonomic workstations, natural lighting, and 
                            collaborative zones that foster creativity and productivity.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="culture-card-title">Flexible Hours</h3>
                        <p class="culture-card-text">
                            Work-life balance that matters. Choose your hours and work in a way that suits 
                            your lifestyle while maintaining excellence.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h3 class="culture-card-title">Remote Options</h3>
                        <p class="culture-card-text">
                            Hybrid work models that give you the flexibility to work from anywhere while 
                            staying connected with our amazing team.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3 class="culture-card-title">Wellness Programs</h3>
                        <p class="culture-card-text">
                            Mental and physical wellness initiatives, yoga sessions, meditation rooms, and 
                            health checkups to keep you at your best.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <h3 class="culture-card-title">Recreation Zones</h3>
                        <p class="culture-card-text">
                            Game rooms, coffee bars, and relaxation areas where you can unwind, recharge, 
                            and connect with colleagues outside of work.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-wifi"></i>
                        </div>
                        <h3 class="culture-card-title">Tech-Enabled Workspace</h3>
                        <p class="culture-card-text">
                            Latest tools, high-speed connectivity, smart meeting rooms, and cutting-edge 
                            technology to empower your work.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 2: Learning & Development -->
        <div id="learning" class="culture-tab-content">
            <div class="tab-section">
               
                
                <div class="culture-grid">
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h3 class="culture-card-title">Training Programs</h3>
                        <p class="culture-card-text">
                            Regular technical workshops, soft skills training, and certification programs 
                            to keep you ahead of the curve.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h3 class="culture-card-title">Mentorship</h3>
                        <p class="culture-card-text">
                            One-on-one mentoring with industry experts who guide your career path and 
                            help you achieve your professional goals.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3 class="culture-card-title">Online Learning</h3>
                        <p class="culture-card-text">
                            Access to premium learning platforms like Udemy, Coursera, and LinkedIn 
                            Learning for self-paced skill development.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3 class="culture-card-title">Leadership Development</h3>
                        <p class="culture-card-text">
                            Specialized programs to nurture leadership qualities and prepare you for 
                            management roles and greater responsibilities.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <h3 class="culture-card-title">Conference Sponsorships</h3>
                        <p class="culture-card-text">
                            We sponsor your attendance at industry conferences, seminars, and tech 
                            meetups to expand your knowledge and network.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="culture-card-title">Career Growth Paths</h3>
                        <p class="culture-card-text">
                            Clear progression frameworks with regular performance reviews and 
                            opportunities for rapid advancement based on merit.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 3: Team Events -->
        <div id="events" class="culture-tab-content">
            <div class="tab-section">
               
                
                <div class="events-grid">
                    <div class="event-card">
                        <h3 class="event-card-title">Annual Retreat</h3>
                        <span class="event-card-frequency">Once a Year</span>
                        <p class="event-card-text">
                            Multi-day offsite retreat with team activities, workshops, adventure sports, 
                            and unforgettable experiences at exotic destinations.
                        </p>
                    </div>
                    
                    <div class="event-card">
                        <h3 class="event-card-title">Festival Celebrations</h3>
                        <span class="event-card-frequency">Throughout the Year</span>
                        <p class="event-card-text">
                            Diwali parties, Christmas gatherings, Eid celebrations - we honor all festivals 
                            with traditional fervor, delicious food, and cultural programs.
                        </p>
                    </div>
                    
                    <div class="event-card">
                        <h3 class="event-card-title">Team Outings</h3>
                        <span class="event-card-frequency">Monthly</span>
                        <p class="event-card-text">
                            Movie nights, escape rooms, bowling tournaments, picnics, and adventure 
                            activities that bring teams closer together.
                        </p>
                    </div>
                    
                    <div class="event-card">
                        <h3 class="event-card-title">Hackathons</h3>
                        <span class="event-card-frequency">Quarterly</span>
                        <p class="event-card-text">
                            24-hour innovation challenges where teams collaborate on creative projects, 
                            compete for prizes, and push technological boundaries.
                        </p>
                    </div>
                    
                    <div class="event-card">
                        <h3 class="event-card-title">Birthday Celebrations</h3>
                        <span class="event-card-frequency">Every Month</span>
                        <p class="event-card-text">
                            Monthly birthday bashes with cakes, games, gifts, and lots of fun to make 
                            each team member feel special and valued.
                        </p>
                    </div>
                    
                    <div class="event-card">
                        <h3 class="event-card-title">Sports Tournaments</h3>
                        <span class="event-card-frequency">Bi-Annual</span>
                        <p class="event-card-text">
                            Cricket matches, football tournaments, badminton championships, and indoor 
                            games that promote healthy competition and teamwork.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 4: Diversity & Inclusion -->
        <div id="diversity" class="culture-tab-content">
            <div class="tab-section">
               
                
                <div class="culture-grid">
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-venus-mars"></i>
                        </div>
                        <h3 class="culture-card-title">Gender Equality</h3>
                        <p class="culture-card-text">
                            Equal opportunities, equal pay, and a supportive environment for all genders 
                            with women leadership programs and parental benefits.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-globe-americas"></i>
                        </div>
                        <h3 class="culture-card-title">Cultural Diversity</h3>
                        <p class="culture-card-text">
                            Team members from 15+ states across India, celebrating different languages, 
                            traditions, and cultural backgrounds.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-universal-access"></i>
                        </div>
                        <h3 class="culture-card-title">Accessibility</h3>
                        <p class="culture-card-text">
                            Wheelchair accessible offices, assistive technologies, and accommodations for 
                            differently-abled team members.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-pride"></i>
                        </div>
                        <h3 class="culture-card-title">LGBTQ+ Inclusion</h3>
                        <p class="culture-card-text">
                            Safe, affirming workplace with non-discrimination policies, gender-neutral 
                            facilities, and pride month celebrations.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3 class="culture-card-title">Neurodiversity</h3>
                        <p class="culture-card-text">
                            Support for different cognitive styles, quiet workspaces, flexible arrangements, 
                            and understanding for neurodiverse individuals.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="culture-card-title">Employee Resource Groups</h3>
                        <p class="culture-card-text">
                            Affinity groups, women's forums, cultural associations, and peer support 
                            networks that build community and belonging.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tab 5: CSR Activities -->
        <div id="csr" class="culture-tab-content">
            <div class="tab-section">
              
                
                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Community Projects</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Lives Impacted</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Trees Planted</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Volunteer Hours</div>
                    </div>
                </div>
                
                <div class="culture-grid">
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="culture-card-title">Education Support</h3>
                        <p class="culture-card-text">
                            Sponsoring education for underprivileged children, providing scholarships, 
                            books, uniforms, and digital devices for online learning.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-tree"></i>
                        </div>
                        <h3 class="culture-card-title">Environmental Initiatives</h3>
                        <p class="culture-card-text">
                            Tree plantation drives, plastic-free campaigns, e-waste recycling, and carbon 
                            footprint reduction efforts for a greener future.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-hand-holding-medical"></i>
                        </div>
                        <h3 class="culture-card-title">Healthcare Camps</h3>
                        <p class="culture-card-text">
                            Free medical checkup camps in rural areas, blood donation drives, health 
                            awareness programs, and pandemic relief efforts.
                        </p>
                    </div>
                    
                    <div class="culture-card">
                        <div class="culture-card-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="culture-card-title">Skill Development</h3>
                        <p class="culture-card-text">
                            Free coding workshops for students, digital literacy programs, and vocational 
                            training to empower youth with employable skills.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- CTA -->
            <div class="culture-cta">
                <h2 class="culture-cta-title">Be Part of Our Culture</h2>
                <p class="culture-cta-text">
                    Ready to join a workplace that values you, grows you, and celebrates your uniqueness? 
                    Explore open positions and start your journey with us today.
                </p>
                <div class="culture-cta-buttons">
                    <a href="{{ route('careers') }}" class="btn-culture-primary">
                        <i class="fas fa-rocket"></i> View Open Positions
                    </a>
                    <a href="{{ route('contact') }}" class="btn-culture-outline">
                        <i class="fas fa-envelope"></i> Get in Touch
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tab Switching Logic
    document.querySelectorAll('.culture-tab-btn').forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and contents
            document.querySelectorAll('.culture-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.culture-tab-content').forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button and target content
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
    
    // Animate cards on tab switch
    function animateCards(tabId) {
        const cards = document.querySelectorAll(`#${tabId} .culture-card, #${tabId} .event-card`);
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 50);
        });
    }
    
    // Initial animation for first tab
    animateCards('environment');
    
    // Add animation when switching tabs
    document.querySelectorAll('.culture-tab-btn').forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(() => {
                animateCards(this.getAttribute('data-tab'));
            }, 50);
        });
    });
</script>
@endpush
