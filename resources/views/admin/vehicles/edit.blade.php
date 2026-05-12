@extends('layouts.admin')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.vehicles') }}" class="text-muted text-decoration-none small">← Back to Fleet</a>
    <h2 style="font-weight: 800;" class="mt-2">Edit Vehicle: {{ $vehicle->name }}</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-stat">
            <form action="{{ route('admin.vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Vehicle Name</label>
                        <input type="text" name="name" class="form-control py-3" value="{{ $vehicle->name }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Brand</label>
                        <input type="text" name="brand" class="form-control py-3" value="{{ $vehicle->brand }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Model Year</label>
                        <input type="text" name="model" class="form-control py-3" value="{{ $vehicle->model }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Vehicle Type</label>
                        <select name="type" class="form-select py-3">
                            <option {{ $vehicle->type == 'Luxury Sedan' ? 'selected' : '' }}>Luxury Sedan</option>
                            <option {{ $vehicle->type == 'Premium SUV' ? 'selected' : '' }}>Premium SUV</option>
                            <option {{ $vehicle->type == 'Sports Car' ? 'selected' : '' }}>Sports Car</option>
                            <option {{ $vehicle->type == 'Convertible' ? 'selected' : '' }}>Convertible</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Daily Rate (USD)</label>
                        <input type="number" name="daily_rate" class="form-control py-3" value="{{ $vehicle->daily_rate }}" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Transmission</label>
                        <select name="transmission" class="form-select py-3">
                            <option {{ $vehicle->transmission == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                            <option {{ $vehicle->transmission == 'Manual' ? 'selected' : '' }}>Manual</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Fuel Type</label>
                        <select name="fuel" class="form-select py-3">
                            <option {{ $vehicle->fuel == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                            <option {{ $vehicle->fuel == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                            <option {{ $vehicle->fuel == 'Electric' ? 'selected' : '' }}>Electric</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Seats</label>
                    <input type="number" name="seats" class="form-control py-3" value="{{ $vehicle->seats }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Update Vehicle Image</label>
                    <input type="file" name="image" class="form-control py-2">
                    <div class="mt-2 small text-muted">Current: {{ $vehicle->image_path }}</div>
                    <img src="{{ asset($vehicle->image_path) }}" class="mt-2" style="height: 100px; border-radius: 10px;">
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold" style="border-radius: 10px;">Update Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
