<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Suppliers;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $data['header_title'] = "Dashboard";
        $data['products'] = Products::all();
        $data['suppliers'] = Suppliers::all();

        // Calculate total stock dynamically from StockIn minus StockOut
        $data['totalStocks'] = Products::sum('stock');

        return view('Admin.dashboard', $data);
    }

    public function getStockData(Request $request)
    {
        $productId = $request->product_id;
        $week = $request->week; // format YYYY-Www

        $queryIn = StockIn::where('product_id', $productId);
        $queryOut = StockOut::where('product_id', $productId);

        if ($week) {
            $queryIn->whereRaw("YEARWEEK(created_at, 1) = YEARWEEK(STR_TO_DATE(?, '%X-W%V'))", [$week]);
            $queryOut->whereRaw("YEARWEEK(created_at, 1) = YEARWEEK(STR_TO_DATE(?, '%X-W%V'))", [$week]);
        }

        $stockIn = $queryIn->orderBy('created_at')->pluck('quantity');
        $stockOut = $queryOut->orderBy('created_at')->pluck('quantity');

        return response()->json([
            'stockIn' => $stockIn,
            'stockOut' => $stockOut
        ]);
    }
    
}
