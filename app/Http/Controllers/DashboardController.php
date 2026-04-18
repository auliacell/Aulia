<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Reward;
use App\Models\Transaction;
use App\Models\Redemption;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_customers' => Customer::count(),
            'total_products' => Product::count(),
            'total_rewards' => Reward::count(),
            'total_transactions' => Transaction::count(),
            'pending_redemptions' => Redemption::where('status', 'pending')->count(),
        ];

        $recentTransactions = Transaction::with(['customer', 'product'])->latest()->take(5)->get();
        $recentRedemptions = Redemption::with(['customer', 'reward'])->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentTransactions', 'recentRedemptions'));
    }
}
