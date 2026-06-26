@extends('layouts.adminBase')

@section('content')
@include('admin.includes.sidebar')

<div class="content">
    @include('admin.includes.navbar')

    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h4 class="mb-1">Car availability calendar</h4>
                    <p class="text-muted small mb-0">Track how many vehicles are booked per day. Days end at midnight.</p>
                </div>
                <a href="{{ route('admin.carBookings.index') }}" class="btn btn-outline-primary btn-sm">View bookings</a>
            </div>

            <form method="GET" class="row g-3 mb-4 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Vehicle</label>
                    <select name="car_id" class="form-select" onchange="this.form.submit()">
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}" @selected($selectedCar && $selectedCar->id === $car->id)>
                                {{ $car->name }} ({{ $car->total_units ?? 1 }} units)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected($month === $m)>{{ \Carbon\Carbon::create(null, $m)->format('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="{{ $year }}" min="2024" max="2035">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Go</button>
                </div>
            </form>

            @if($selectedCar)
            <div class="mb-3 d-flex gap-3 small">
                <span><span class="d-inline-block rounded me-1" style="width:14px;height:14px;background:#d4edda;border:1px solid #ccc;"></span> Available</span>
                <span><span class="d-inline-block rounded me-1" style="width:14px;height:14px;background:#fff3cd;border:1px solid #ccc;"></span> Partially booked</span>
                <span><span class="d-inline-block rounded me-1" style="width:14px;height:14px;background:#f8d7da;border:1px solid #ccc;"></span> Fully booked</span>
            </div>

            <div class="row g-1">
                @php
                    $firstDay = \Carbon\Carbon::create($year, $month, 1);
                    $startPad = $firstDay->dayOfWeek;
                    $daysInMonth = $firstDay->daysInMonth;
                    $byDate = $calendar->keyBy('date');
                @endphp
                @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $dow)
                    <div class="col text-center fw-semibold small text-muted py-1">{{ $dow }}</div>
                @endforeach
                @for($i = 0; $i < $startPad; $i++)
                    <div class="col mt-cal-day bg-light"></div>
                @endfor
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateKey = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $row = $byDate->get($dateKey);
                        $booked = $row['booked'] ?? 0;
                        $total = $row['total'] ?? ($selectedCar->total_units ?? 1);
                        $available = $row['available'] ?? $total;
                        $class = $available <= 0 ? 'mt-cal-day--full' : ($booked > 0 ? 'mt-cal-day--partial' : 'mt-cal-day--open');
                    @endphp
                    <div class="col mt-cal-day {{ $class }}">
                        <strong>{{ $day }}</strong>
                        <div>{{ $booked }}/{{ $total }} booked</div>
                    </div>
                @endfor
            </div>
            @else
                <p class="text-muted">Add a vehicle first to see the calendar.</p>
            @endif
        </div>
    </div>
</div>
@endsection
