<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Company;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class OrmController extends Controller
{
    public function test(Request $request)
    {
        $models = [
            'user' => [User::class, ['roles', 'carts', 'orders', 'company', 'delivery']],
            'role' => [Role::class, ['users']],
            'company' => [Company::class, ['user', 'orders', 'categories', 'products', 'services']],
            'delivery' => [Delivery::class, ['user', 'vehicle']],
            'vehicle' => [Vehicle::class, ['delivery']],
            'category' => [Category::class, ['company', 'products', 'services']],
            'service' => [Service::class, ['company', 'carts', 'orders', 'category']],
            'product' => [Product::class, ['company', 'carts', 'orders', 'categories']],
            'cart' => [Cart::class, ['user', 'product', 'service']],
            'order' => [Order::class, ['user', 'company', 'product', 'service']],
         
        ];
        $results = [];
        foreach ($models as $name => [$class, $relations]) {
            if ($record = $class::first()) {
                $record->load($relations);
                $results[$name] = $record;
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Relaciones cargadas correctamente',
            'total_models_tested' => count($results),
            'models_found' => array_keys($results),
            'data' => $results,
        ]);
    }
}
