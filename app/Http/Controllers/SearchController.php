<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\Response;

class SearchController extends Controller
{
     public function index(Request $request)
     {
        $query = trim($request->input('search', ''));

        // Guard: empty query returns no results but shows page
        if ($query === '') {
          return response()->json(["Error"=>true]);
        }

        // Basic name/description search (adjust columns to your schema)
       $products = Product::join('category', 'product.cat_id', '=', 'category.cat_id')
    ->select('product.*', 'category.cat_title')
    ->where(function ($q) use ($query) {
        $q->where('product.name', 'like', "%{$query}%")
          ->orWhere('product.description', 'like', "%{$query}%");
    })
    ->orderBy('product.name')
    ->get();

         return response()->json($products);
    }



}
