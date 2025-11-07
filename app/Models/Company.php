<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['company_name', 'legal_representative_name', 'legal_representative_lastname', 'legal_representative_dni', 'nit', 'user_id'];
    protected $allowfilter = ['id', 'company_name', 'legal_representative_name', 'legal_representative_lastname', 'legal_representative_dni', 'nit', 'user_id'];
    protected $allowincluded = ['user', 'orders', 'categories', 'products', 'services'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Orders()
    {
        return $this->hasMany(Order::class);
    }

    public function Categories()
    {
        return $this->hasMany(Category::class);
    }

    public function Products()
    {
        return $this->hasMany(Product::class);
    }

    public function Services()
    {
        return $this->hasMany(Service::class);
    }
}
