<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function available(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->position) {
            return response()->json(['message' => 'User position not found'], 403);
        }

        $startAt = $request->input('start_at');
        $endAt = $request->input('end_at');

        if (!$startAt || !$endAt) {
            return response()->json(['message' => 'start_at and end_at are required'], 400);
        }

        $allowedCategoryIds = $user->position->comfortCategories->pluck('id');

        $query = Car::with(['carModel.comfortCategory', 'driver'])
            ->whereHas('carModel.comfortCategory', function ($q) use ($allowedCategoryIds) {
                $q->whereIn('id', $allowedCategoryIds);
            })
            ->whereDoesntHave('bookings', function ($q) use ($startAt, $endAt) {
                $q->where(function ($query) use ($startAt, $endAt) {
                    $query->whereBetween('start_at', [$startAt, $endAt])
                        ->orWhereBetween('end_at', [$startAt, $endAt])
                        ->orWhere(function ($q) use ($startAt, $endAt) {
                            $q->where('start_at', '<=', $startAt)
                              ->where('end_at', '>=', $endAt);
                        });
                });
            });

        if ($request->has('car_model_id')) {
            $query->where('car_model_id', $request->input('car_model_id'));
        }

        if ($request->has('comfort_category_id')) {
            $query->whereHas('carModel', function ($q) use ($request) {
                $q->where('comfort_category_id', $request->input('comfort_category_id'));
            });
        }

        $cars = $query->get()->map(function ($car) {
            return [
                'id' => $car->id,
                'license_plate' => $car->license_plate,
                'year' => $car->year,
                'model' => [
                    'id' => $car->carModel->id,
                    'brand' => $car->carModel->brand,
                    'model' => $car->carModel->model,
                ],
                'comfort_category' => [
                    'id' => $car->carModel->comfortCategory->id,
                    'name' => $car->carModel->comfortCategory->name,
                    'level' => $car->carModel->comfortCategory->level,
                ],
                'driver' => [
                    'name' => $car->driver->name,
                    'phone' => $car->driver->phone,
                ],
            ];
        });

        return response()->json($cars);
    }
}
