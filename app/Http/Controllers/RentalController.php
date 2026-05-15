<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = Rental::with(['customer', 'car.brand']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                })->orWhereHas('car', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%")
                       ->orWhere('plate_number', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rentals = $query->latest()->paginate(10);

        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $cars = Car::where('status', 'Available')->with('brand')->orderBy('name')->get();
        return view('rentals.create', compact('customers', 'cars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'car_id' => 'required|exists:cars,id',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after:rental_date',
            'notes' => 'nullable|string',
        ]);

        $car = Car::findOrFail($validated['car_id']);

        if ($car->status !== 'Available') {
            return back()->withErrors(['car_id' => 'This car is not available for rental.'])->withInput();
        }

        $rentalDate = Carbon::parse($validated['rental_date']);
        $returnDate = Carbon::parse($validated['return_date']);
        $days = $rentalDate->diffInDays($returnDate);
        $validated['total_cost'] = $days * $car->price_per_day;
        $validated['status'] = 'Ongoing';

        Rental::create($validated);

        $car->update(['status' => 'Rented']);

        return redirect()->route('rentals.index')->with('success', 'Rental created successfully.');
    }

    public function show(Rental $rental)
    {
        $rental->load(['customer', 'car.brand']);
        return view('rentals.show', compact('rental'));
    }

    public function edit(Rental $rental)
    {
        $customers = Customer::orderBy('name')->get();
        $cars = Car::where('status', 'Available')
            ->orWhere('id', $rental->car_id)
            ->with('brand')
            ->orderBy('name')
            ->get();
        return view('rentals.edit', compact('rental', 'customers', 'cars'));
    }

    public function update(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'car_id' => 'required|exists:cars,id',
            'rental_date' => 'required|date',
            'return_date' => 'required|date|after:rental_date',
            'notes' => 'nullable|string',
        ]);

        $rentalDate = Carbon::parse($validated['rental_date']);
        $returnDate = Carbon::parse($validated['return_date']);
        $car = Car::findOrFail($validated['car_id']);
        $days = $rentalDate->diffInDays($returnDate);
        $validated['total_cost'] = $days * $car->price_per_day;

        if ($rental->car_id !== (int)$validated['car_id']) {
            $rental->car->update(['status' => 'Available']);
            $car->update(['status' => 'Rented']);
        }

        $rental->update($validated);

        return redirect()->route('rentals.index')->with('success', 'Rental updated successfully.');
    }

    public function returnCar(Rental $rental)
    {
        $rental->update([
            'status' => 'Returned',
            'actual_return_date' => Carbon::now(),
        ]);

        $rental->car->update(['status' => 'Available']);

        return redirect()->route('rentals.index')->with('success', 'Car returned successfully.');
    }

    public function destroy(Rental $rental)
    {
        if ($rental->status === 'Ongoing') {
            $rental->car->update(['status' => 'Available']);
        }

        $rental->delete();

        return redirect()->route('rentals.index')->with('success', 'Rental deleted successfully.');
    }
}
