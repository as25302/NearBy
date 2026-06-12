<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Booking;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function dashboard()
    {
        $business = Business::where('user_id', auth()->id())->first();

        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $bookings = Booking::whereHas('service', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })
            ->with(['client', 'service'])
            ->latest('booking_date')
            ->get();

        $totalRevenue = Booking::whereHas('service', function ($query) use ($business) {
                $query->where('business_id', $business->id);
            })
            ->where('bookings.status', 'completed')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->sum('services.price');

        return view('dashboard', compact('business', 'bookings', 'totalRevenue'));
    }

    public function create()
    {
        return view('business.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
        ]);

        Business::create([
            'user_id' => auth()->id(),
            ...$validated,
        ]);

        return redirect()->route('business.dashboard')->with('success', 'Business created!');
    }
}