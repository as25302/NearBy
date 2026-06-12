<?php

namespace App\Http\Controllers;

use App\Models\ServiceProvider;
use App\Models\Business;
use Illuminate\Http\Request;

class ServiceProviderController extends Controller
{
    public function create()
    {
        $businesses = Business::where('user_id', auth()->id())->get();
        return view('providers.create', compact('businesses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'name' => 'required|string',
            'phone' => 'required|string',
        ]);

        abort_if(
            !Business::where('id', $validated['business_id'])->where('user_id', auth()->id())->exists(),
            403
        );

        ServiceProvider::create($validated);

        return redirect()->route('business.dashboard')->with('success', 'Staff added!');
    }
}