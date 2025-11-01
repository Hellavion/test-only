<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $user = $request->user();
        $car = Car::with('carModel.comfortCategory')->findOrFail($validated['car_id']);

        $allowedCategoryIds = $user->position->comfortCategories->pluck('id');

        if (!$allowedCategoryIds->contains($car->carModel->comfort_category_id)) {
            return response()->json(['message' => 'This car is not available for your position'], 403);
        }

        $isBooked = Booking::where('car_id', $validated['car_id'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_at', [$validated['start_at'], $validated['end_at']])
                    ->orWhereBetween('end_at', [$validated['start_at'], $validated['end_at']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_at', '<=', $validated['start_at'])
                          ->where('end_at', '>=', $validated['end_at']);
                    });
            })
            ->exists();

        if ($isBooked) {
            return response()->json(['message' => 'Car is already booked for this time'], 409);
        }

        $booking = Booking::create([
            'user_id' => $user->id,
            'car_id' => $validated['car_id'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        return response()->json($booking, 201);
    }

    public function index(Request $request)
    {
        $bookings = Booking::with(['car.carModel', 'car.driver'])
            ->where('user_id', $request->user()->id)
            ->orderBy('start_at', 'desc')
            ->get();

        return response()->json($bookings);
    }
}
