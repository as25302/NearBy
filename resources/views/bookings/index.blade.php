@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>My Bookings</h2>
        <a href="{{ route('bookings.create') }}" class="btn">New Booking</a>
    </div>

    @if($bookings->isEmpty())
        <p style="margin-top: 1rem;">No bookings yet. <a href="{{ route('bookings.create') }}">Create one</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Provider</th>
                    <th>Date & Time</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->service->name }}</td>
                        <td>{{ $booking->serviceProvider->name }}</td>
                        <td>{{ $booking->booking_date->format('Y-m-d H:i') }}</td>
                        <td>€{{ $booking->service->price }}</td>
                        <td>
                            <span style="padding: 0.25rem 0.5rem; border-radius: 4px; background: 
                                @if($booking->status === 'completed') #d4edda
                                @elseif($booking->status === 'pending') #fff3cd
                                @elseif($booking->status === 'cancelled') #f8d7da
                                @else #e7f3ff
                                @endif
                            ">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('bookings.show', $booking) }}" class="btn" style="font-size: 0.9rem;">View</a>
                            @if($booking->status !== 'cancelled')
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="font-size: 0.9rem;" onclick="return confirm('Cancel this booking?')">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection