<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'quantity', 'image', 'quantity', 'category_id', 'company_id'];
    protected $allowfilter = ['id', 'name', 'description', 'price', 'quantity', 'image', 'quantity', 'category_id', 'company_id'];
    protected $allowincluded = ['company', 'carts', 'orders', 'categories'];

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

    public function Categories()
    {
        return $this->belongsTo(Category::class);
    }
}
