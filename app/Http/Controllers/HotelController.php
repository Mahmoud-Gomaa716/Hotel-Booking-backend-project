<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Hotel;

use Illuminate\Support\Facades\Storage;
class HotelController extends Controller
{

    public function store(Request $request)
{
    
    $request->validate([
        'name' => 'required|string|max:255',
        'address' => 'required|string',
        'price_for_night' => 'required|numeric|min:3',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('hotels', 'public');
    }

    
    $hotel = Hotel::create([
        'name' => $request->name,
        'address' => $request->address,
        'price_for_night' => $request->price_for_night,
        'image' => $imagePath,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Hotel created successfully',
        'data' => $hotel
    ], 201);
}
    public function index()
    {
        $hotels = Hotel::all();

        return response()->json([
            'status' => true,
            'data' => $hotels
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);


        $request->validate([
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string',
            'price_for_night' => 'sometimes|numeric|min:0',
            'image' => 'sometimes|string|max:255',
        ]);

        $hotel->update($request->only([
            'name',
            'address',
            'price_for_night',
            'image',
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Hotel updated successfully',
            'data' => $hotel
        ], 200);
    }

    
    public function uploadImage(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

       

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($hotel->image) {
            Storage::disk('public')->delete($hotel->image);
        }

        $path = $request->file('image')->store('hotels', 'public');

        $hotel->update([
            'image' => $path
        ]);

        return response()->json([
            'message' => 'Image uploaded successfully',
            'image_url' => asset('storage/' . $path)
        ]);
    }

    public function destroy($id)
{
    $hotel = Hotel::find($id);

    if (!$hotel) {
        return response()->json([
            'status' => false,
            'message' => 'Hotel not found'
        ], 404);
    }

    
    if ($hotel->image) {
        Storage::disk('public')->delete($hotel->image);
    }


    $hotel->delete();

    return response()->json([
        'status' => true,
        'message' => 'Hotel deleted successfully'
    ], 200);
}

}
