@extends('layouts.app')

@section('title', 'About Us | LuxeDrive')

@section('content')
<section style="background: var(--bg-light); padding-top: 140px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 class="title-large">About <span>LuxeDrive</span></h1>
        <p class="subtitle">Defining the future of luxury mobility since 2010.</p>
    </div>
</section>

<section id="about" style="background: var(--light);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="{{ asset('images/hero_v3.png') }}" class="img-fluid" style="border-radius: 30px; box-shadow: 0 30px 60px rgba(0,0,0,0.2);" alt="LuxeDrive">
                    <div style="position: absolute; bottom: -30px; right: 30px; background: var(--primary); color: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 15px 30px var(--primary-glow);">
                        <h4 style="margin: 0; font-weight: 900; font-size: 36px;">15+</h4>
                        <p style="margin: 0; font-size: 14px; font-weight: 700; text-transform: uppercase;">Years Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 style="font-weight: 900; font-size: 42px; line-height: 1.1; margin-bottom: 30px;">{{ $siteSettings['about_title'] ?? 'The Most Exclusive Fleet in the World.' }}</h2>
                <p style="color: var(--text-secondary); margin-bottom: 30px;">{{ $siteSettings['about_content'] ?? 'At LuxeDrive, we don\'t just rent cars; we provide an entrance.' }}</p>
                
                <div class="row">
                    <div class="col-sm-6 mb-4">
                        <h5 style="font-weight: 800;"><i class="fas fa-gem" style="color: var(--primary); margin-right: 10px;"></i> Heritage</h5>
                        <p style="font-size: 14px; color: var(--text-secondary);">A decade of serving the world's most discerning travelers.</p>
                    </div>
                    <div class="col-sm-6 mb-4">
                        <h5 style="font-weight: 800;"><i class="fas fa-award" style="color: var(--primary); margin-right: 10px;"></i> Awards</h5>
                        <p style="font-size: 14px; color: var(--text-secondary);">Voted #1 luxury car rental service for 5 consecutive years.</p>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('vehicles') }}" class="btn-cta">Explore the Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
