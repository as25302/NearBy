@extends('layouts.app')

@section('title', __('messages.book_service'))

@section('content')
    <h2>{{ __('messages.book_service') }}</h2>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <label for="service_id">{{ __('messages.select_service') }}</label>
        <select name="service_id" id="service_id" required>
            <option value="">-- {{ __('messages.select_service') }} --</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}">
                    {{ $service->name }} - €{{ $service->price }} ({{ $service->duration_minutes }} {{ __('messages.minutes') }})
                </option>
            @endforeach
        </select>
        @error('service_id')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label for="service_provider_id">{{ __('messages.select_provider') }}</label>
        <select name="service_provider_id" id="service_provider_id" required>
            <option value="">-- {{ __('messages.select_provider') }} --</option>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}">
                    {{ $provider->name }}{{ $provider->business ? ' (' . $provider->business->name . ')' : '' }}
                </option>
            @endforeach
        </select>
        @error('service_provider_id')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label for="booking_date">{{ __('messages.date_time') }}</label>
        <input type="datetime-local" name="booking_date" id="booking_date" required>
        @error('booking_date')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <button type="submit">{{ __('messages.create_booking') }}</button>
    </form>
@endsection