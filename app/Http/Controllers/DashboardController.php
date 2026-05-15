<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Rental;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'Available')->count(),
            'rented_cars' => Car::where('status', 'Rented')->count(),
            'maintenance_cars' => Car::where('status', 'Maintenance')->count(),
            'total_customers' => Customer::count(),
            'total_bookings' => Rental::count(),
            'active_rentals' => Rental::where('status', 'Ongoing')->count(),
            'total_revenue' => Rental::where('status', 'Returned')->sum('total_cost'),
        ];

        $recentRentals = Rental::with(['customer', 'car'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRentals'));
    }
}
