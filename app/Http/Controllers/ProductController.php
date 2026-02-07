<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name.en' => 'required|string|max:255',
            'name.ar' => 'required|string|max:255',
            'description.en' => 'nullable|string',
            'description.ar' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        Product::create([
            'name' => [
                'en' => $validated['name']['en'],
                'ar' => $validated['name']['ar'],
            ],
            'description' => [
                'en' => $validated['description']['en'] ?? null,
                'ar' => $validated['description']['ar'] ?? null,
            ],
            'price' => $validated['price'],
        ]);

        return redirect()->route('products.index')->with('success', 'Product created');
    }

    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }
}
