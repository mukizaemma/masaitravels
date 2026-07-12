<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company }}</title>
    <style>
        body { font-family: Georgia, 'Times New Roman', serif; background: #0a0a0a; color: #e8e8e8; margin: 0; padding: 24px; }
        .wrap { max-width: 560px; margin: 0 auto; background: #141414; border: 1px solid rgba(212,175,55,.25); border-radius: 4px; overflow: hidden; }
        .head { padding: 24px 28px 12px; border-bottom: 1px solid rgba(212,175,55,.2); }
        .head p { margin: 0 0 6px; color: #d4af37; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; font-family: Arial, sans-serif; }
        .head h1 { margin: 0; font-size: 24px; color: #fff; font-weight: 500; }
        .body { padding: 24px 28px; font-family: Arial, Helvetica, sans-serif; font-size: 15px; line-height: 1.6; color: #ddd; }
        .body p { margin: 0 0 14px; }
        .box { background: #1e1e1e; border: 1px solid rgba(255,255,255,.08); border-radius: 4px; padding: 16px 18px; margin: 18px 0; }
        .box dl { margin: 0; }
        .box dt { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #8a8a8a; margin-top: 10px; }
        .box dt:first-child { margin-top: 0; }
        .box dd { margin: 2px 0 0; color: #fff; font-weight: 600; }
        .gold { color: #d4af37; }
        .foot { padding: 16px 28px 24px; font-family: Arial, Helvetica, sans-serif; font-size: 13px; color: #8a8a8a; border-top: 1px solid rgba(255,255,255,.06); }
    </style>
</head>
<body>
@php
    $carName = $booking->car->name ?? ($details['product_label'] ?? 'Vehicle');
    $packageLabel = $details['rental_package_label'] ?? null;
    $driverLabel = null;
    if (array_key_exists('with_driver', $details) && $details['with_driver'] !== null && $details['with_driver'] !== '') {
        $driverLabel = filter_var($details['with_driver'], FILTER_VALIDATE_BOOLEAN) ? 'With driver' : 'Self-drive';
    } elseif ($booking->with_driver !== null) {
        $driverLabel = $booking->with_driver ? 'With driver' : 'Self-drive';
    }
@endphp
<div class="wrap">
    <div class="head">
        <p>{{ $company }}</p>
        <h1>
            @if($template === 'confirmed')
                Your booking is confirmed
            @elseif($template === 'cancelled')
                Booking update
            @else
                We received your request
            @endif
        </h1>
    </div>
    <div class="body">
        <p>Hello {{ $booking->name }},</p>

        @if($template === 'confirmed')
            <p>Good news — the vehicle is <strong class="gold">available</strong> and your booking <strong>#{{ $booking->booking_number }}</strong> is confirmed.</p>
        @elseif($template === 'cancelled')
            <p>Unfortunately we could not confirm booking <strong>#{{ $booking->booking_number }}</strong> for the dates you requested. Please reply to this email or contact us to choose other dates or another vehicle.</p>
        @else
            <p>Thank you for choosing {{ $company }}. We have received your booking request <strong class="gold">#{{ $booking->booking_number }}</strong>. Our team will review fleet availability and get back to you shortly.</p>
        @endif

        <div class="box">
            <dl>
                <dt>Booking number</dt>
                <dd>#{{ $booking->booking_number }}</dd>

                <dt>Vehicle</dt>
                <dd>{{ $carName }}</dd>

                @if($packageLabel)
                <dt>Preferred package</dt>
                <dd>{{ $packageLabel }}</dd>
                @endif

                @if($driverLabel)
                <dt>Driver option</dt>
                <dd>{{ $driverLabel }}</dd>
                @endif

                @if($booking->booking_type === 'rent')
                    @if($booking->pickup_date)
                    <dt>Pickup</dt>
                    <dd>
                        {{ \Carbon\Carbon::parse($booking->pickup_date)->format('j M Y') }}
                        @if($booking->pickup_time)
                            · {{ \Carbon\Carbon::parse($booking->pickup_time)->format('g:i A') }}
                        @endif
                        @if($booking->pickup_location)
                            · {{ $booking->pickup_location }}
                        @endif
                    </dd>
                    @endif
                    @if($booking->dropoff_date)
                    <dt>Return</dt>
                    <dd>
                        {{ \Carbon\Carbon::parse($booking->dropoff_date)->format('j M Y') }}
                        @if($booking->dropoff_time)
                            · {{ \Carbon\Carbon::parse($booking->dropoff_time)->format('g:i A') }}
                        @endif
                        @if($booking->dropoff_location)
                            · {{ $booking->dropoff_location }}
                        @endif
                    </dd>
                    @endif
                @elseif($booking->preferred_date)
                    <dt>Preferred viewing</dt>
                    <dd>
                        {{ \Carbon\Carbon::parse($booking->preferred_date)->format('j M Y') }}
                        @if($booking->preferred_time)
                            · {{ $booking->preferred_time }}
                        @endif
                    </dd>
                @endif
            </dl>
        </div>

        @if($template === 'received')
            <p>Keep this email for your records. If you need to change anything, reply with your booking number.</p>
        @endif
    </div>
    <div class="foot">
        {{ $company }} · Car hire in Rwanda
    </div>
</div>
</body>
</html>
