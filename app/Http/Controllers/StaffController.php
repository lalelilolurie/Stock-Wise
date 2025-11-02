<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\StockAdjustment;
use Carbon\Carbon;

class StaffController extends Controller
{
    // Show dashboard
    public function index()
    {
        $products = Products::all();
        return view('staff.dashboard', compact('products'));
    }

    // Get current stock
    public function getProductStock(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $productId = $request->product_id;

        $stockIn = StockAdjustment::where('product_id', $productId)
            ->whereIn('type', ['Return','Manual Adjustment'])
            ->sum('quantity');

        $stockOut = StockAdjustment::where('product_id', $productId)
            ->whereIn('type', ['Export/Sale','Damage','Loss'])
            ->sum('quantity');

        $currentStock = ($product = \App\Models\Products::find($productId))->stock ?? 0;
        $currentStock = $currentStock + $stockIn - $stockOut;

        return response()->json(['currentStock' => $currentStock]);
    }

    // Submit adjustment
    public function submitAdjustment(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'adjustment_type' => 'required|string',
            'quantity' => 'required|numeric|min:0',
            'unit_price' => 'required|numeric|min:0',
            'reason' => 'nullable|string'
        ]);

        StockAdjustment::create([
            'product_id' => $request->product_id,
            'type' => $request->adjustment_type,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'reason' => $request->reason,
        ]);

        return response()->json(['status'=>'success','message'=>'Adjustment processed successfully']);
    }

    // Get adjustment history
    public function getHistory()
    {
        $history = StockAdjustment::with('product')->orderBy('created_at', 'desc')->get();

        $data = $history->map(function($item) {
            return [
                'date' => $item->created_at->format('Y-m-d'),
                'product' => $item->product->productname ?? 'N/A', // <-- product name from relation
                'type' => $item->type,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'reason' => $item->reason,
                'status' => $item->status ?? 'Completed',
            ];
        });

        return response()->json($data);
    }
}
