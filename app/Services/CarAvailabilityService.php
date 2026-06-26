<?php

namespace App\Services;

use App\Models\Car;
use App\Models\CarRental;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class CarAvailabilityService
{
    /** @var list<string> */
    protected array $activeStatuses = ['pending', 'confirmed'];

    public function totalUnits(Car $car): int
    {
        return max(1, (int) ($car->total_units ?? 1));
    }

    public function bookedUnitsForDate(Car $car, Carbon $date, ?int $excludeRentalId = null): int
    {
        $day = $date->copy()->startOfDay();

        return $this->activeRentalsQuery($car->id, $excludeRentalId)
            ->get()
            ->filter(fn (CarRental $rental) => $this->rentalCoversDate($rental, $day))
            ->count();
    }

    public function availableUnitsForDate(Car $car, Carbon $date, ?int $excludeRentalId = null): int
    {
        return max(0, $this->totalUnits($car) - $this->bookedUnitsForDate($car, $date, $excludeRentalId));
    }

    public function isRangeAvailable(
        Car $car,
        string $pickupDate,
        ?string $pickupTime,
        string $dropoffDate,
        ?string $dropoffTime,
        ?int $excludeRentalId = null
    ): bool {
        foreach ($this->daysInRange($pickupDate, $dropoffDate) as $day) {
            if ($this->availableUnitsForDate($car, $day, $excludeRentalId) < 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, string> Y-m-d dates with zero availability
     */
    public function unavailableDates(Car $car, Carbon $from, Carbon $to, ?int $excludeRentalId = null): array
    {
        $unavailable = [];

        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            if ($this->availableUnitsForDate($car, $day, $excludeRentalId) < 1) {
                $unavailable[] = $day->format('Y-m-d');
            }
        }

        return $unavailable;
    }

    /**
     * @return Collection<int, array{date: string, booked: int, total: int, available: int}>
     */
    public function calendarSummary(Car $car, int $year, int $month): Collection
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $rows = collect();

        foreach (CarbonPeriod::create($start, $end) as $day) {
            $booked = $this->bookedUnitsForDate($car, $day);
            $total = $this->totalUnits($car);

            $rows->push([
                'date' => $day->format('Y-m-d'),
                'booked' => $booked,
                'total' => $total,
                'available' => max(0, $total - $booked),
            ]);
        }

        return $rows;
    }

    public function formatPeriodSummary(
        string $pickupDate,
        ?string $pickupTime,
        string $dropoffDate,
        ?string $dropoffTime
    ): string {
        $pickup = Carbon::parse($pickupDate);
        $dropoff = Carbon::parse($dropoffDate);
        $days = max(1, $pickup->copy()->startOfDay()->diffInDays($dropoff->copy()->startOfDay()) + 1);
        $dayLabel = $days === 1 ? '1 rental day' : $days . ' rental days';

        $pickupLabel = $pickup->format('j M Y') . ($pickupTime ? ' ' . Carbon::parse($pickupTime)->format('g:i A') : '');
        $dropoffLabel = $dropoff->format('j M Y') . ($dropoffTime ? ' ' . Carbon::parse($dropoffTime)->format('g:i A') : '');

        return $dayLabel . ' (' . $pickupLabel . ' → ' . $dropoffLabel . '). Each day ends at midnight; extra hours may apply by agreement.';
    }

    protected function activeRentalsQuery(int $carId, ?int $excludeRentalId = null)
    {
        $query = CarRental::query()
            ->where('car_id', $carId)
            ->where('booking_type', 'rent')
            ->whereIn('rental_status', $this->activeStatuses)
            ->whereNotNull('pickup_date')
            ->whereNotNull('dropoff_date');

        if ($excludeRentalId) {
            $query->where('id', '!=', $excludeRentalId);
        }

        return $query;
    }

    protected function rentalCoversDate(CarRental $rental, Carbon $day): bool
    {
        $pickup = Carbon::parse($rental->pickup_date)->startOfDay();
        $dropoff = Carbon::parse($rental->dropoff_date)->startOfDay();

        return $day->betweenIncluded($pickup, $dropoff);
    }

    /**
     * @return list<Carbon>
     */
    protected function daysInRange(string $pickupDate, string $dropoffDate): array
    {
        $start = Carbon::parse($pickupDate)->startOfDay();
        $end = Carbon::parse($dropoffDate)->startOfDay();

        if ($end->lt($start)) {
            return [];
        }

        return iterator_to_array(CarbonPeriod::create($start, $end));
    }
}
