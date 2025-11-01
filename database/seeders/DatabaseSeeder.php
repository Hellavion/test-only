<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\ComfortCategory;
use App\Models\Driver;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Эконом', 'level' => 1],
            ['name' => 'Комфорт', 'level' => 2],
            ['name' => 'Бизнес', 'level' => 3],
        ];

        foreach ($categories as $category) {
            ComfortCategory::create($category);
        }

        $positions = [
            ['name' => 'Стажер', 'categories' => [1]],
            ['name' => 'Менеджер', 'categories' => [1, 2]],
            ['name' => 'Руководитель отдела', 'categories' => [2, 3]],
            ['name' => 'Директор', 'categories' => [1, 2, 3]],
        ];

        foreach ($positions as $positionData) {
            $position = Position::create(['name' => $positionData['name']]);
            $position->comfortCategories()->attach($positionData['categories']);
        }

        $carModels = [
            ['brand' => 'Lada', 'model' => 'Granta', 'comfort_category_id' => 1],
            ['brand' => 'Volkswagen', 'model' => 'Polo', 'comfort_category_id' => 1],
            ['brand' => 'Toyota', 'model' => 'Camry', 'comfort_category_id' => 2],
            ['brand' => 'Skoda', 'model' => 'Octavia', 'comfort_category_id' => 2],
            ['brand' => 'Mercedes-Benz', 'model' => 'E-Class', 'comfort_category_id' => 3],
            ['brand' => 'BMW', 'model' => '5 Series', 'comfort_category_id' => 3],
        ];

        foreach ($carModels as $model) {
            CarModel::create($model);
        }

        $drivers = [
            ['name' => 'Иванов Иван', 'phone' => '+79001234567'],
            ['name' => 'Петров Петр', 'phone' => '+79001234568'],
            ['name' => 'Сидоров Сидор', 'phone' => '+79001234569'],
            ['name' => 'Козлов Андрей', 'phone' => '+79001234570'],
            ['name' => 'Смирнов Дмитрий', 'phone' => '+79001234571'],
            ['name' => 'Федоров Алексей', 'phone' => '+79001234572'],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }

        $cars = [
            ['car_model_id' => 1, 'driver_id' => 1, 'license_plate' => 'А123ВС77', 'year' => 2020],
            ['car_model_id' => 2, 'driver_id' => 2, 'license_plate' => 'В456ТК77', 'year' => 2021],
            ['car_model_id' => 3, 'driver_id' => 3, 'license_plate' => 'С789МН77', 'year' => 2022],
            ['car_model_id' => 4, 'driver_id' => 4, 'license_plate' => 'Е012ОР77', 'year' => 2021],
            ['car_model_id' => 5, 'driver_id' => 5, 'license_plate' => 'К345УХ77', 'year' => 2023],
            ['car_model_id' => 6, 'driver_id' => 6, 'license_plate' => 'М678АВ77', 'year' => 2023],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }

        $users = [
            ['name' => 'Алексей Стажер', 'email' => 'intern@example.com', 'password' => Hash::make('password'), 'position_id' => 1],
            ['name' => 'Мария Менеджер', 'email' => 'manager@example.com', 'password' => Hash::make('password'), 'position_id' => 2],
            ['name' => 'Игорь Руководитель', 'email' => 'head@example.com', 'password' => Hash::make('password'), 'position_id' => 3],
            ['name' => 'Елена Директор', 'email' => 'director@example.com', 'password' => Hash::make('password'), 'position_id' => 4],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        Booking::create([
            'user_id' => 1,
            'car_id' => 1,
            'start_at' => now()->addDays(2)->setTime(10, 0),
            'end_at' => now()->addDays(2)->setTime(14, 0),
        ]);

        Booking::create([
            'user_id' => 2,
            'car_id' => 3,
            'start_at' => now()->addDays(3)->setTime(9, 0),
            'end_at' => now()->addDays(3)->setTime(18, 0),
        ]);
    }
}
