@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 style="font-weight: 800;">Dashboard Overview</h2>
    <div>Welcome back, Admin</div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card-stat">
            <div class="text-muted small text-uppercase fw-bold">Total Vehicles</div>
            <div class="display-6 fw-bold text-dark">{{ $vehicleCount }}</div>
            <div class="mt-3"><a href="{{ route('admin.vehicles') }}" class="small text-danger text-decoration-none">Manage Fleet →</a></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat">
            <div class="text-muted small text-uppercase fw-bold">Active Tours</div>
            <div class="display-6 fw-bold text-dark">{{ $tourCount }}</div>
            <div class="mt-3"><a href="{{ route('admin.tours') }}" class="small text-danger text-decoration-none">Manage Tours →</a></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat">
            <div class="text-muted small text-uppercase fw-bold">Total Bookings</div>
            <div class="display-6 fw-bold text-dark">{{ $bookingCount }}</div>
            <div class="mt-3 text-muted small">Updated just now</div>
        </div>
    </div>
</div>

<div class="mt-5">
    <h4 class="mb-4 fw-bold">Recent Bookings</h4>
    <div class="card-stat p-0 overflow-hidden">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Vehicle</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th class="pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestBookings as $booking)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold">{{ $booking->customer_name }}</div>
                        <div class="small text-muted">{{ $booking->customer_email }}</div>
                    </td>
                    <td>{{ $booking->vehicle->name }}</td>
                    <td>{{ $booking->pickup_date }} to {{ $booking->return_date }}</td>
                    <td>Rs. {{ number_format($booking->total_price, 0) }}</td>
                    <td class="pe-4"><span class="badge bg-warning">{{ $booking->status }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
