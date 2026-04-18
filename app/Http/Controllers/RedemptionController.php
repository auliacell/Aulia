<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use App\Models\Customer;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RedemptionController extends Controller
{
    public function index()
    {
        $redemptions = Redemption::with(['customer', 'reward'])->latest()->get();
        return view('redemptions.index', compact('redemptions'));
    }

    public function create()
    {
        $customers = Customer::where('total_points', '>', 0)->get();
        $rewards = Reward::where('stock', '>', 0)->get();
        return view('redemptions.create', compact('customers', 'rewards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'reward_id' => 'required|exists:rewards,id',
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);
        $reward = Reward::findOrFail($validated['reward_id']);

        if ($customer->total_points < $reward->points_required) {
            return back()->withErrors(['customer_id' => 'Poin customer tidak mencukupi'])->withInput();
        }

        if ($reward->stock < 1) {
            return back()->withErrors(['reward_id' => 'Stock reward habis'])->withInput();
        }

        DB::transaction(function () use ($validated, $customer, $reward) {
            Redemption::create([
                'customer_id' => $validated['customer_id'],
                'reward_id' => $validated['reward_id'],
                'points_used' => $reward->points_required,
                'status' => 'completed',
            ]);

            $customer->decrement('total_points', $reward->points_required);
            $reward->decrement('stock');
        });

        return redirect()->route('redemptions.index')->with('success', 'Redemption berhasil dibuat');
    }

    public function updateStatus(Request $request, Redemption $redemption)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        if ($validated['status'] === 'cancelled' && $redemption->status !== 'cancelled') {
            DB::transaction(function () use ($redemption) {
                $customer = $redemption->customer;
                $reward = $redemption->reward;
                
                $customer->increment('total_points', $redemption->points_used);
                $reward->increment('stock');
                
                $redemption->update(['status' => 'cancelled']);
            });
        } else {
            $redemption->update($validated);
        }

        return redirect()->route('redemptions.index')->with('success', 'Status redemption berhasil diupdate');
    }
}
