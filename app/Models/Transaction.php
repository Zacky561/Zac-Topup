<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
   use Hasfactory;

   protected $guarded = ['id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
