<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->status !== 'completed') {
            return redirect()->back()->with('error', 'Can only review completed bookings');
        }

        return view('reviews.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
{
    $validated = $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:500',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('reviews', 'public');
    }

    Review::create([
        'booking_id' => $booking->id,
        'client_id' => auth()->id(),
        'service_provider_id' => $booking->service_provider_id,
        'rating' => $validated['rating'],
        'comment' => $validated['comment'],
        'photo_path' => $photoPath,
    ]);

    return redirect()->route('bookings.show', $booking)->with('success', __('messages.review_submitted'));
}
}