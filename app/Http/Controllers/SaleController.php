<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Exports\SaleExport;
use Illuminate\Http\Request;
use Carbon\Carbon;

// TAMBAHKAN INI:
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->get();
        $recent = Sale::with('product')->latest()->take(10)->get();
        return view('sales.index', compact('products', 'recent'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($data['quantity'] > $product->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Sisa: ' . $product->stock]);
        }

        $total = $product->price * $data['quantity'];

        Sale::create([
            'product_id' => $data['product_id'],
            'customer_name' => $data['customer_name'] ?? 'Umum',
            'quantity' => $data['quantity'],
            'total_price' => $total,
            'sale_date' => Carbon::today()
        ]);

        return back()->with('success', 'Penjualan berhasil dicatat!');
    }

    // EXPORT EXCEL
    public function exportExcel()
    {
        // Sekarang 'Excel' akan dikenali
        return Excel::download(new SaleExport, 'riwayat-penjualan-' . date('Y-m-d') . '.xlsx');
    }

    // EXPORT PDF
    public function exportPdf()
    {
        // Sekarang 'Pdf' akan dikenali
        $sales = Sale::with('product')->orderBy('sale_date', 'desc')->get();
        $pdf = Pdf::loadView('sales.pdf', compact('sales'));
        return $pdf->download('riwayat-penjualan-' . date('Y-m-d') . '.pdf');
    }
}