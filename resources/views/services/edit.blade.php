@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
    <div class="page-header">
        <h2>Edit Service</h2>
    </div>

    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Service Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required>
        @error('name')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="description">Description (optional)</label>
        <textarea name="description" id="description" rows="3">{{ old('description', $service->description) }}</textarea>
        @error('description')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="price">Price (€)</label>
        <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}" step="0.01" min="0" required>
        @error('price')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <label for="duration_minutes">Duration (minutes)</label>
        <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="1" required>
        @error('duration_minutes')
            <span style="color: red; display: block; margin-top: -1rem; margin-bottom: 1rem;">{{ $message }}</span>
        @enderror

        <div style="display: flex; gap: 1rem;">
            <button type="submit">Save Changes</button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
