@extends('layouts.app')

@section('title', 'Contact | LuxeDrive')

@section('content')
<section style="background: var(--bg-light); padding-top: 140px; padding-bottom: 60px;">
    <div class="container text-center">
        <h1 class="title-large">Contact <span>Us</span></h1>
        <p class="subtitle">Our concierge team is available 24/7 for your convenience.</p>
    </div>
</section>

<section style="background: var(--light);">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="contact-info" style="background: #000; color: #fff; padding: 50px; border-radius: 30px;">
                    <h3 style="font-weight: 800; margin-bottom: 40px;">Get in <span>Touch</span></h3>
                    
                    <div class="d-flex mb-4">
                        <div style="font-size: 20px; color: var(--primary); margin-right: 20px;"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h6 style="font-weight: 700; margin: 0;">Location</h6>
                            <p style="font-size: 14px; color: #888;">{{ $siteSettings['contact_address'] ?? 'Colombo, Sri Lanka' }}</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div style="font-size: 20px; color: var(--primary); margin-right: 20px;"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h6 style="font-weight: 700; margin: 0;">Phone</h6>
                            <p style="font-size: 14px; color: #888;">{{ $siteSettings['contact_phone'] ?? '+94 11 234 5678' }}</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div style="font-size: 20px; color: var(--primary); margin-right: 20px;"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h6 style="font-weight: 700; margin: 0;">Email</h6>
                            <p style="font-size: 14px; color: #888;">{{ $siteSettings['contact_email'] ?? 'concierge@luxedrive.com' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 ps-lg-5 mt-5 mt-lg-0">
                <form action="{{ route('contact.send') }}" method="POST" class="p-lg-4">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label-clean">Name</label>
                            <input type="text" name="name" class="form-input-clean" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-clean">Email</label>
                            <input type="email" name="email" class="form-input-clean" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-clean">Subject</label>
                        <input type="text" name="subject" class="form-input-clean" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-clean">Message</label>
                        <textarea name="message" class="form-input-clean" rows="6" required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn-cta" style="padding: 15px 50px;">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
