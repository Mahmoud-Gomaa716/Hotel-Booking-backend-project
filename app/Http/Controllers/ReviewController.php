<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {

        $validated = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string',
            'hotel_id' => 'required|exists:hotels,id',
        ]);

        $review = Review::create([
            'rating'   => $validated['rating'],
            'comment'  => $validated['comment'] ,
            'hotel_id' => $validated['hotel_id'],
            'user_id'  => Auth::id(),
        ]);

        return response()->json($review, 201);
    }

     public function index()
{
    return response()->json([
        'status' => true,
        'data' => Review::with(['user','hotel'])->latest()->get()
    ]);
}

}
