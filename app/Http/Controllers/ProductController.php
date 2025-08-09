<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\HelperController;

class ProductController extends Controller
{
    public function index() {
        $products = Product::with(['categories', 'brands'])->get();

        return HelperController::jsonResponse($products, 0, "");
    }

    public function getProductById($id) {
        $product = Product::with(['categories', 'brands'])->find($id);

        return HelperController::jsonResponse($product, 0, "");
    }

    public function createNewProduct(Request $request) {
        $params = $request->all();

        // Pillo la lista de categorias separadas por coma
        $categoryList = explode(",", $params['categories']);

        // Creo el producto
        $newProduct = Product::create($params);
        unset($params['categories']);

        // Busco o creo las categorias con esos nombres
        foreach ($categoryList as $category) {
            $c = Category::firstOrCreate(['name' => $category]);
            $newProduct->categories()->attach($c->id);
        }

        return HelperController::jsonResponse($newProduct, 0, "Producto creado con exito");
    }

    public function updateProduct($id, Request $request) {
        $params = $request->all();

        $product = Product::find($id);

        if(!$product) {
            return HelperController::jsonResponse(null, 0, "No existe un producto con esta id");
        }

        $product->update($params);
        return HelperController::jsonResponse($product, 0, "Producto actualizado con exito");
    }

    public function deleteProduct($id) {
        $product = Product::find($id);

        if(!$product) {
            return HelperController::jsonResponse(null, 0, "No existe un producto con esta id");
        }

        $product->delete();
        return HelperController::jsonResponse(null, 0, "Producto eliminado con exito");
    }

    public function searchProducts($name, Request $request) {
        $params = $request->query();

        $products = Product::with(['categories', 'brands'])
                            ->where('name', 'like', '%' . $name . '%')
                            ->get();

        $categories = [];
        $brands = [];
        foreach ($products as $p) {
            foreach ($p->categories as $category) {
                if (!in_array($category->name, $categories)) {
                    $categories[] = $category->name;
                }
            }
            foreach ($p->brands as $brand) {
                if (!in_array($brand->name, $brands)) {
                    $brands[] = $brand->name;
                }
            }
        }

        $data = [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands
        ];

        return HelperController::jsonResponse($data, 0, "");
    }
}
