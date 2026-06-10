@extends('layouts.app')

@section('title', __('messages.my_bookings'))

@section('content')
    <div class="page-header">
        <h2>{{ __('messages.my_bookings') }}</h2>
    </div>

    <div style="max-width: 700px; margin: 0 auto;">
        <div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #f0f0f0;">
                <div>
                    <h3 style="color: #667eea; margin: 0 0 0.5rem; font-size: 22px;">{{ $booking->service->name }}</h3>
                    <p style="margin: 0; color: #999;">📍 {{ $booking->serviceProvider->name }}</p>
                </div>
                <span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>

            <div style="background: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin