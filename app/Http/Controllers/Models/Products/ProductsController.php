<?php namespace App\Http\Controllers\Models\Products;

use App\Http\Controllers\Controller;
use App\Models\CatalogProductEntity;
use App\Models\Tag;

class ProductsController extends Controller {

    /**
     * Show all Tags
     *
     */
    public function index()
    {
        // testing. Actual DB has 52,000+. Will fail on built-in webserver
        $products = CatalogProductEntity::where('entity_id', '>', 52000)->get();

        return [
            "data" => $products
        ];
    }

    /**
     * Get tag by ID
     *
     */
    public function show($id)
    {
        $product = CatalogProductEntity::find($id);

        return [
            'data' => $product
        ];
    }
}