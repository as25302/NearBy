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

            <div style="background: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <p style="margin: 0 0 0.5rem; color: #999; font-size: 14px;">{{ __('messages.business') }}</p>
                        <p style="margin: 0; font-weight: 600;">{{ $booking->serviceProvider->business->name }}</p>
                    </div>
                    <div>
                        <p style="margin: 0 0 0.5rem; color: #999; font-size: 14px;">📅 {{ __('messages.date_time') }}</p>
                        <p style="margin: 0; font-weight: 600;">{{ $booking->booking_date->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p style="margin: 0 0 0.5rem; color: #999; font-size: 14px;">⏱ {{ __('messages.duration') }}</p>
                        <p style="margin: 0; font-weight: 600;">{{ $booking->service->duration_minutes }} {{ __('messages.minutes') }}</p>
                    </div>
                    <div>
                        <p style="margin: 0 0 0.5rem; color: #999; font-size: 14px;">{{ __('messages.price') }}</p>
                        <p style="margin: 0; font-weight: 600; color: #667eea; font-size: 18px;">€{{ $booking->service->price }}</p>
                    </div>
                </div>
            </div>

            @if($booking->status === 'completed' && !$booking->review)
                <a href="{{ route('reviews.create', $booking) }}" class="btn" style="width: 100%; justify-content: center; padding: 0.75rem; margin-bottom: 1rem;">
                    <i class="ti ti-star"></i>
                    {{ __('messages.leave_review') }}
                </a>
            @endif

            @if($booking->review)
                <div style="background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%); padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; border-left: 4px solid #667eea;">
                    <h3 style="color: #667eea; margin: 0 0 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="ti ti-star-filled" style="color: #ffc107; font-size: 20px;"></i>
                        {{ __('messages.your_review') }}
                    </h3>

                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="display: flex; gap: 0.25rem;">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti ti-star-{{ $i <= $booking->review->rating ? 'filled' : '' }}" 
                                   style="font-size: 20px; color: {{ $i <= $booking->review->rating ? '#ffc107' : '#ddd' }};"></i>
                            @endfor
                        </div>
                        <span style="font-weight: 600; color: #333;">{{ $booking->review->rating }}/5 {{ __('messages.stars') }}</span>
                    </div>

                    @if($booking->review->comment)
                        <p style="color: #666; margin: 0; line-height: 1.6;">{{ $booking->review->comment }}</p>
                    @endif
                    @if($booking->review->photo_path)
    <div style="margin-top: 1rem;">
        <img src="{{ asset('storage/' . $booking->review->photo_path) }}" 
             style="max-width: 100%; border-radius: 8px; margin-top: 1rem;">
    </div>
@endif

                    <p style="font-size: 12px; color: #999; margin: 1rem 0 0;">
                        {{ $booking->review->created_at->format('M d, Y') }}
                    </p>
                </div>
            @endif

            <a href="{{ route('bookings.index') }}" class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 0.75rem;">
                <i class="ti ti-arrow-left"></i>
                {{ __('messages.back') }}
            </a>
        </div>
    </div>
@endsection