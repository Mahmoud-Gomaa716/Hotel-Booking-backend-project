<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;




Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [RegisterController::class, 'register']);
Route::middleware('auth:sanctum')->post('/logout', [LogoutController::class, 'logout']);



Route::get('/reviews', [ReviewController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reviews', [ReviewController::class, 'store']);
});



Route::get('/bookings', [BookingController::class, 'index']);


Route::post('/bookings', [BookingController::class, 'store'])->middleware('auth:sanctum');

 // يجيب كل الحجوزات
 // يرفض الحجز
Route::get('/profile', [ProfileController::class, 'show']);
      Route::get('/hotels', [HotelController::class, 'index']);
      Route::get('/hotels/{hotel_id}/rooms', [RoomController::class, 'byHotel']);
      Route::post('/profile/update', [ProfileController::class, 'update']);
 


    //   Route::middleware('isAdmin')->group(function () {
         

    // });

    Route::post('/hotels', [HotelController::class, 'store']);
         Route::put('/hotels/{id}', [HotelController::class, 'update']);
          Route::post('/hotels/{hotel}/image', [HotelController::class, 'uploadImage']);
          Route::delete('/hotels/{id}', [HotelController::class, 'destroy']);
          Route::put('/rooms/{room}', [RoomController::class, 'update']);
          Route::post('/bookings/{booking}/approve', [BookingController::class, 'approve']); // يوافق على الحجز
          Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject']);
          Route::post('/rooms', [RoomController::class, 'store']);

          Route::delete('/rooms/{id}', [RoomController::class, 'delete']);




// Route::middleware(['auth:sanctum'])->group(function () {

//     Route::get('/hotels', [HotelController::class, 'index']);

//     Route::middleware('isAdmin')->group(function () {
//         Route::put('/hotels/{id}', [HotelController::class, 'update']);
//     });

// });



 






/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| هنا بتحط كل Routes الخاصة بالـ API.
| هذه الـ routes تكون للـ JSON وليس Views.
|
*/
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
