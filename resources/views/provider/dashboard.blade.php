@extends('layouts.app')

@section('title', __('messages.my_schedule'))

@section('content')
    <div class="page-header">
        <h2>{{ __('messages.my_schedule') }} — {{ $provider->name }}</h2>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.total_appointments') }}</div>
            <div class="stat-value">{{ $bookings->count() }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.pending') }}</div>
            <div class="stat-value">{{ $bookings->where('status', 'pending')->count() }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">{{ __('messages.completed') }}</div>
            <div class="stat-value">{{ $bookings->where('status', 'completed')->count() }}</div>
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
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->client->name ?? 'N/A' }}</td>
                            <td>{{ $booking->service->name ?? 'N/A' }}</td>
                            <td>{{ $booking->booking_date->format('M d, Y H:i') }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                            <td>
                                @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                    <form action="{{ route('provider.updateStatus', $booking) }}" method="POST" style="display: flex; gap: 0.5rem;">
                                        @csrf
                                        @method('PATCH')
                                        @if($booking->status === 'pending')
                                            <button name="status" value="confirmed" class="btn" style="padding: 0.4rem 0.8rem; font-size: 13px;">
                                                {{ __('messages.confirm') }}
                                            </button>
                                        @endif
                                        @if($booking->status === 'confirmed')
                                            <button name="status" value="completed" class="btn" style="padding: 0.4rem 0.8rem; font-size: 13px; background: #27ae60;">
                                                {{ __('messages.complete') }}
                                            </button>
                                        @endif
                                        <button name="status" value="cancelled" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 13px;">
                                            {{ __('messages.cancel') }}
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #7f8c8d; font-size: 13px;">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
