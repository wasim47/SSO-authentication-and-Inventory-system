<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\JournalEntry;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::latest()->get();

    // Calculate total inventory value
    $totalInventoryValue = $products->sum(function ($product) {
        return $product->purchase_price * $product->stock_quantity;
    });

    return view('products.index', compact('products', 'totalInventoryValue'));
}

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Validate
        $request->validate([
            'name' => 'required',
            'purchase_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'stock_quantity' => 'required|integer'
        ]);

        // Save product
        $product = Product::create([
            'name' => $request->name,
            'purchase_price' => $request->purchase_price,
            'sell_price' => $request->sell_price,
            'stock_quantity' => $request->stock_quantity
        ]);

        // Calculate inventory value
        $inventoryValue = $request->purchase_price * $request->stock_quantity;

        // Double Entry for Opening Stock
        JournalEntry::insert([
            [
                'date' => now(),
                'account_name' => 'Inventory',
                'debit' => $inventoryValue,
                'credit' => 0,
                'description' => 'Opening Stock for ' . $product->name
            ],
            [
                'date' => now(),
                'account_name' => 'Capital',
                'debit' => 0,
                'credit' => $inventoryValue,
                'description' => 'Opening Stock Capital Entry'
            ]
        ]);

        return redirect()->back()->with('success', 'Product Created with Opening Journal Entry');
    }
}