<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Suppliers;

class SuppliersController extends Controller
{
    // 🟢 Display all suppliers (for the frontend page)
    public function index()
    {
        return view('admin.suppliers');
    }

    // 🟢 Fetch all suppliers (for JS fetch)
    public function fetch()
    {
        $suppliers = Suppliers::all();
        return response()->json($suppliers);
    }

    // 🟢 Store new supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'suppliername' => 'required|string|max:255',
        ]);

        $supplier = Suppliers::create($validated);

        return response()->json([
            'message' => 'Supplier added successfully',
            'supplier' => $supplier,
        ]);
    }

    // 🟡 Update supplier
    public function update(Request $request, $id)
    {
        $supplier = Suppliers::findOrFail($id);

        $validated = $request->validate([
            'suppliername' => 'required|string|max:255',
        ]);

        $supplier->update($validated);

        return response()->json([
            'message' => 'Supplier updated successfully',
            'supplier' => $supplier,
        ]);
    }

    // 🔴 Delete supplier
    public function destroy($id)
    {
        $supplier = Suppliers::findOrFail($id);
        $supplier->delete();

        return response()->json(['message' => 'Supplier deleted successfully']);
    }
}
