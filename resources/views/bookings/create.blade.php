@extends('layouts.app')

@section('title', 'New Booking')

@section('content')
    <h2>Book a Service</h2>

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf

        <label for="service_id">Select Service</label>
        <select name="service_id" id="service_id" required>
            <option value="">-- Choose a service --</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}">
                    {{ $service->name }} - €{{ $service->price }} ({{ $service->duration_minutes }} min)
                </option>
            @endforeach
        </select>
        @error('service_id')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label for="service_provider_id">Select Provider</label>
        <select name="service_provider_id" id="service_provider_id" required>
            <option value="">-- Choose a provider --</option>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}">
                    {{ $provider->name }} ({{ $provider->business->name }})
                </option>
            @endforeach
        </select>
        @error('service_provider_id')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label for="booking_date">Date & Time</label>
        <input type="datetime-local" name="booking_date" id="booking_date" required>
        @error('booking_date')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <button type="submit">Create Booking</button>
    </form>
@endsection