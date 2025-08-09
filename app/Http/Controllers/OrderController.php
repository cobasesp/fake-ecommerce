<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function createNewOrder(Request $request)  {
        $params = $request->all();
        return $params;
        // Agregar productos a una order previamente creada
        // $order->products()->attach($productId, ['quantity' => $cantidad]);
    }
}
