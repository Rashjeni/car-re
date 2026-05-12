@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 style="font-weight: 800;">Manage Tours</h2>
    <a href="{{ route('admin.tours.create') }}" class="btn btn-danger px-4 py-2 fw-bold" style="border-radius: 50px;">Add New Tour</a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">{{ session('success') }}</div>
@endif

<div class="card-stat p-0 overflow-hidden">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4">Image</th>
                <th>Tour Name</th>
                <th>Duration</th>
                <th>Price</th>
                <th class="pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tours as $tour)
            <tr>
                <td class="ps-4">
                    <img src="{{ asset($tour->image_path) }}" alt="{{ $tour->name }}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 5px;">
                </td>
                <td class="fw-bold">{{ $tour->name }}</td>
                <td>{{ $tour->duration }}</td>
                <td>Rs. {{ number_format($tour->price, 0) }}</td>
                <td class="pe-4 d-flex gap-2">
                    <a href="{{ route('admin.tours.edit', $tour->id) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.tours.delete', $tour->id) }}" method="POST" onsubmit="return confirm('Delete this tour?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
