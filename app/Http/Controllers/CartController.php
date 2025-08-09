<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\HelperController;

class CartController extends Controller
{
    private static $CACHE_KEY = "cart:";

    public function getCart($uuid){
        $key = self::$CACHE_KEY.$uuid;
        if (Cache::has($key)) {
            $cart = Cache::get($key);
            return HelperController::jsonResponse($cart, 200, "");
        }

        return HelperController::jsonResponse(null, 200, "No existe un carrito con esta id");
    }

    public function createOrUpdateCart(Request $request, $uuid = null) {
        // Validate data
        $validatedData = self::validateItemsInRequest($request);
        if(isset($validatedData['error'])) {
            return HelperController::jsonResponse(null, 403, $validatedData['error']);
        }

        // If all goes ok, create or update the cart
        if($uuid == null){
           return self::createNewCart($validatedData);
        } else {
            return self::updateExistingCart($uuid, $validatedData);
        }
    }

    // Generate a new cart and save it on cache
    private function createNewCart($validatedData) {
        $uuid = self::guidv4();
        $key = self::$CACHE_KEY.$uuid;
        $items = [$validatedData];
        Cache::put($key, $items);

        $data = [
            "cart_id" => $key,
            "items" => $items
        ];

        return HelperController::jsonResponse($data, 0, "");
    }

    private function updateExistingCart($uuid, $validatedData) {
        $key = self::$CACHE_KEY.$uuid;
        if (!Cache::has($key)) {
            return HelperController::jsonResponse(null, 200, "No existe un carrito con esta id");
        }

        $cart = Cache::get($key);

        // Update cart items if products are currently inside
        $isNewProduct = true;
        foreach ($cart as $index => $item) {
            if($item['product'] == $validatedData['product']) {
                    $cart[$index]['quantity'] = $item['quantity'] + $validatedData['quantity'];
                    $isNewProduct = false;
            }
        }

        // Put items in cart if the items are new
        if($isNewProduct) {
            $cart[] = $validatedData;
        }

        Cache::put($key, $cart);
        return HelperController::jsonResponse($cart, 0, "");
    }

    private function validateItemsInRequest($request) {
        $rules = [
            'product' => 'required|integer',
            'quantity' => 'required|integer',
        ];

        try {
            $validatedData = $request->validate($rules);
            // TODO -> Buscar si este producto es real con el modelo
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ["error" => $e->validator->errors()->first()];
        }

        return $validatedData;
    }

    /**
     * Function that generates random UUID RFC 4122 compliant
     */
    function guidv4($data = null) {
        // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
        $data = $data ?? random_bytes(16);
        assert(strlen($data) == 16);

        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        // Output the 36 character UUID.
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
