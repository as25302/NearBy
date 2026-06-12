@extends('layouts.app')

@section('title', __('messages.create_business'))

@section('content')
    <div class="page-header">
        <h2>{{ __('messages.create_business') }}</h2>
    </div>

    <form action="{{ route('business.store') }}" method="POST">
        @csrf

        <label for="name">{{ __('messages.business_name') }}</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="category">{{ __('messages.category') }}</label>
        <select name="category" id="category" required>
            <option value="">-- {{ __('messages.category') }} --</option>
            <option value="hair" @selected(old('category') === 'hair')>Hair Salon</option>
            <option value="beauty" @selected(old('category') === 'beauty')>Beauty & Spa</option>
            <option value="fitness" @selected(old('category') === 'fitness')>Fitness</option>
            <option value="medical" @selected(old('category') === 'medical')>Medical</option>
            <option value="other" @selected(old('category') === 'other')>Other</option>
        </select>
        @error('category')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="city">{{ __('messages.city') }}</label>
        <input type="text" name="city" id="city" value="{{ old('city') }}" required>
        @error('city')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="address">{{ __('messages.address') }}</label>
        <input type="text" name="address" id="address" value="{{ old('address') }}" required>
        @error('address')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="phone">{{ __('messages.phone') }}</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required>
        @error('phone')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <button type="submit">{{ __('messages.create_business') }}</button>
    </form>
@endsection
