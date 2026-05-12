@extends('layouts.app')

@section('content')
<section id="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-content">
                <h1 class="animated-text">{{ $siteSettings['hero_title'] ?? 'The New Standard of Drive.' }}</h1>
                <p>{{ $siteSettings['hero_subtitle'] ?? 'Curated excellence. Personalized service.' }}</p>
                <div class="hero-btns">
                    <a href="{{ route('vehicles') }}" class="btn-cta">Browse Fleet</a>
                    <a href="{{ route('about') }}" style="margin-left: 20px; font-weight: 700; color: var(--dark);">Learn More →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="fleet-preview" style="background: var(--light);">
    <div class="container text-center">
        <h2 class="title-large">Engineered for <span>Emotion</span></h2>
        <p class="subtitle">Experience the pinnacle of automotive engineering</p>
        
        <div class="row gy-4 text-start">
            @foreach($featuredVehicles as $vehicle)
            <div class="col-lg-4">
                <div class="card-premium">
                    <img src="{{ asset($vehicle->image_path) }}" class="card-image" alt="{{ $vehicle->name }}">
                    <div class="card-title">{{ $vehicle->name }}</div>
                    <div class="card-price">Rs. {{ number_format($vehicle->daily_rate, 0) }} <sub>/day</sub></div>
                    <hr style="margin: 20px 0; border: 0; border-top: 1px solid var(--border);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size: 12px; color: var(--text-secondary);">{{ $vehicle->transmission }} • {{ $vehicle->fuel }}</span>
                        <a href="{{ route('vehicles') }}" style="font-weight: 700; font-size: 14px;">Reserve →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="innovation" style="padding-bottom: 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="title-large">Seamless <span>Technology</span></h2>
                <p style="color: var(--text-secondary); margin-bottom: 30px;">Our platform is designed for the modern traveler. Book in seconds, unlock via your phone, and enjoy the ride with 24/7 concierge support.</p>
                <ul style="list-style: none; padding: 0;">
                    <li class="mb-4 d-flex">
                        <div style="width: 50px; height: 50px; background: var(--primary-glow); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); margin-right: 20px;">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 800;">Digital Keys</h5>
                            <p style="font-size: 14px; color: var(--text-secondary);">Unlock and start your vehicle directly from the LuxeDrive app.</p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex">
                        <div style="width: 50px; height: 50px; background: var(--primary-glow); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); margin-right: 20px;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h5 style="font-weight: 800;">Total Insurance</h5>
                            <p style="font-size: 14px; color: var(--text-secondary);">Comprehensive coverage included with every rental for peace of mind.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/showroom_v3.png') }}" class="img-fluid rounded-lg shadow-2xl" style="border-radius: 30px;" alt="Showroom">
            </div>
        </div>
    </div>
</section>

<style>
    .animated-text {
        opacity: 0;
        transform: translateY(30px);
        animation: slideUp 0.8s forwards ease-out;
    }
    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }
    .hero-btns {
        opacity: 0;
        animation: fadeIn 1s 0.5s forwards;
    }
    @keyframes fadeIn {
        to { opacity: 1; }
    }
</style>
@endsection
