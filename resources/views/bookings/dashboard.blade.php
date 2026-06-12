@extends('layouts.app')

@section('title', 'Business Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h2>Welcome Back, {{ auth()->user()->name }}!</h2>
        <p style="color: #7f8c8d; margin-top: 0.25rem;">Here is what is happening with your business profile today.</p>
    </div>
</div>

{{-- Dashboard Statistics Overview Counters --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="border-left: 4px solid #3498db;">
        <span style="font-size: 13px; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Business Status</span>
        <h3 style="margin-top: 0.5rem; color: #2c3e50;">
            @if($business)
                <span style="color: #27ae60;"><i class="ti ti-circle-check"></i> Active</span>
            @else
                <span style="color: #e74c3c;"><i class="ti ti-alert-circle"></i> Profile Missing</span>
            @endif
        </h3>
    </div>

    <div class="card" style="border-left: 4px solid #2ecc71;">
        <span style="font-size: 13px; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Total Revenue</span>
        <h3 style="margin-top: 0.5rem; color: #27ae60;">${{ number_format($totalRevenue ?? 0, 2) }}</h3>
    </div>

    <div class="card" style="border-left: 4px solid #f1c40f;">
        <span style="font-size: 13px; color: #7f8c8d; text-transform: uppercase; font-weight: 600;">Total Appointments</span>
        <h3 style="margin-top: 0.5rem; color: #2c3e50;">{{ count($bookings ?? []) }}</h3>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    {{-- Left Side: Bookings Listing Panel --}}
    <div>
        <h3 style="margin-bottom: 1rem;">Recent Appointment Requests</h3>
        <div class="card" style="padding: 0; overflow: hidden;">
            @if(empty($bookings) || count($bookings) === 0)
                <p style="padding: 2rem; color: #7f8c8d; text-align: center;">No appointment bookings scheduled yet.</p>
            @else
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f8f9fa; border-bottom: 1px solid #eee;">
                            <th style="padding: 1rem;">Client</th>
                            <th style="padding: 1rem;">Service</th>
                            <th style="padding: 1rem;">Date & Time</th>
                            <th style="padding: 1rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 1rem; font-weight: 500;">{{ $booking->client->name ?? 'Guest Client' }}</td>
                                <td style="padding: 1rem;">{{ $booking->service->name ?? 'General Service' }}</td>
                                <td style="padding: 1rem; color: #555;">{{ $booking->booking_date }}</td>
                                <td style="padding: 1rem;">
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 12px; font-weight: 600; 
                                        @if($booking->status === 'confirmed') background: #e8f5e9; color: #2e7d32;
                                        @elseif($booking->status === 'cancelled') background: #ffebee; color: #c62828;
                                        @else background: #fff8e1; color: #f57f17; @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Right Side: Quick Navigation Actions Panel --}}
    <div>
        <h3 style="margin-bottom: 1rem;">Management Actions</h3>
        <div class="card" style="display: flex; flex-direction: column; gap: 0.75rem;">
            @if(!$business)
                <p style="font-size: 14px; color: #e74c3c; margin-bottom: 0.5rem; font-weight: 500;">
                    <i class="ti ti-info-circle"></i> You must register a business profile before adding services.
                </p>
                <a href="{{ route('business.create') }}" class="btn" style="text-align: center; display: block;">
                    <i class="ti ti-plus"></i> Create Business Profile
                </a>
            @else
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px; border: 1px solid #eee; margin-bottom: 0.5rem;">
                    <strong style="display: block; color: #2c3e50;">{{ $business->name }}</strong>
                    <span style="font-size: 13px; color: #7f8c8d;">{{ $business->city }}, {{ $business->address }}</span>
                </div>
                <a href="/services" class="btn" style="text-align: center; display: block; background: #34495e;">
                    <i class="ti ti-settings"></i> Manage Service Catalog Menu
                </a>
                <a href="/providers" class="btn" style="text-align: center; display: block; background: #95a5a6; margin-top: 0.25rem;">
                    <i class="ti ti-users"></i> Manage Specialists Staff
                </a>
            @endif
        </div>
    </div>
</div>
@endsection