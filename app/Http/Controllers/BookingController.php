<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Show all bookings for the logged-in client
    public function index()
    {
        $bookings = Booking::where('client_id', auth()->id())->get();

        return view('bookings.index', compact('bookings'));
    }

    // Show the form to create a new booking
    public function create()
    {
        $services = Service::all();
        $providers = ServiceProvider::all();

        return view('bookings.create', compact('services', 'providers'));
    }

    // Save the new booking to the database
    public function store(Request $request)
    {
        $request->validate([
            'service_id'          => 'required|exists:services,id',
            'service_provider_id' => 'required|exists:service_providers,id',
            'booking_date'        => 'required|date|after:now',
        ]);

        Booking::create([
            'client_id'           => auth()->id(),
            'service_id'          => $request->service_id,
            'service_provider_id' => $request->service_provider_id,
            'booking_date'        => $request->booking_date,
            'status'              => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created!');
    }

    // Show one booking in detail
    public function show(Booking $booking)
    {
        // Only the client who made this booking can view it
        abort_if($booking->client_id !== auth()->id(), 403);

        return view('bookings.show', compact('booking'));
    }

    // Cancel a booking (soft delete sets status to cancelled)
    public function destroy(Booking $booking)
    {
        // Only the client who made this booking can cancel it
        abort_if($booking->client_id !== auth()->id(), 403);

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled.');
    }
}
