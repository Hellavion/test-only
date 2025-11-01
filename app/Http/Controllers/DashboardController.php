<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\ComfortCategory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $carModels = CarModel::with('comfortCategory')->get();
        $comfortCategories = ComfortCategory::all();

        return view('dashboard', compact('user', 'carModels', 'comfortCategories'));
    }

    public function getAvailableCars(Request $request)
    {
        $user = $request->user();
        $startAt = $request->input('start_at');
        $endAt = $request->input('end_at');
        $carModelId = $request->input('car_model_id');
        $comfortCategoryId = $request->input('comfort_category_id');

        if (!$user || !$user->position) {
            return response()->json(['message' => 'User position not found'], 403);
        }

        if (!$startAt || !$endAt) {
            return response()->json([]);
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

        if ($carModelId) {
            $query->where('car_model_id', $carModelId);
        }

        if ($comfortCategoryId) {
            $query->whereHas('carModel', function ($q) use ($comfortCategoryId) {
                $q->where('comfort_category_id', $comfortCategoryId);
            });
        }

        $cars = $query->get();

        return response()->json($cars->map(function ($car) {
            return [
                'id' => $car->id,
                'license_plate' => $car->license_plate,
                'year' => $car->year,
                'brand' => $car->carModel->brand,
                'model' => $car->carModel->model,
                'comfort_category' => $car->carModel->comfortCategory->name,
                'driver_name' => $car->driver->name,
                'driver_phone' => $car->driver->phone,
            ];
        }));
    }
}
