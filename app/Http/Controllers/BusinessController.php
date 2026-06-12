<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Booking;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    // Show the owner's dashboard with their bookings and revenue
    public function dashboard()
    {
        $business = Business::where('user_id', auth()->id())->first();

        // If the owner has no business yet, send them to create one
        if (!$business) {
            return redirect()->route('businesses.create');
        }

        // Get all bookings for services that belong to this business
        $bookings = Booking::whereHas('service', function ($query) use ($business) {
            $query->where('business_id', $business->id);
        })->with(['client', 'service'])->latest('booking_date')->get();

        // Add up the price of all completed bookings
        $totalRevenue = $bookings->where('status', 'completed')
            ->sum(fn($b) => $b->service->price ?? 0);

        return view('dashboard', compact('business', 'bookings', 'totalRevenue'));
    }

    // Show the form to create a business
    public function create()
    {
        return view('business.create');
    }

    // Save the new business to the database
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string',
            'city'     => 'required|string',
            'address'  => 'required|string',
            'phone'    => 'required|string',
        ]);

        Business::create([
            'user_id'  => auth()->id(),
            'name'     => $request->name,
            'category' => $request->category,
            'city'     => $request->city,
            'address'  => $request->address,
            'phone'    => $request->phone,
        ]);

        return redirect()->route('business.dashboard')->with('success', 'Business created!');
    }
}
