<?php

namespace App\Mail;

use App\Models\CarRental;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CarBookingCustomerMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $details
     */
    public function __construct(
        public CarRental $booking,
        public string $template = 'received',
        public array $details = []
    ) {}

    public function envelope(): Envelope
    {
        $company = $this->details['company'] ?? config('app.name', 'Masai Business Travels');
        $number = $this->booking->booking_number ?? $this->booking->id;

        $subject = match ($this->template) {
            'confirmed' => "Booking #{$number} confirmed — {$company}",
            'cancelled' => "Booking #{$number} update — {$company}",
            default => "We received your booking request #{$number} — {$company}",
        };

        return new Envelope(
            subject: $subject,
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name', $company)
            ),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.car-booking-customer',
            with: [
                'booking' => $this->booking,
                'template' => $this->template,
                'details' => $this->details,
                'company' => $this->details['company'] ?? config('app.name', 'Masai Business Travels'),
            ]
        );
    }
}
