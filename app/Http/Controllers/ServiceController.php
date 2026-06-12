<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Show all services for the owner's business
    public function index()
    {
        $business = Business::where('user_id', auth()->id())->first();

        if (!$business) {
            return redirect()->route('businesses.create');
        }

        $services = Service::where('business_id', $business->id)->get();

        return view('services.index', compact('business', 'services'));
    }

    // Show the form to add a new service
    public function create()
    {
        $business = Business::where('user_id', auth()->id())->first();

        if (!$business) {
            return redirect()->route('businesses.create');
        }

        return view('services.create', compact('business'));
    }

    // Save the new service to the database
    public function store(Request $request)
    {
        $business = Business::where('user_id', auth()->id())->first();
        abort_if(!$business, 403);

        $request->validate([
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        Service::create([
            'business_id'      => $business->id,
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('services.index')->with('success', 'Service added!');
    }

    // Show the form to edit a service
    public function edit(Service $service)
    {
        // Make sure this service belongs to the logged-in owner
        abort_if($service->business->user_id !== auth()->id(), 403);

        return view('services.edit', compact('service'));
    }

    // Save the updated service to the database
    public function update(Request $request, Service $service)
    {
        abort_if($service->business->user_id !== auth()->id(), 403);

        $request->validate([
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        $service->update([
            'name'             => $request->name,
            'description'      => $request->description,
            'price'            => $request->price,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('services.index')->with('success', 'Service updated!');
    }

    // Soft delete the service
    public function destroy(Service $service)
    {
        abort_if($service->business->user_id !== auth()->id(), 403);

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service deleted.');
    }
}
