<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{

    public function create()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $product = Product::findOrFail($request->product_id);

            $qty = $request->quantity;
            $discount = $request->discount;
            $paid = $request->paid_amount;

            $subtotal = $product->sell_price * $qty;

            $afterDiscount = $subtotal - $discount;

            // 5% vat added
            $vat = $afterDiscount * 0.05;

            $total = $afterDiscount + $vat;

            $due = $total - $paid;

            // Create Sale
            $sale = Sale::create([
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat' => $vat,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
            ]);

            // Create Sale Item
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $qty,
                'price' => $product->sell_price,
                'total' => $subtotal,
            ]);

            // Reduce Stock
            $product->decrement('stock_quantity', $qty);

            DB::commit();

            return back()->with('success', 'Sale Completed Successfully');

        } catch (\Exception $e) {

            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
}