@extends('layouts.admin')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.tours') }}" class="text-muted text-decoration-none small">← Back to Tours</a>
    <h2 style="font-weight: 800;" class="mt-2">Edit Tour: {{ $tour->name }}</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-stat">
            <form action="{{ route('admin.tours.update', $tour->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Tour Name</label>
                    <input type="text" name="name" class="form-control py-3" value="{{ $tour->name }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Description</label>
                    <textarea name="description" class="form-control py-3" rows="5" required>{{ $tour->description }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Duration</label>
                        <input type="text" name="duration" class="form-control py-3" value="{{ $tour->duration }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Price (USD)</label>
                        <input type="number" name="price" class="form-control py-3" value="{{ $tour->price }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Update Tour Image</label>
                    <input type="file" name="image" class="form-control py-2">
                    <div class="mt-2 small text-muted">Current: {{ $tour->image_path }}</div>
                    <img src="{{ asset($tour->image_path) }}" class="mt-2" style="height: 100px; border-radius: 10px;">
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold" style="border-radius: 10px;">Update Tour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
