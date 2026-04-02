<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $cars = $request->user()
            ->cars()
            ->latest()
            ->get();

        return Inertia::render('Cars/Index', [
            'cars' => $cars,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Cars/Create', [
            'car' => $this->defaultCarData(),
            ...$this->carOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request): RedirectResponse
    {
        $car = $request->user()->cars()->create($request->validated());

        return to_route('cars.show', $car)->with('success', 'Car created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Car $car): Response
    {
        $car = $this->findUserCar($request, $car);

        return Inertia::render('Cars/Show', [
            'car' => $car,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Car $car): Response
    {
        $car = $this->findUserCar($request, $car);

        return Inertia::render('Cars/Edit', [
            'car' => $car,
            ...$this->carOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, Car $car): RedirectResponse
    {
        $car = $this->findUserCar($request, $car);
        $car->update($request->validated());

        return to_route('cars.show', $car)->with('success', 'Car updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Car $car): RedirectResponse
    {
        $car = $this->findUserCar($request, $car);
        $car->delete();

        return to_route('cars.index')->with('success', 'Car deleted successfully.');
    }

    /**
     * Get the given car if it belongs to the current user.
     */
    protected function findUserCar(Request $request, Car $car): Car
    {
        if ((int) $car->user_id !== (int) $request->user()->id) {
            abort(404);
        }

        return $car;
    }

    /**
     * Get default car form values.
     *
     * @return array<string, mixed>
     */
    protected function defaultCarData(): array
    {
        return [
            'make' => '',
            'model' => '',
            'year' => (int) date('Y'),
            'color' => '',
            'registration_number' => '',
            'vin' => '',
            'mileage' => 0,
            'price' => '',
            'fuel_type' => Car::FUEL_TYPES[0],
            'transmission' => Car::TRANSMISSION_TYPES[0],
            'notes' => '',
        ];
    }

    /**
     * Get static option lists used by the form.
     *
     * @return array<string, array<int, string>>
     */
    protected function carOptions(): array
    {
        return [
            'fuelTypes' => Car::FUEL_TYPES,
            'transmissionTypes' => Car::TRANSMISSION_TYPES,
        ];
    }
}
