<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@carrental.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        $brands = ['Toyota', 'BMW', 'Mercedes-Benz', 'Honda', 'Ford', 'Audi', 'Lexus', 'Tesla'];
        foreach ($brands as $brandName) {
            Brand::create(['name' => $brandName]);
        }

        $cars = [
            ['name' => 'Camry', 'model' => '2024', 'brand_id' => 1, 'plate_number' => 'ABC-1234', 'price_per_day' => 75.00, 'status' => 'Available'],
            ['name' => 'X5', 'model' => '2024', 'brand_id' => 2, 'plate_number' => 'XYZ-5678', 'price_per_day' => 150.00, 'status' => 'Available'],
            ['name' => 'C-Class', 'model' => '2023', 'brand_id' => 3, 'plate_number' => 'DEF-9012', 'price_per_day' => 130.00, 'status' => 'Rented'],
            ['name' => 'Civic', 'model' => '2024', 'brand_id' => 4, 'plate_number' => 'GHI-3456', 'price_per_day' => 60.00, 'status' => 'Available'],
            ['name' => 'Mustang', 'model' => '2023', 'brand_id' => 5, 'plate_number' => 'JKL-7890', 'price_per_day' => 120.00, 'status' => 'Maintenance'],
            ['name' => 'A4', 'model' => '2024', 'brand_id' => 6, 'plate_number' => 'MNO-1122', 'price_per_day' => 110.00, 'status' => 'Available'],
            ['name' => 'RX 350', 'model' => '2024', 'brand_id' => 7, 'plate_number' => 'PQR-3344', 'price_per_day' => 140.00, 'status' => 'Available'],
            ['name' => 'Model 3', 'model' => '2024', 'brand_id' => 8, 'plate_number' => 'STU-5566', 'price_per_day' => 160.00, 'status' => 'Available'],
        ];
        foreach ($cars as $car) {
            Car::create($car);
        }

        $customers = [
            ['name' => 'John Smith', 'email' => 'john@example.com', 'phone' => '555-0101', 'address' => '123 Main St, New York, NY'],
            ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'phone' => '555-0102', 'address' => '456 Oak Ave, Los Angeles, CA'],
            ['name' => 'Bob Johnson', 'email' => 'bob@example.com', 'phone' => '555-0103', 'address' => '789 Pine Rd, Chicago, IL'],
            ['name' => 'Alice Williams', 'email' => 'alice@example.com', 'phone' => '555-0104', 'address' => '321 Elm St, Houston, TX'],
            ['name' => 'Charlie Brown', 'email' => 'charlie@example.com', 'phone' => '555-0105', 'address' => '654 Maple Dr, Phoenix, AZ'],
        ];
        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
