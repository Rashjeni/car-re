@extends('layouts.app')

@section('title', 'Fleet | LuxeDrive')

@section('content')
<section style="background: var(--bg-light); padding-top: 140px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 class="title-large">The <span>Fleet</span></h1>
        <p class="subtitle">Elegance in motion. Performance without compromise.</p>
    </div>
</section>

<section style="background: var(--light); padding-top: 60px;">
    <div class="container">
        <div class="row gy-4">
            @foreach($vehicles as $vehicle)
            <div class="col-lg-4">
                <div class="card-premium">
                    <img src="{{ asset($vehicle->image_path) }}" class="card-image" alt="{{ $vehicle->name }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="card-title">{{ $vehicle->name }}</div>
                            <div style="font-size: 13px; color: var(--text-secondary);">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                        </div>
                        <div class="card-price">Rs. {{ number_format($vehicle->daily_rate, 0) }}</div>
                    </div>
                    <div class="specs mt-3 d-flex gap-3" style="font-size: 12px; color: var(--text-secondary); background: #f9f9f9; padding: 10px; border-radius: 8px;">
                        <span><i class="fas fa-cog"></i> {{ $vehicle->transmission }}</span>
                        <span><i class="fas fa-gas-pump"></i> {{ $vehicle->fuel }}</span>
                        <span><i class="fas fa-users"></i> {{ $vehicle->seats }}</span>
                    </div>
                    <div class="mt-4">
                        <button class="btn-cta w-100" onclick="showBookingForm({{ $vehicle->id }}, '{{ $vehicle->name }}', '{{ $vehicle->daily_rate }}')">Reserve Now</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Minimalist Booking Modal -->
<div id="bookingModal" class="modal-overlay" style="display:none;">
    <div class="modal-content-clean">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2 style="font-weight: 900; margin-bottom: 30px; letter-spacing: -1px;">Confirm <span>Reservation</span></h2>
        <div class="mb-4" style="background: #f8f9fa; padding: 15px; border-radius: 10px;">
            <p style="margin: 0; font-weight: 700;">Vehicle: <span id="vehicleNameDisplay" style="color: var(--primary);"></span></p>
        </div>

        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="vehicle_id" id="vehicle_id_input">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label-clean">Your Name</label>
                    <input type="text" name="customer_name" class="form-input-clean" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-clean">Email</label>
                    <input type="email" name="customer_email" class="form-input-clean" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label-clean">Phone</label>
                    <input type="text" name="customer_phone" class="form-input-clean" required>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label-clean">Pickup Date</label>
                    <input type="date" name="pickup_date" id="pickup_date" class="form-input-clean" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label-clean">Return Date</label>
                    <input type="date" name="return_date" id="return_date" class="form-input-clean" required>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-5" style="border-top: 1px solid var(--border); padding-top: 25px;">
                <div>
                    <p style="margin: 0; font-size: 13px; color: var(--text-secondary);">Total Estimate</p>
                    <p id="totalEstimate" style="margin: 0; font-size: 32px; font-weight: 900; color: var(--dark);">$0.00</p>
                </div>
                <button type="submit" class="btn-cta">Confirm Booking</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 2000;
        backdrop-filter: blur(10px);
    }
    .modal-content-clean {
        background: #fff;
        padding: 50px;
        width: 100%;
        max-width: 700px;
        border-radius: 30px;
        position: relative;
        box-shadow: 0 40px 100px rgba(0,0,0,0.2);
    }
    .close-btn {
        position: absolute;
        right: 30px;
        top: 30px;
        font-size: 24px;
        cursor: pointer;
        color: #999;
    }
    .form-label-clean {
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 800;
        color: #999;
        margin-bottom: 8px;
        display: block;
    }
    .form-input-clean {
        width: 100%;
        border: 1px solid #EEE;
        padding: 12px;
        border-radius: 10px;
        font-size: 15px;
        background: #FAFAFA;
        transition: 0.3s;
    }
    .form-input-clean:focus {
        border-color: var(--primary);
        background: #FFF;
        outline: none;
        box-shadow: 0 0 15px var(--primary-glow);
    }
</style>

<script>
    let dailyRate = 0;
    function showBookingForm(id, name, rate) {
        dailyRate = rate;
        document.getElementById('vehicle_id_input').value = id;
        document.getElementById('vehicleNameDisplay').innerText = name;
        document.getElementById('bookingModal').style.display = 'flex';
        updateTotal();
    }
    function closeModal() {
        document.getElementById('bookingModal').style.display = 'none';
    }
    function updateTotal() {
        const pickup = document.getElementById('pickup_date').value;
        const returnDate = document.getElementById('return_date').value;
        if (pickup && returnDate) {
            const diffDays = Math.ceil(Math.abs(new Date(returnDate) - new Date(pickup)) / (1000 * 60 * 60 * 24));
            document.getElementById('totalEstimate').innerText = '$' + ((diffDays || 1) * dailyRate).toFixed(2);
        }
    }
    document.getElementById('pickup_date').addEventListener('change', updateTotal);
    document.getElementById('return_date').addEventListener('change', updateTotal);
</script>
@endsection
