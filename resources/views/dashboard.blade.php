@extends('layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
    <div class="page-header">
        <h2>{{ $business->name }}</h2>
        <a href="{{ route('services.index') }}" class="btn">
            <i class="ti ti-tools"></i> Manage Services
        </a>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.category') }}</div>
            <div class="stat-value" style="font-size: 20px;">{{ $business->category }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.total_bookings') }}</div>
            <div class="stat-value">{{ $bookings->count() }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.total_revenue') }}</div>
            <div class="stat-value">€{{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>

    <div class="card">
        <h3>{{ __('messages.recent_appointments') }}</h3>
        @if($bookings->isEmpty())
            <p style="color: #7f8c8d;">{{ __('messages.no_appointments') }}</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>{{ __('messages.client') }}</th>
                        <th>{{ __('messages.service') }}</th>
                        <th>{{ __('messages.date_time') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->client->name ?? 'N/A' }}</td>
                            <td>{{ $booking->service->name ?? 'N/A' }}</td>
                            <td>{{ $booking->booking_date->format('M d, Y H:i') }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
