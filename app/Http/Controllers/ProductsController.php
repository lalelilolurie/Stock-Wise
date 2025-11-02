<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class ProductsController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Products::all();
        return view('admin.products', compact('products'));
    }

    // Fetch products as JSON
    public function fetch()
    {
        return response()->json(Products::all());
    }

    // Store a new product
    public function store(Request $request)
    {
        $request->validate([
            'productname' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'supplier' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        try {
            $product = Products::create($request->only([
                'productname',
                'stock',
                'description',
                'supplier',
                'date',
            ]));

            return response()->json(['success' => true, 'product' => $product]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Update an existing product
    public function update(Request $request, $id)
    {
        $request->validate([
            'productname' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'supplier' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        try {
            $product = Products::findOrFail($id);
            $product->update($request->only([
                'productname',
                'stock',
                'description',
                'supplier',
                'date',
            ]));

            return response()->json(['success' => true, 'product' => $product]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    // Delete a product
    public function destroy($id)
    {
        try {
            $product = Products::findOrFail($id);
            $product->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
