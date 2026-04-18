<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['customer', 'product'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('transactions.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Stock tidak mencukupi'])->withInput();
        }

        DB::transaction(function () use ($validated, $product) {
            $totalPrice = $product->price * $validated['quantity'];
            $pointsEarned = $product->points_reward * $validated['quantity'];

            Transaction::create([
                'customer_id' => $validated['customer_id'],
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'points_earned' => $pointsEarned,
            ]);

            $product->decrement('stock', $validated['quantity']);
            
            $customer = Customer::find($validated['customer_id']);
            $customer->increment('total_points', $pointsEarned);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil! Poin telah ditambahkan');
    }
}
