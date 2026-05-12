@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 style="font-weight: 800;">Contact Messages</h2>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">{{ session('success') }}</div>
@endif

<div class="row gy-4">
    @foreach($messages as $message)
    <div class="col-md-6">
        <div class="card-stat position-relative">
            <form action="{{ route('admin.messages.delete', $message->id) }}" method="POST" class="position-absolute" style="top: 20px; right: 20px;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger border-0" onsubmit="return confirm('Delete this message?')"><i class="fas fa-trash"></i></button>
            </form>
            <div class="d-flex align-items-center mb-3">
                <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <i class="fas fa-user text-muted"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold">{{ $message->name }}</h6>
                    <div class="small text-muted">{{ $message->email }}</div>
                </div>
            </div>
            <div class="fw-bold mb-2">{{ $message->subject }}</div>
            <p class="text-muted small mb-3">{{ $message->message }}</p>
            <div class="small text-muted fw-bold">{{ $message->created_at->diffForHumans() }}</div>
        </div>
    </div>
    @endforeach
</div>
@endsection
