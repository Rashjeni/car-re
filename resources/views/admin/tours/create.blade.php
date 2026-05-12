@extends('layouts.admin')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.tours') }}" class="text-muted text-decoration-none small">← Back to Tours</a>
    <h2 style="font-weight: 800;" class="mt-2">Add New Tour</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-stat">
            <form action="{{ route('admin.tours.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Tour Name</label>
                    <input type="text" name="name" class="form-control py-3" placeholder="e.g. Coastal Escape" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Description</label>
                    <textarea name="description" class="form-control py-3" rows="5" placeholder="Describe the experience..." required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Duration</label>
                        <input type="text" name="duration" class="form-control py-3" placeholder="e.g. 4 Hours" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label small fw-bold text-uppercase">Price (USD)</label>
                        <input type="number" name="price" class="form-control py-3" placeholder="150" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-uppercase">Tour Image</label>
                    <input type="file" name="image" class="form-control py-2" required>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold" style="border-radius: 10px;">Save Tour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
