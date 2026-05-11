<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $response = Http::get('https://fakestoreapi.com/products');
        $products = collect($response->json());

        $categories = $products->pluck('category')->unique();

        if(request('search')){
            $products = $products->filter(function($item){
                return str_contains(
                    strtolower($item['title']),
                    strtolower(request('search'))
                );
            });
        }

        if(request('category')){
            $products = $products->where('category', request('category'));
        }

        if(request('sort') == 'asc'){
            $products = $products->sortBy('price');
        }

        if(request('sort') == 'desc'){
            $products = $products->sortByDesc('price');
        }

        return view('products', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}