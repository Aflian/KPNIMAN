<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    // Fungsi untuk update stok otomatis
    public function addStock($qty)
    {
        $this->stok += $qty;
        $this->save();
    }

    public function reduceStock($qty)
    {
        $this->stok -= $qty;
        $this->save();
    }
}
