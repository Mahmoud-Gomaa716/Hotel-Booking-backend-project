<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

use App\Models\Room;

use App\Mail\BookingStatusMail;

use Illuminate\Support\Facades\Mail;

use App\Models\Booking;

class BookingController extends Controller
{
  public function store(Request $request)
{
    $request->validate([
        'room_id'     => 'required|exists:rooms,id',
        'guests'      => 'required|integer|min:1',
        'nights'      => 'required|integer|min:1',
        'total_price' => 'required|numeric|min:0',
        'email'       => 'required|email',
        'card_number' => 'required|string',
        'expiry'      => 'required|string',
        'cvv'         => 'required|string',
    ]);

    $room = Room::findOrFail($request->room_id);

    
    $existingBooking = Booking::where('room_id', $room->id)
    ->whereIn('status', ['pending', 'approved'])
    ->first();

    if ($existingBooking) {
        return response()->json(['message' => 'Room already booked'], 409);
    }

    $booking = Booking::create([
        'user_id'     => Auth::id(),
        'room_id'     => $room->id,
        'guests'      => $request->guests,
        'nights'      => $request->nights,
        'total_price' => $request->total_price,
        'email'       => $request->email,
        'card_number' => $request->card_number,
        'expiry'      => $request->expiry,
        'cvv'         => $request->cvv,
        'status'      => 'pending',
    ]);

    return response()->json([
        'message' => 'Booking request submitted successfully. Awaiting approval.',
        'data'    => $booking
    ]);
}


public function index()
{
    return response()->json([
        'status' => true,
        'data' => Booking::latest()->get()
    ]);
}

public function approve(Booking $booking)
{
    $booking->status = 'approved';
    $booking->save();

    try {
        Mail::to($booking->email)
            ->send(new BookingStatusMail($booking, 'approved', $booking->email));

        return response()->json([
            'message' => 'Booking approved and email sent'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to send email',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function reject(Booking $booking)
{
    $booking->status = 'rejected';
    $booking->save();

    try {
        Mail::to($booking->email)
            ->send(new BookingStatusMail($booking, 'rejected', $booking->email));

        return response()->json([
            'message' => 'Booking rejected and email sent'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to send email',
            'error' => $e->getMessage()
        ], 500);
    }
}


}
