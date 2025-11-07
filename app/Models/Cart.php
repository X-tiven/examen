<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['quantity', 'user_id', 'product_id', 'service_id'];
    protected $allowfilter = ['id', 'quantity', 'user_id', 'product_id', 'service_id'];
    protected $allowincluded = ['user', 'product', 'service'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Product()
    {
        return $this->belongsTo(Product::class);
    }

    public function Service()
    {
        return $this->belongsTo(Service::class);
    }
}
