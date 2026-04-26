@extends('frontend.layouts.app')

@section('title', 'Our Team - SpiTech Web Services | Meet Our Amazing Team')
@section('description', 'Meet the talented professionals at SpiTech Web Services - developers, designers, marketers, and leaders working together to deliver exceptional IT solutions.')
@section('keywords', 'SpiTech Team, IT Professionals, Developers, Designers, Marketing Team, Bilaspur')

@section('content')

@php
    $breadcrumbPage = 'our-team';
@endphp
@include('frontend.partials.breadcrumb')

<!--==============================
    Main Team Content (Dynamic from Database)
============================== -->
@php
    $teamMembers = \App\Models\TeamMember::where('is_active', true)
        ->orderBy('order')
        ->get();
    
    $leadership = $teamMembers->filter(fn($m) => $m->is_featured);
    // All non-leadership team members in one section, ordered by 'order' field
    $otherTeamMembers = $teamMembers->filter(fn($m) => !$m->is_featured);
@endphp

<!--==============================
    Main Team Content
============================== -->
<section class="about-section" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%); padding: 100px 0;">
    <div class="container">
        
        
        <!-- Leadership Section -->
        <div style="margin-bottom: 100px;">
            <div class="department-header" style="text-align: center; margin-bottom: 60px;">
                <h3 class="department-title" style="font-size: 36px; font-weight: 800; color: #0e3556; margin-bottom: 0px; position: relative; display: inline-block;">Leadership</h3>
                <div style="width: 80px; height: 4px; background: linear-gradient(90deg, #0e3556 0%, #var(--theme-color2) 100%); margin: 0px auto 0; border-radius: 2px;"></div>
                <p style="color: #666; margin-top: 20px; font-size: 18px;">Visionary leaders guiding our journey to success</p>
            </div>
            
            @if($leadership->count() > 0)
                @foreach($leadership as $index => $leader)
                <div style="margin-bottom: 80px;">
                    <div class="leadership-card" style="display: flex; gap: 50px; align-items: stretch; background: #fff; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 60px rgba(14,53,86,0.1); border: 2px solid rgba(14,53,86,0.05); {{ $index % 2 === 1 ? 'flex-direction: row-reverse;' : '' }}">
                        <div class="leadership-img-wrapper" style="flex: 0 0 45%; position: relative; overflow: hidden; min-height: 500px;">
                            <img src="{{ $leader->photo ? asset('storage/' . $leader->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($leader->name) . '&size=800&background=0e3556&color=fff' }}" alt="{{ $leader->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(14,53,86,0.7) 0%, rgba(14,53,86,0.3) 100%);"></div>
                            <div style="position: absolute; bottom: 40px; left: 40px; right: 40px; color: white;">
                                <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 0px; border: 2px solid rgba(255,255,255,0.3);">
                                    <i class="bi bi-chat-quote-fill" style="font-size: 30px; color: #fff;"></i>
                                </div>
                                <h4 style="font-size: 18px; color: #fff; font-weight: 800; margin-bottom: 10px; text-shadow: 0 4px 8px rgba(0,0,0,0.3);">{{ $leader->name }}</h4>
                                <p style="font-size: 18px; font-weight: 600; opacity: 0.95; margin: 0;">{{ $leader->designation }}</p>
                            </div>
                        </div>
                        <div class="leadership-content" style="flex: 1; padding: 60px 50px; display: flex; flex-direction: column; justify-content: center;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #0e3556; margin-bottom: 25px;">{{ $leader->experience_years ? 'Expert Leadership' : 'Building Excellence' }}</h3>
                            @if($leader->message)
                            <p style="font-size: 18px; line-height: 1.9; color: #555; margin-bottom: 30px; font-style: italic;">
                                "{{ $leader->message }}"
                            </p>
                            @endif
                            @if($leader->experience_years || $leader->projects_count)
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; margin-top: 30px;">
                                @if($leader->experience_years)
                                <div style="padding: 25px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 16px; border-left: 4px solid #0e3556;">
                                    <div style="font-size: 42px; font-weight: 800; color: #0e3556; line-height: 1; margin-bottom: 8px;">{{ $leader->experience_years }}+</div>
                                    <div style="font-size: 14px; color: #666; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Years Experience</div>
                                </div>
                                @endif
                                @if($leader->projects_count)
                                <div style="padding: 25px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 16px; border-left: 4px solid var(--theme-color2);">
                                    <div style="font-size: 42px; font-weight: 800; color: var(--theme-color2); line-height: 1; margin-bottom: 8px;">{{ $leader->projects_count }}+</div>
                                    <div style="font-size: 14px; color: #666; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Projects Delivered</div>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            @else
            <p style="text-align: center; color: #999; font-size: 18px;">No leadership team members available.</p>
            @endif
        </div>
        
        <!-- Our Team (All non-leadership members in one section) -->
        @if($otherTeamMembers->count() > 0)
        <div class="department-section" style="margin: 80px 0;">
            <div class="department-header" style="text-align: center; margin-bottom: 60px;">
                <h3 class="department-title" style="font-size: 36px; font-weight: 800; color: #0e3556; margin-bottom: 0px; position: relative; display: inline-block;">Our Team</h3>
                <div style="width: 80px; height: 4px; background: linear-gradient(90deg, #0e3556 0%, #var(--theme-color2) 100%); margin: 0px auto 0; border-radius: 2px;"></div>
                <p style="color: #666; margin-top: 20px; font-size: 18px;">Valued members of the SpiTech family</p>
            </div>
            
            <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 40px; margin: 40px 0;">
                @foreach($otherTeamMembers as $member)
                <div class="team-member" style="background: #fff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 40px rgba(14,53,86,0.08); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); text-align: center; border: 2px solid rgba(14,53,86,0.05);">
                    <div class="team-photo" style="position: relative; height: 320px; overflow: hidden; background: linear-gradient(135deg, #0e3556 0%, #1a4a7a 100%);">
                        <img src="{{ $member->photo ? asset('storage/' . $member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($member->name) . '&size=800&background=0e3556&color=fff' }}" alt="{{ $member->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(14,53,86,0.9) 0%, transparent 100%); padding: 40px 20px 20px;">
                            <div class="team-social" style="display: flex; justify-content: center; gap: 12px; opacity: 0; transform: translateY(20px); transition: all 0.4s ease;">
                                @if($member->linkedin)
                                <a href="{{ $member->linkedin }}" target="_blank" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; border: 2px solid rgba(255,255,255,0.3); transition: all 0.3s ease;"><i class="bi bi-linkedin"></i></a>
                                @endif
                                @if($member->github)
                                <a href="{{ $member->github }}" target="_blank" style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; text-decoration: none; border: 2px solid rgba(255,255,255,0.3); transition: all 0.3s ease;"><i class="bi bi-github"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="team-info" style="padding: 30px;">
                        <h4 class="team-name" style="font-size: 22px; font-weight: 700; color: #0e3556; margin-bottom: 8px;">{{ $member->name }}</h4>
                        <p class="team-role" style="font-size: 16px; color: var(--theme-color2); font-weight: 600; margin-bottom: 15px;">{{ $member->designation }}</p>
                        @if($member->message)
                        <p class="team-bio" style="font-size: 15px; line-height: 1.7; color: #666; font-style: italic;">"{{ $member->message }}"</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    
    </div>
</section>

@push('styles')
<style>
    .leadership-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(14,53,86,0.15);
    }
    
    .team-member:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 60px rgba(14,53,86,0.15);
    }
    
    .team-member:hover .team-social {
        opacity: 1;
        transform: translateY(0);
    }
    
    @media (max-width: 991px) {
        .leadership-card {
            flex-direction: column !important;
        }
        
        .leadership-img-wrapper {
            flex: 0 0 auto !important;
            height: 400px !important;
        }
    }
</style>
@endpush

@endsection
