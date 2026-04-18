<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reward;
use App\Models\Redemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicRedemptionController extends Controller
{
    public function showSearch(Request $request)
    {
        // Use pagination for infinite scroll
        $featuredRewards = Reward::where('stock', '>', 0)->latest()->paginate(6);

        if ($request->ajax()) {
            $html = '';
            foreach ($featuredRewards as $reward) {
                $html .= view('partials.reward_card', compact('reward'))->render();
            }
            return response()->json([
                'html' => $html,
                'hasMore' => $featuredRewards->hasMorePages(),
                'nextPage' => $featuredRewards->currentPage() + 1
            ]);
        }

        return view('welcome', compact('featuredRewards'));
    }

    public function search(Request $request)
    {
        $request->validate(['search' => 'required|string']);
        $customer = Customer::where('unique_code', $request->search)->orWhere('phone', $request->search)->first();

        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Member tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'customer' => [
                'name' => $customer->name,
                'unique_code' => $customer->unique_code,
                'total_points' => number_format($customer->total_points, 0),
                'phone' => $customer->phone
            ]
        ]);
    }

    public function processRedemption(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
            'reward_id' => 'required|exists:rewards,id',
        ]);

        $customer = Customer::where('unique_code', $request->search)
            ->orWhere('phone', $request->search)
            ->first();

        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Member tidak ditemukan.'], 404);
        }

        $reward = Reward::findOrFail($request->reward_id);

        if ($customer->total_points < $reward->points_required) {
            return response()->json([
                'success' => false, 
                'message' => "Poin Anda tidak mencukupi. Anda memiliki {$customer->total_points} pts."
            ], 400);
        }

        if ($reward->stock < 1) {
            return response()->json(['success' => false, 'message' => 'Stok hadiah ini habis.'], 400);
        }

        DB::transaction(function () use ($customer, $reward) {
            Redemption::create([
                'customer_id' => $customer->id,
                'reward_id' => $reward->id,
                'points_used' => $reward->points_required,
                'status' => 'pending',
            ]);

            $customer->decrement('total_points', $reward->points_required);
            $reward->decrement('stock');
        });

        return response()->json([
            'success' => true, 
            'message' => "Penukaran {$reward->name} berhasil diajukan! Hubungi admin di outlet kami."
        ]);
    }
}
