<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;
use App\Models\Registration;
use App\Models\Category;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'capacity',
        'price',
        'is_free',
        'category_id',
        'image',
        'created_by',
        'is_active',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        // Use a readable datetime cast; Laravel will serialize as configured
        'start_date' => 'datetime:Y-m-d H:i:s',
        'end_date'   => 'datetime:Y-m-d H:i:s',
        'capacity'   => 'integer',
        'price'      => 'decimal:2',
        'is_free'    => 'boolean',
        'is_active'  => 'boolean',
        'latitude'   => 'decimal:7',
        'longitude'  => 'decimal:7',
    ];

    /**
     * Get the user who created this event.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the category of this event.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the registrations for this event.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(UserMessage::class);
    }

    /**
     * Get the users registered for this event.
     */
    public function registeredUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'registrations', 'event_id', 'user_id')->withTimestamps();
    }

    /**
     * Get the number of available places.
     *
     * @return int
     */
    public function getAvailablePlacesAttribute(): int
    {
        $capacity = (int) $this->capacity;

        // If registrations relation is already loaded, use it to avoid an extra query.
        if ($this->relationLoaded('registrations')) {
            $registered = $this->registrations->count();
        } else {
            $registered = $this->registrations()->count();
        }

        $available = $capacity - $registered;

        return $available > 0 ? $available : 0;
    }

    /**
     * Check if user is already registered for this event.
     */
    public function isUserRegistered($userId): bool
    {
        return $this->registrations()->where('user_id', $userId)->exists();
    }

    /**
     * Check if event has available places.
     */
    public function hasAvailablePlaces(): bool
    {
        return $this->available_places > 0;
    }

    /**
     * Scope: upcoming events (from now).
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_date', '>=', Carbon::now())
                     ->where('is_active', true)
                     ->orderBy('start_date', 'asc');
    }
}