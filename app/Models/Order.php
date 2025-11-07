<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['date', 'name_customer', 'addres', 'phone', 'status', 'quantity', 'product_id', 'service_id', 'company_id', 'user_id'];
    protected $allowfilter = ['id', 'date', 'name_customer', 'addres', 'phone', 'status', 'quantity', 'product_id', 'service_id', 'company_id', 'user_id'];
    protected $allowincluded = ['user', 'company', 'product', 'service'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Company()
    {
        return $this->belongsTo(Company::class);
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
