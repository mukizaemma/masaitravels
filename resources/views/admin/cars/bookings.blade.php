@extends('layouts.adminBase')

@section('content')
    <!-- Sidebar Start -->
    @include('admin.includes.sidebar')
    <!-- Sidebar End -->

    <!-- Content Start -->
    <div class="content">
        <!-- Navbar Start -->
        @include('admin.includes.navbar')
        <!-- Navbar End -->

        <div class="container-fluid pt-4 px-4">
            <div class="bg-light rounded p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">Car Booking Requests</h6>
                    <a href="{{ route('getCars') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-2"></i>Back to Cars
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <p class="text-muted small mb-3">
                    Review each request’s preferred package, driver option, and dates. Confirm when the fleet is available — the customer is emailed automatically (via Resend/mail).
                </p>

                <!-- Filter Tabs -->
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $filters['status'] == 'all' ? 'active' : '' }}" 
                           href="{{ route('admin.carBookings.index', ['booking_type' => $filters['booking_type']]) }}">
                            All <span class="badge bg-secondary">{{ $counts['all'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filters['status'] == 'pending' ? 'active' : '' }}" 
                           href="{{ route('admin.carBookings.index', ['status' => 'pending', 'booking_type' => $filters['booking_type']]) }}">
                            Pending <span class="badge bg-warning">{{ $counts['pending'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filters['status'] == 'confirmed' ? 'active' : '' }}" 
                           href="{{ route('admin.carBookings.index', ['status' => 'confirmed', 'booking_type' => $filters['booking_type']]) }}">
                            Confirmed <span class="badge bg-success">{{ $counts['confirmed'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $filters['status'] == 'cancelled' ? 'active' : '' }}" 
                           href="{{ route('admin.carBookings.index', ['status' => 'cancelled', 'booking_type' => $filters['booking_type']]) }}">
                            Cancelled <span class="badge bg-danger">{{ $counts['cancelled'] }}</span>
                        </a>
                    </li>
                </ul>

                <!-- Booking Type Filter -->
                <div class="mb-3">
                    <label class="form-label">Filter by Booking Type:</label>
                    <select class="form-select w-auto d-inline-block" id="bookingTypeFilter" onchange="filterByType(this.value)">
                        <option value="all" {{ $filters['booking_type'] == 'all' ? 'selected' : '' }}>All Types</option>
                        <option value="view_car" {{ $filters['booking_type'] == 'view_car' ? 'selected' : '' }}>View Car</option>
                        <option value="rent" {{ $filters['booking_type'] == 'rent' ? 'selected' : '' }}>Rent</option>
                        <option value="buy" {{ $filters['booking_type'] == 'buy' ? 'selected' : '' }}>Buy</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Booking #</th>
                                <th>Car</th>
                                <th>Customer</th>
                                <th>Preferred options</th>
                                <th>Dates</th>
                                <th>Status</th>
                                <th class="text-center">Availability</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                @php
                                    $packageLabel = ($booking->rental_package && $booking->car)
                                        ? app(\App\Services\CarRentalPackageService::class)->labelFor($booking->car, $booking->rental_package)
                                        : null;
                                    $driverLabel = $booking->with_driver === null
                                        ? null
                                        : ($booking->with_driver ? 'With driver' : 'Self-drive');
                                @endphp
                                <tr>
                                    <td>
                                        <strong>#{{ $booking->booking_number ?? $booking->id }}</strong>
                                        @if($booking->submission_channel)
                                            <br><small class="text-muted text-uppercase">via {{ $booking->submission_channel }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $booking->car->name ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $booking->car->model ?? '' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $booking->name }}</strong><br>
                                        <small class="text-muted">
                                            {{ $booking->email }}<br>
                                            {{ $booking->phone }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($booking->booking_type == 'view_car')
                                            <span class="badge bg-info">View car</span>
                                        @elseif($booking->booking_type == 'rent')
                                            <span class="badge bg-primary mb-1">Rent</span>
                                            @if($packageLabel)
                                                <div><strong>{{ $packageLabel }}</strong></div>
                                            @endif
                                            @if($driverLabel)
                                                <small class="text-muted">{{ $driverLabel }}</small>
                                            @endif
                                            @if($booking->pickup_location || $booking->dropoff_location)
                                                <div class="small mt-1">
                                                    @if($booking->pickup_location)
                                                        Pickup: {{ $booking->pickup_location }}<br>
                                                    @endif
                                                    @if($booking->dropoff_location)
                                                        Return: {{ $booking->dropoff_location }}
                                                    @endif
                                                </div>
                                            @endif
                                        @elseif($booking->booking_type == 'buy')
                                            <span class="badge bg-success">Buy</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->booking_type == 'view_car')
                                            @if($booking->preferred_date)
                                                <strong>Preferred:</strong> {{ \Carbon\Carbon::parse($booking->preferred_date)->format('M d, Y') }}<br>
                                            @endif
                                            @if($booking->preferred_time)
                                                <strong>Time:</strong> {{ \Carbon\Carbon::parse($booking->preferred_time)->format('h:i A') }}
                                            @endif
                                        @elseif($booking->booking_type == 'rent')
                                            @if($booking->pickup_date)
                                                <strong>Pickup:</strong> {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}
                                                @if($booking->pickup_time)
                                                    {{ \Carbon\Carbon::parse($booking->pickup_time)->format('g:i A') }}
                                                @endif
                                                <br>
                                            @endif
                                            @if($booking->dropoff_date)
                                                <strong>Return:</strong> {{ \Carbon\Carbon::parse($booking->dropoff_date)->format('M d, Y') }}
                                                @if($booking->dropoff_time)
                                                    {{ \Carbon\Carbon::parse($booking->dropoff_time)->format('g:i A') }}
                                                @endif
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->rental_status == 'pending')
                                            <span class="badge bg-warning">Pending review</span>
                                        @elseif($booking->rental_status == 'confirmed')
                                            <span class="badge bg-success">Available / confirmed</span>
                                        @elseif($booking->rental_status == 'cancelled')
                                            <span class="badge bg-danger">Unavailable / cancelled</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewBookingModal{{ $booking->id }}"
                                                    title="View preferred options">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            
                                            @if($booking->rental_status == 'pending')
                                                <form action="{{ route('admin.carBookings.updateStatus', $booking->id) }}" 
                                                      method="POST" 
                                                      style="display:inline;"
                                                      onsubmit="return confirm('Confirm this vehicle is available for the customer’s preferred dates and package? They will be emailed.');">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Confirm available">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('admin.carBookings.updateStatus', $booking->id) }}" 
                                                      method="POST" 
                                                      style="display:inline;"
                                                      onsubmit="return confirm('Mark as unavailable / cancel? The customer will be emailed.');">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Not available">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- View Booking Modal -->
                                <div class="modal fade" id="viewBookingModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Booking #{{ $booking->booking_number ?? $booking->id }} — preferred options</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Car:</strong><br>
                                                        {{ $booking->car->name ?? 'N/A' }}<br>
                                                        <small class="text-muted">{{ $booking->car->model ?? '' }}</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Booking type:</strong><br>
                                                        @if($booking->booking_type == 'view_car')
                                                            <span class="badge bg-info">View Car</span>
                                                        @elseif($booking->booking_type == 'rent')
                                                            <span class="badge bg-primary">Rent</span>
                                                        @elseif($booking->booking_type == 'buy')
                                                            <span class="badge bg-success">Buy</span>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Customer:</strong><br>
                                                        {{ $booking->name }}
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Email:</strong><br>
                                                        {{ $booking->email }}
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Phone:</strong><br>
                                                        {{ $booking->phone }}
                                                    </div>
                                                    @if($booking->full_address)
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Address:</strong><br>
                                                        {{ $booking->full_address }}
                                                    </div>
                                                    @endif
                                                    @if($booking->submission_channel)
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Submitted via:</strong><br>
                                                        {{ ucfirst($booking->submission_channel) }}
                                                    </div>
                                                    @endif
                                                    @if($booking->booking_type == 'view_car')
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Preferred date:</strong><br>
                                                            {{ $booking->preferred_date ? \Carbon\Carbon::parse($booking->preferred_date)->format('M d, Y') : 'N/A' }}
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Preferred time:</strong><br>
                                                            {{ $booking->preferred_time ? \Carbon\Carbon::parse($booking->preferred_time)->format('h:i A') : 'N/A' }}
                                                        </div>
                                                    @elseif($booking->booking_type == 'rent')
                                                        @if($packageLabel)
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Preferred package:</strong><br>
                                                            {{ $packageLabel }}
                                                        </div>
                                                        @endif
                                                        @if($driverLabel)
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Driver preference:</strong><br>
                                                            {{ $driverLabel }}
                                                        </div>
                                                        @endif
                                                        @if($booking->rental_duration)
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Duration:</strong><br>
                                                            {{ $booking->rental_duration }}
                                                        </div>
                                                        @endif
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Pickup location:</strong><br>
                                                            {{ $booking->pickup_location ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Return location:</strong><br>
                                                            {{ $booking->dropoff_location ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Pickup:</strong><br>
                                                            {{ $booking->pickup_date ? \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') : 'N/A' }}
                                                            @if($booking->pickup_time)
                                                                {{ \Carbon\Carbon::parse($booking->pickup_time)->format('g:i A') }}
                                                            @endif
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <strong>Return:</strong><br>
                                                            {{ $booking->dropoff_date ? \Carbon\Carbon::parse($booking->dropoff_date)->format('M d, Y') : 'N/A' }}
                                                            @if($booking->dropoff_time)
                                                                {{ \Carbon\Carbon::parse($booking->dropoff_time)->format('g:i A') }}
                                                            @endif
                                                        </div>
                                                    @endif
                                                    <div class="col-md-6 mb-3">
                                                        <strong>Status:</strong><br>
                                                        @if($booking->rental_status == 'pending')
                                                            <span class="badge bg-warning">Pending review</span>
                                                        @elseif($booking->rental_status == 'confirmed')
                                                            <span class="badge bg-success">Available / confirmed</span>
                                                        @elseif($booking->rental_status == 'cancelled')
                                                            <span class="badge bg-danger">Unavailable / cancelled</span>
                                                        @endif
                                                    </div>
                                                    @if($booking->message || $booking->additional_request)
                                                        <div class="col-12 mb-3">
                                                            <strong>Customer notes:</strong><br>
                                                            {{ $booking->additional_request ?: $booking->message }}
                                                        </div>
                                                    @endif
                                                    <div class="col-12 mb-3">
                                                        <strong>Submitted:</strong><br>
                                                        {{ $booking->created_at->format('M d, Y h:i A') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                @if($booking->rental_status == 'pending')
                                                    <form action="{{ route('admin.carBookings.updateStatus', $booking->id) }}" 
                                                          method="POST" 
                                                          style="display:inline;"
                                                          onsubmit="return confirm('Confirm availability and email the customer?');">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fa fa-check me-2"></i>Confirm available
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.carBookings.updateStatus', $booking->id) }}" 
                                                          method="POST" 
                                                          style="display:inline;"
                                                          onsubmit="return confirm('Mark unavailable and email the customer?');">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit" class="btn btn-outline-danger">
                                                            Not available
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No booking requests found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4 d-flex justify-content-center">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Content End -->

    @include('admin.includes.footer')

    <script>
        function filterByType(type) {
            const url = new URL(window.location.href);
            if (type === 'all') {
                url.searchParams.delete('booking_type');
            } else {
                url.searchParams.set('booking_type', type);
            }
            window.location.href = url.toString();
        }
    </script>
@endsection




