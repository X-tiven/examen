<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'category_id', 'company_id'];
    protected $allowfilter = ['id', 'name', 'description', 'price', 'image', 'category_id', 'company_id'];
    protected $allowincluded = ['company', 'carts', 'orders', 'category'];

    public function Company()
    {
        return $this->belongsTo(Company::class);
    }

    public function Carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function Orders()
    {
        return $this->hasMany(Order::class);
    }

    public function Category()
    {
        return $this->belongsTo(Category::class);
    }
}
