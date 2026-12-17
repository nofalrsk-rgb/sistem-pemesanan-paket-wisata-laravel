<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = ['name', 'location', 'description', 'image_url'];
    public function packages(): HasMany { return $this->hasMany(Package::class); }
}
