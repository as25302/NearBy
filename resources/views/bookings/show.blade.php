@extends('layouts.app')

@section('title', __('messages.my_bookings'))

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>{{ __('messages.my_bookings') }}</h2>
        <a href="{{ route('bookings.create') }}" class="btn">{{ __('messages.new_booking') }}</a>
    </div>

    @if($bookings->isEmpty())
        <p style="margin-top: 1rem;">{{ __('messages.no_bookings') }} <a href="{{ route('bookings.create') }}">{{ __('messages.create_one') }}</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>{{ __('messages.service') }}</th>
                    <th>{{ __('messages.provider') }}</th>
                    <th>{{ __('messages.date_time') }}</th>
                    <th>{{ __('messages.price') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.actions') }}</th>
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
                            <a href="{{ route('bookings.show', $booking) }}" class="btn" style="font-size: 0.9rem;">{{ __('messages.view') }}</a>
                            @if($booking->status !== 'cancelled')
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="font-size: 0.9rem;" onclick="return confirm('{{ __('messages.cancel') }}?')">{{ __('messages.cancel') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection