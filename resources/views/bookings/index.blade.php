@extends('layouts.app')

@section('title', __('messages.my_bookings'))

@section('content')
    <div class="page-header">
        <h2>{{ __('messages.my_bookings') }}</h2>
        <a href="{{ route('bookings.create') }}" class="btn">
            <i class="ti ti-plus"></i>
            {{ __('messages.new_booking') }}
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="empty-state">
            <i class="ti ti-calendar-x"></i>
            <p>{{ __('messages.no_bookings') }}</p>
            <a href="{{ route('bookings.create') }}" class="btn">
                {{ __('messages.create_one') }}
            </a>
        </div>
    @else
        <div class="booking-grid">
            @foreach($bookings as $booking)
                <div class="booking-card">

                    <div class="booking-card-header">
                        <div>
                            <div class="booking-service">{{ $booking->service->name }}</div>
                            <div class="booking-provider">📍 {{ $booking->serviceProvider->name }}</div>
                        </div>
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    <div class="booking-details">
                        <div class="detail-row">
                            <span class="detail-label">{{ __('messages.business') }}</span>
                            <span class="detail-value">
                                {{ $booking->serviceProvider->business->name ?? 'N/A' }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">📅 {{ __('messages.date_time') }}</span>
                            <span class="detail-value">
                                {{ $booking->booking_date->format('M d, Y H:i') }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">⏱ {{ __('messages.duration') }}</span>
                            <span class="detail-value">
                                {{ $booking->service->duration_minutes }} {{ __('messages.minutes') }}
                            </span>
                        </div>
                        <div class="detail-row" style="border-top: 1px solid #e0e0e0; padding-top: 0.4rem; margin-top: 0.2rem;">
                            <span class="detail-label">{{ __('messages.price') }}</span>
                            <span class="price">€{{ $booking->service->price }}</span>
                        </div>
                    </div>

                    <div class="booking-actions">
                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-secondary">
                            <i class="ti ti-eye"></i>
                            {{ __('messages.view') }}
                        </a>
                        @if($booking->status !== 'cancelled')
                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="flex: 1;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Cancel this booking?')">
                                    <i class="ti ti-x"></i>
                                    {{ __('messages.cancel') }}
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            @endforeach
        </div>
    @endif
@endsection
