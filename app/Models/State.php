<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = ['id', 'name', 'code'];

    public function lgas(): HasMany
    {
        return $this->hasMany(Lga::class);
    }
}