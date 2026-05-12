@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 style="font-weight: 800;">Manage Bookings</h2>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 10px;">{{ session('success') }}</div>
@endif

<div class="card-stat p-0 overflow-hidden">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4">Customer</th>
                <th>Vehicle</th>
                <th>Dates</th>
                <th>Total Price</th>
                <th>Status</th>
                <th class="pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td class="ps-4">
                    <div class="fw-bold">{{ $booking->customer_name }}</div>
                    <div class="small text-muted">{{ $booking->customer_email }}</div>
                    <div class="small text-muted">{{ $booking->customer_phone }}</div>
                </td>
                <td>{{ $booking->vehicle->name }}</td>
                <td>
                    <div class="small fw-bold">Pickup: {{ $booking->pickup_date }}</div>
                    <div class="small fw-bold">Return: {{ $booking->return_date }}</div>
                </td>
                <td>Rs. {{ number_format($booking->total_price, 0) }}</td>
                <td>
                    <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="Completed" {{ $booking->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </form>
                </td>
                <td class="pe-4">
                    <form action="{{ route('admin.bookings.delete', $booking->id) }}" method="POST" onsubmit="return confirm('Delete this booking?')">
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
