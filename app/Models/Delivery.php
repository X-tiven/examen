<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['gender', 'birth_date', 'vehicle_type', 'dni_document_front', 'dni_document_back', 'user_id'];
    protected $allowfilter = ['id', 'gender', 'birth_date', 'vehicle_type', 'dni_document_front', 'dni_document_back', 'user_id'];
    protected $allowincluded = ['user', 'vehicle'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Vehicle()
    {
        return $this->hasOne(vehicle::class);
    }
}
