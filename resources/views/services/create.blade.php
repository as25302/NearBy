@extends('layouts.app')

@section('title', 'Add Service')

@section('content')
    <div class="page-header">
        <h2>Add Service — {{ $business->name }}</h2>
    </div>

    <form action="{{ route('services.store') }}" method="POST">
        @csrf

        <label for="name">Service Name</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        @error('name')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="description">Description (optional)</label>
        <textarea name="description" id="description" rows="3">{{ old('description') }}</textarea>
        @error('description')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="price">Price (€)</label>
        <input type="number" name="price" id="price" value="{{ old('price') }}" step="0.01" min="0" required>
        @error('price')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="duration_minutes">Duration (minutes)</label>
        <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes') }}" min="1" required>
        @error('duration_minutes')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <div style="display: flex; gap: 1rem;">
            <button type="submit">Add Service</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
