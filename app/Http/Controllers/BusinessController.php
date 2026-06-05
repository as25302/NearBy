<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function dashboard()
    {
        $business = Business::where('user_id', auth()->id())->first();
        
        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $bookings = $business->services()->with('bookings')->get();
        $totalRevenue = $business->services()->sum('price');

        return view('business.dashboard', compact('business', 'bookings', 'totalRevenue'));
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