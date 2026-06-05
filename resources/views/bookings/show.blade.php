@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
    <h2>Booking Details</h2>

    <div style="background: white; padding: 2rem; border-radius: 4px; margin-top: 1rem;">
        <p><strong>Service:</strong> {{ $booking->service->name }}</p>
        <p><strong>Provider:</strong> {{ $booking->serviceProvider->name }}</p>
        <p><strong>Business:</strong> {{ $booking->serviceProvider->business->name }}</p>
        <p><strong>Date & Time:</strong> {{ $booking->booking_date->format('Y-m-d H:i') }}</p>
        <p><strong>Duration:</strong> {{ $booking->service->duration_minutes }} minutes</p>
        <p><strong>Price:</strong> €{{ $booking->service->price }}</p>
        <p><strong>Status:</strong> <span style="padding: 0.5rem; background: 
            @if($booking->status === 'completed') #d4edda
            @elseif($booking->status === 'pending') #fff3cd
            @elseif($booking->status === 'cancelled') #f8d7da
            @else #e7f3ff
            @endif
        ">{{ ucfirst($booking->status) }}</span></p>

        @if($booking->status === 'completed' && !$booking->review)
            <a href="{{ route('reviews.create', $booking) }}" class="btn" style="margin-top: 1rem;">Leave Review</a>
        @endif

        @if($booking->review)
            <div style="margin-top: 2rem; background: #f9f9f9; padding: 1rem; border-radius: 4px;">
                <h3>Your Review</h3>
                <p><strong>Rating:</strong> {{ $booking->review->rating }}/5 ⭐</p>
                <p><strong>Comment:</strong> {{ $booking->review->comment }}</p>
            </div>
        @endif
    </div>

    <a href="{{ route('bookings.index') }}" class="btn" style="margin-top: 1rem;">Back to Bookings</a>
@endsection