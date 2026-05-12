@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 style="font-weight: 800;">Site Settings</h2>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-12">
        <div class="card-stat">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-5">
                        <h5 class="fw-bold border-bottom pb-2">Homepage Hero Section</h5>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">Hero Title</label>
                            <input type="text" name="hero_title" class="form-control py-3" value="{{ $settings['hero_title'] ?? '' }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">Hero Subtitle</label>
                            <textarea name="hero_subtitle" class="form-control py-3" rows="3" required>{{ $settings['hero_subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-12 mb-5">
                        <h5 class="fw-bold border-bottom pb-2">About Page Content</h5>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">About Title</label>
                            <input type="text" name="about_title" class="form-control py-3" value="{{ $settings['about_title'] ?? '' }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">About Content</label>
                            <textarea name="about_content" class="form-control py-3" rows="6" required>{{ $settings['about_content'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h5 class="fw-bold border-bottom pb-2">Contact Information</h5>
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label small fw-bold text-uppercase">Email</label>
                                <input type="email" name="contact_email" class="form-control py-3" value="{{ $settings['contact_email'] ?? '' }}" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label small fw-bold text-uppercase">Phone</label>
                                <input type="text" name="contact_phone" class="form-control py-3" value="{{ $settings['contact_phone'] ?? '' }}" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label small fw-bold text-uppercase">Address</label>
                                <input type="text" name="contact_address" class="form-control py-3" value="{{ $settings['contact_address'] ?? '' }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 text-end">
                    <button type="submit" class="btn btn-danger btn-lg px-5 fw-bold" style="border-radius: 50px;">Save All Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
