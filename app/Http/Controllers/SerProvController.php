<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;

class ServiceProviderController extends Controller
{
    // Show the form to add a staff member
    public function create()
    {
        $businesses = Business::where('user_id', auth()->id())->get();

        return view('providers.create', compact('businesses'));
    }

    // Save the new staff member to the database
    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'name'        => 'required|string',
            'phone'       => 'required|string',
        ]);

        // Make sure the business belongs to the logged-in owner
        abort_if(
            !Business::where('id', $request->business_id)
                     ->where('user_id', auth()->id())
                     ->exists(),
            403
        );

        ServiceProvider::create([
            'business_id' => $request->business_id,
            'name'        => $request->name,
            'phone'       => $request->phone,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('business.dashboard')->with('success', 'Staff member added!');
    }
}
