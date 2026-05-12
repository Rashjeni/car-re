@extends('layouts.admin')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.vehicles') }}" class="text-muted text-decoration-none small">← Back to Fleet</a>
    <h2 style="font-weight: 800;" class="mt-2">Add New Vehicle</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-stat">
            <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Vehicle Name</label>
                        <input type="text" name="name" class="form-control py-3" placeholder="e.g. Mercedes S-Class" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Brand</label>
                        <input type="text" name="brand" class="form-control py-3" placeholder="e.g. Mercedes-Benz" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Model Year</label>
                        <input type="text" name="model" class="form-control py-3" placeholder="e.g. 2023" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Vehicle Type</label>
                        <select name="type" class="form-select py-3">
                            <option>Luxury Sedan</option>
                            <option>Premium SUV</option>
                            <option>Sports Car</option>
                            <option>Convertible</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Daily Rate (USD)</label>
                        <input type="number" name="daily_rate" class="form-control py-3" placeholder="250" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Transmission</label>
                        <select name="transmission" class="form-select py-3">
                            <option>Automatic</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Fuel Type</label>
                        <select name="fuel" class="form-select py-3">
                            <option>Petrol</option>
                            <option>Diesel</option>
                            <option>Electric</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Seats</label>
                    <input type="number" name="seats" class="form-control py-3" value="5" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Vehicle Image</label>
                    <input type="file" name="image" class="form-control py-2" required>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold" style="border-radius: 10px;">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-stat">
            <h5 class="fw-bold mb-3">Management Tip</h5>
            <p class="text-muted small">When adding a new vehicle, ensure high-resolution images are used to attract more clients. Prices should be entered in USD and will be automatically converted to LKR on the frontend.</p>
        </div>
    </div>
</div>
@endsection
