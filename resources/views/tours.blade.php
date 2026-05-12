@extends('layouts.app')

@section('title', 'Tours | LuxeDrive')

@section('content')
<section style="background: var(--bg-light); padding-top: 140px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 class="title-large">Luxury <span>Tours</span></h1>
        <p class="subtitle">Experience the world's most beautiful destinations in a way few ever do.</p>
    </div>
</section>

<section style="background: var(--light);">
    <div class="container">
        <div class="row gy-5">
            @foreach($tours as $tour)
            <div class="col-lg-6">
                <div class="tour-card d-flex overflow-hidden" style="background: var(--bg-light); border-radius: 20px; border: 1px solid var(--border);">
                    <div style="width: 40%; background: url('{{ asset($tour->image_path) }}') center center; background-size: cover;"></div>
                    <div style="width: 60%; padding: 30px;">
                        <h4 style="font-weight: 800; margin-bottom: 10px;">{{ $tour->name }}</h4>
                        <div style="color: var(--primary); font-weight: 800; font-size: 20px; margin-bottom: 10px;">Rs. {{ number_format($tour->price, 0) }}</div>
                        <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 20px;">{{ $tour->description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="font-size: 12px; font-weight: 700; color: #999;"><i class="far fa-clock"></i> {{ $tour->duration }}</span>
                            <a href="{{ route('contact') }}" style="color: var(--primary); font-weight: 800; text-transform: uppercase; font-size: 12px;">Inquire →</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .tour-card {
        transition: 0.3s;
    }
    .tour-card:hover {
        transform: scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: var(--primary);
    }
</style>
@endsection
