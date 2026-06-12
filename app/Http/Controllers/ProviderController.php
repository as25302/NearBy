<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    // Show the provider's schedule (all their bookings)
    public function dashboard()
    {
        $provider = ServiceProvider::where('user_id', auth()->id())->first();

        if (!$provider) {
            return redirect()->back()->with('error', 'No provider profile found for your account.');
        }

        $bookings = Booking::where('service_provider_id', $provider->id)
            ->with(['client', 'service'])
            ->latest('booking_date')
            ->get();

        return view('provider.dashboard', compact('provider', 'bookings'));
    }

    // Update the status of a booking (confirm, complete, or cancel)
    public function updateStatus(Request $request, Booking $booking)
    {
        $provider = ServiceProvider::where('user_id', auth()->id())->first();

        // Make sure this booking belongs to the logged-in provider
        abort_if(!$provider || $booking->service_provider_id !== $provider->id, 403);

        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled',
        ]);

        $booking->update(['status' => $request->status]);

        return redirect()->route('provider.dashboard')->with('success', 'Booking status updated.');
    }
}
