<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    public function index()
    {
        $sales = SalesOrder::latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'order_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        SalesOrder::create($data);

        return redirect()->route('sales.index')->with('success', 'Transaksi penjualan berhasil ditambahkan.');
    }

    public function update(Request $request, SalesOrder $sale)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $sale->update($data);

        return redirect()->route('sales.index')->with('success', 'Status transaksi penjualan berhasil diperbarui.');
    }

    public function destroy(SalesOrder $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Transaksi penjualan berhasil dihapus.');
    }
}
