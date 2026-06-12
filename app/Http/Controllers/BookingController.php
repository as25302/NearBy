<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('client_id', auth()->id())->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $services = Service::all();
        $providers = ServiceProvider::all();
        return view('bookings.create', compact('services', 'providers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'service_provider_id' => 'required|exists:service_providers,id',
            'booking_date' => 'required|date|after:now',
        ]);

        Booking::create([
            'client_id' => auth()->id(),
            'service_id' => $validated['service_id'],
            'service_provider_id' => $validated['service_provider_id'],
            'booking_date' => $validated['booking_date'],
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created!');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->client_id !== auth()->id(), 403);
        return view('bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        abort_if($booking->client_id !== auth()->id(), 403);
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('bookings.index')->with('success', 'Booking cancelled');
    }
}