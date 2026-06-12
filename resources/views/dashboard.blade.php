<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Business Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Revenue</h3>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">${{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Business Name</h3>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $business->name }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Bookings</h3>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $bookings->count() }}</p>
                </div>
            </div>

            {{-- Bookings List --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Recent Appointments</h3>
                
                @forelse ($bookings as $booking)
                    <div class="border-b border-gray-200 dark:border-gray-700 py-4 last:border-0">
                        <h4 class="font-medium text-gray-900 dark:text-gray-100">
                            {{ $booking->service->name }}
                        </h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            Price: ${{ number_format($booking->service->price, 2) }}
                        </p>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                            Scheduled for: {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y - H:i') }}
                        </p>
                        <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded mt-2 
                            {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">No scheduled bookings yet.</p>
                @endforelse
            </div>
            
        </div>
    </div>
</x-app-layout>