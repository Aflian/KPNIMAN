<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $guarded = [];
    
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
