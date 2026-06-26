<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Services\CarAvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarAvailabilityController extends Controller
{
    public function __construct(protected CarAvailabilityService $availability) {}

    public function check(Request $request, int $carId): JsonResponse
    {
        $validated = $request->validate([
            'pickup_date' => 'required|date',
            'dropoff_date' => 'required|date|after_or_equal:pickup_date',
            'pickup_time' => 'nullable|date_format:H:i',
            'dropoff_time' => 'nullable|date_format:H:i',
        ]);

        $car = Car::findOrFail($carId);

        $available = $this->availability->isRangeAvailable(
            $car,
            $validated['pickup_date'],
            $validated['pickup_time'] ?? null,
            $validated['dropoff_date'],
            $validated['dropoff_time'] ?? null
        );

        $from = Carbon::parse($validated['pickup_date'])->startOfMonth();
        $to = $from->copy()->addMonths(2)->endOfMonth();

        return response()->json([
            'available' => $available,
            'total_units' => $this->availability->totalUnits($car),
            'period_summary' => $this->availability->formatPeriodSummary(
                $validated['pickup_date'],
                $validated['pickup_time'] ?? null,
                $validated['dropoff_date'],
                $validated['dropoff_time'] ?? null
            ),
            'unavailable_dates' => $this->availability->unavailableDates($car, $from, $to),
            'message' => $available
                ? null
                : 'All vehicles of this type are booked for one or more days in your selected period. Please choose different dates or contact us.',
        ]);
    }
}
