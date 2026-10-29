<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    // Get all products
    public function index()
    {
        return Product::all();
    }
}
