<?php

namespace App\Services;

use App\Mail\AdminNotification;
use App\Mail\CarBookingCustomerMail;
use App\Models\CarRental;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ReservationNotificationService
{
    public function buildMessage(array $data, ?string $companyName = null): string
    {
        $company = $companyName ?? config('app.name', 'Masai Business Travels');
        $lines = [
            $company . ' — New Reservation',
            'Booking #: ' . $data['booking_number'],
            '',
            'Full name: ' . $data['name'],
            'Phone: ' . $data['phone'],
            'Email: ' . $data['email'],
            'Booking type: ' . $data['booking_type'],
            'Address: ' . ($data['full_address'] ?? '—'),
            'Time needed: ' . ($data['time_needed'] ?? '—'),
        ];

        if (!empty($data['product_label'])) {
            $lines[] = 'Product: ' . $data['product_label'];
        }
        if (! empty($data['rental_package_label'])) {
            $lines[] = 'Package: ' . $data['rental_package_label'];
        }
        if (! empty($data['rental_duration'])) {
            $lines[] = 'Rental duration: ' . $data['rental_duration'];
        }
        if (array_key_exists('with_driver', $data) && $data['with_driver'] !== null && $data['with_driver'] !== '') {
            $withDriver = filter_var($data['with_driver'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($withDriver !== null) {
                $lines[] = 'Driver: ' . ($withDriver ? 'With driver' : 'Self-drive');
            }
        }
        if (! empty($data['pickup_date'])) {
            $pickup = $data['pickup_date'];
            if (! empty($data['pickup_time'])) {
                $pickup .= ' at ' . $data['pickup_time'];
            }
            $lines[] = 'Pickup: ' . $pickup;
        }
        if (! empty($data['dropoff_date'])) {
            $dropoff = $data['dropoff_date'];
            if (! empty($data['dropoff_time'])) {
                $dropoff .= ' at ' . $data['dropoff_time'];
            }
            $lines[] = 'Return: ' . $dropoff;
        }
        if (! empty($data['pickup_location'])) {
            $lines[] = 'Pickup location: ' . $data['pickup_location'];
        }
        if (! empty($data['dropoff_location'])) {
            $lines[] = 'Return location: ' . $data['dropoff_location'];
        }
        if (! empty($data['preferred_date'])) {
            $lines[] = 'Preferred viewing date: ' . $data['preferred_date'];
        }
        if (! empty($data['preferred_time'])) {
            $lines[] = 'Preferred viewing time: ' . $data['preferred_time'];
        }
        if (! empty($data['additional_request'])) {
            $lines[] = 'Additional request: ' . $data['additional_request'];
        }

        return implode("\n", $lines);
    }

    public function whatsappUrl(string $phone, string $message): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '') {
            return null;
        }

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($message);
    }

    public function notifyAdmin(array $data, Setting $setting, bool $send = false): void
    {
        if (! $send) {
            return;
        }

        $channels = app(SubmissionChannelService::class);
        $email = $channels->adminEmail($setting, 'booking') ?: $setting->booking_email ?: $setting->email;
        if (! $email) {
            return;
        }

        $company = $setting->company ?? 'Masai Business Travels';
        $body = $this->buildMessage($data, $company);

        try {
            Mail::to($email)->send(new AdminNotification([
                'subject' => 'New car booking #' . $data['booking_number'] . ' — ' . $company,
                'greeting' => 'Hello,',
                'body' => $body,
                'lastline' => 'Open Car bookings in admin to confirm whether this vehicle is available for the requested dates and package.',
            ]));
        } catch (Throwable $e) {
            Log::warning('Failed to email admin about car booking: ' . $e->getMessage());
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function notifyCustomerBookingReceived(CarRental $booking, Setting $setting, array $payload = []): bool
    {
        if (! filled($booking->email)) {
            return false;
        }

        $booking->loadMissing('car');
        $company = $setting->company ?? 'Masai Business Travels';

        try {
            Mail::to($booking->email)->send(new CarBookingCustomerMail($booking, 'received', array_merge($payload, [
                'company' => $company,
            ])));

            return true;
        } catch (Throwable $e) {
            Log::warning('Failed to email customer booking receipt: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function notifyCustomerBookingStatus(CarRental $booking, Setting $setting, string $status, array $payload = []): bool
    {
        if (! filled($booking->email)) {
            return false;
        }

        $template = $status === 'confirmed' ? 'confirmed' : ($status === 'cancelled' ? 'cancelled' : null);
        if (! $template) {
            return false;
        }

        $booking->loadMissing('car');
        $company = $setting->company ?? 'Masai Business Travels';

        try {
            Mail::to($booking->email)->send(new CarBookingCustomerMail($booking, $template, array_merge($payload, [
                'company' => $company,
            ])));

            return true;
        } catch (Throwable $e) {
            Log::warning('Failed to email customer booking status: ' . $e->getMessage());

            return false;
        }
    }
}
