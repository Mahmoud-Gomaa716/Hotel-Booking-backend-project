<?php
namespace App\Http\Controllers;

use App\Models\Room;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function byHotel($hotel_id)
    {
        return response()->json([
            'data' => Room::where('hotel_id', $hotel_id)
            ->limit(10)
            ->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric',
            'number_guests' => 'required|numeric|min:1',
            'image' => 'nullable|image|max:2048',
        ]);

       $imagePath = null;

if ($request->hasFile('image')) {
    $imagePath = $request->file('image')->store('rooms', 'public');
}

$room = Room::create([
    'hotel_id' => $request->hotel_id,
    'description' => $request->description,
    'price_per_night' => $request->price_per_night,
    'number_guests' => $request->number_guests,
    'image' => $imagePath,
]);

        return response()->json([
            'message' => 'Room added successfully',
            'data' => $room
        ]);
    }

    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Room::all()
        ]);
    }


    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);


       


        $request->validate([
            'description' => 'nullable|string',
            'price_per_night' => 'required|numeric',
            'number_guests' => 'required|numeric|min:1',
            'image' => 'nullable|image|max:2048',
        ]);

        $room->description = $request->description ?? $room->description;

        $room->price_per_night = $request->price_per_night;

        $room->number_guests = $request->number_guests;

        if ($request->hasFile('image')) {
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }

            $room->image = $request->file('image')->store('rooms', 'public');
        }

        $room->save();

        return response()->json([
            'message' => 'Room updated successfully',
            'data' => $room
        ]);
    }


    public function delete($id)
    {
        $room = Room::findOrFail($id);

        if ($room->image && Storage::disk('public')->exists($room->image)) {

            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully'
        ]);
    }
}
