<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail 
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_id',
        'company_name',
        'field_of_work',
        'career',
        'birth_date',
        'job_interest',
        'cv',
        'passport',
        'role_id',
        'country_origin_id',
        'country_work_id',
        'plan_id',
        'role',
        'status',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];
    // Hotel bookings
    public function hotelBookings()
    {
        return $this->hasMany(HotelBooking::class);
    }

    // Car rentals
    public function carRentals()
    {
        return $this->hasMany(CarRental::class);
    }

    // Tour bookings
    public function tourBookings()
    {
        return $this->hasMany(TourBooking::class);
    }

    // Luggage bookings
    public function luggageBookings()
    {
        return $this->hasMany(LuggageBooking::class);
    }

    /**
     * Get all properties owned by this user
     */
    public function properties()
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    /**
     * Legacy Hotel model rows created by this user (separate from Property listings).
     */
    public function ownedHotels()
    {
        return $this->hasMany(Hotel::class, 'added_by');
    }

    /**
     * Get all hotels owned by this user
     */
    public function hotels()
    {
        return $this->hasMany(Property::class, 'owner_id')->where('property_type', 'hotel');
    }

    /**
     * Get all apartments owned by this user
     */
    public function apartments()
    {
        return $this->hasMany(Property::class, 'owner_id')->where('property_type', 'apartment');
    }

    public const ROLE_USER = 0;
    public const ROLE_SUPER_ADMIN = 1;
    public const ROLE_ADMIN = 2;
    public const ROLE_EDITOR = 3;

    /** Roles that may access the admin panel. */
    public static function panelRoles(): array
    {
        return [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_EDITOR];
    }

    public function isAdmin(): bool
    {
        return in_array((int) ($this->role ?? 0), self::panelRoles(), true);
    }

    public function isEditor(): bool
    {
        return (int) ($this->role ?? 0) === self::ROLE_EDITOR;
    }

    public function isSuperAdmin(): bool
    {
        return strtolower((string) $this->email) === 'admin@iremetech.com';
    }

    public function roleLabel(): string
    {
        return match ((int) ($this->role ?? 0)) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_EDITOR => 'Editor',
            default => 'User',
        };
    }

    /**
     * Admins and the seeded super admin may use the panel without email verification.
     */
    public function exemptFromEmailVerification(): bool
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    /**
     * Do not send verification emails to admin accounts.
     */
    public function sendEmailVerificationNotification(): void
    {
        if ($this->exemptFromEmailVerification()) {
            return;
        }

        parent::sendEmailVerificationNotification();
    }
}
