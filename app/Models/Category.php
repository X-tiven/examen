<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'company_id'];
    protected $allowfilter = ['id', 'name', 'description', 'company_id'];
    protected $allowincluded = ['company', 'products', 'services'];

    public function Company()
    {
        return $this->belongsTo(Company::class);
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
