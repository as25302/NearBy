<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Show the form to leave a review for a completed booking
    public function create(Booking $booking)
    {
        // Only the client who made this booking can review it
        abort_if($booking->client_id !== auth()->id(), 403);

        if ($booking->status !== 'completed') {
            return redirect()->back()->with('error', 'You can only review completed bookings.');
        }

        if ($booking->review) {
            return redirect()->back()->with('error', 'You already reviewed this booking.');
        }

        return view('reviews.create', compact('booking'));
    }

    // Save the review to the database
    public function store(Request $request, Booking $booking)
    {
        // Only the client who made this booking can review it
        abort_if($booking->client_id !== auth()->id(), 403);

        if ($booking->review) {
            return redirect()->back()->with('error', 'You already reviewed this booking.');
        }

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'photo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload photo if provided
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reviews', 'public');
        }

        Review::create([
            'booking_id'          => $booking->id,
            'client_id'           => auth()->id(),
            'service_provider_id' => $booking->service_provider_id,
            'rating'              => $request->rating,
            'comment'             => $request->comment,
            'photo_path'          => $photoPath,
        ]);

        return redirect()->route('bookings.show', $booking)->with('success', 'Review submitted!');
    }
}
