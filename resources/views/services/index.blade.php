@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
    <div class="page-header">
        <h2>Services — {{ $business->name }}</h2>
        <a href="{{ route('services.create') }}" class="btn">
            <i class="ti ti-plus"></i> Add Service
        </a>
    </div>

    @if($services->isEmpty())
        <div class="empty-state">
            <i class="ti ti-tools"></i>
            <p>No services yet.</p>
            <a href="{{ route('services.create') }}" class="btn">Add your first service</a>
        </div>
    @else
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                        <tr>
                            <td><strong>{{ $service->name }}</strong></td>
                            <td>{{ $service->description ?? '—' }}</td>
                            <td>€{{ number_format($service->price, 2) }}</td>
                            <td>{{ $service->duration_minutes }} min</td>
                            <td style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 13px;">
                                    <i class="ti ti-pencil"></i> Edit
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 13px;"
                                        onclick="return confirm('Delete this service?')">
                                        <i class="ti ti-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <a href="{{ route('business.dashboard') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left"></i> Back to Dashboard
    </a>
@endsection
