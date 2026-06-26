<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Setting;
use App\Services\CarAvailabilityService;
use Illuminate\Http\Request;

class AdminCarCalendarController extends Controller
{
    public function __construct(protected CarAvailabilityService $availability) {}

    public function index(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);
        $carId = $request->input('car_id');

        $cars = Car::orderBy('name')->get();
        $selectedCar = $carId ? $cars->firstWhere('id', (int) $carId) : $cars->first();
        $calendar = $selectedCar
            ? $this->availability->calendarSummary($selectedCar, $year, $month)
            : collect();

        return view('admin.cars.calendar', [
            'cars' => $cars,
            'selectedCar' => $selectedCar,
            'calendar' => $calendar,
            'year' => $year,
            'month' => $month,
            'setting' => Setting::first(),
        ]);
    }
}
