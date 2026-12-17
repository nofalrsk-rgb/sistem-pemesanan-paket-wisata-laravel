<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = ['user_id', 'package_id', 'booking_code', 'travel_date', 'participants', 'total_price', 'status', 'notes'];
    protected function casts(): array { return ['travel_date' => 'date', 'total_price' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function package(): BelongsTo { return $this->belongsTo(Package::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
}
