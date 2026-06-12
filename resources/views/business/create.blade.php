@extends('layouts.app')

@section('title', 'Create Business')

@section('content')
    <div class="page-header">
        <h2>Create Your Business</h2>
    </div>

    <form action="{{ route('business.store') }}" method="POST">
        @csrf

        <label for="name">Business Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="category">Category</label>
        <select name="category" id="category" required>
            <option value="">-- Select Category --</option>
            <option value="hair" @selected(old('category') === 'hair')>Hair Salon</option>
            <option value="beauty" @selected(old('category') === 'beauty')>Beauty & Spa</option>
            <option value="fitness" @selected(old('category') === 'fitness')>Fitness</option>
            <option value="medical" @selected(old('category') === 'medical')>Medical</option>
            <option value="other" @selected(old('category') === 'other')>Other</option>
        </select>
        @error('category')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="city">City</label>
        <input type="text" name="city" id="city" value="{{ old('city') }}" required>
        @error('city')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="address">Address</label>
        <input type="text" name="address" id="address" value="{{ old('address') }}" required>
        @error('address')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required>
        @error('phone')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <button type="submit">Create Business</button>
    </form>
@endsection
