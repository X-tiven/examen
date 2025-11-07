<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['brand', 'model', 'year', 'plate', 'type', 'delivery_id'];
    protected $allowfilter = ['id', 'brand', 'model', 'year', 'plate', 'type', 'delivery_id'];
    protected $allowincluded = ['delivery'];

    public function Delivery()
    {
        return $this->belongsTo(Delivery::class);
    }
}
