<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with('brand');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhereHas('brand', function ($bq) use ($search) {
                      $bq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $cars = $query->latest()->paginate(10);
        $brands = Brand::orderBy('name')->get();

        return view('cars.index', compact('cars', 'brands'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('cars.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'plate_number' => 'required|string|max:20|unique:cars',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:Available,Rented,Maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Car added successfully.');
    }

    public function show(Car $car)
    {
        $car->load(['brand', 'rentals.customer']);
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $brands = Brand::orderBy('name')->get();
        return view('cars.edit', compact('car', 'brands'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'plate_number' => 'required|string|max:20|unique:cars,plate_number,' . $car->id,
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:Available,Rented,Maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }
}
