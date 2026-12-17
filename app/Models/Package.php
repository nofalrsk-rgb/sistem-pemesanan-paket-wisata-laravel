<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = ['destination_id', 'name', 'description', 'duration_days', 'price', 'quota', 'image_url', 'is_active'];
    protected function casts(): array { return ['price' => 'decimal:2', 'is_active' => 'boolean']; }
    public function destination(): BelongsTo { return $this->belongsTo(Destination::class); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
}
