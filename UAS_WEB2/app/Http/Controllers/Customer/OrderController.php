<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('customer_id', Auth::id())
            ->with(['fromRank', 'toRank', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function create()
    {
        $ranks = Rank::orderBy('order_index')->get();
        return view('customer.orders.create', compact('ranks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_rank_id'  => 'required|exists:ranks,id',
            'to_rank_id'    => 'required|exists:ranks,id',
            'from_star'     => 'required|integer|min:0|max:1000',
            'to_star'       => 'required|integer|min:0|max:1000',
            'game_username' => 'required|string|max:100',
            'game_password' => 'required|string|max:100',
            'game_server'   => 'nullable|string|max:50',
            'note'          => 'nullable|string|max:500',
        ]);

        $fromRank = Rank::find($validated['from_rank_id']);
        $toRank   = Rank::find($validated['to_rank_id']);

        $fromRankOrder = $fromRank?->order_index;
        $toRankOrder   = $toRank?->order_index;

        $fromStarError = $this->validateStarForRank($fromRankOrder, (int) $validated['from_star'], 'from_star');
        if ($fromStarError) {
            return back()->withErrors(['from_star' => $fromStarError]);
        }

        $toStarError = $this->validateStarForRank($toRankOrder, (int) $validated['to_star'], 'to_star');
        if ($toStarError) {
            return back()->withErrors(['to_star' => $toStarError]);
        }

        // Validasi rank tujuan tidak boleh lebih rendah
        if ($toRank->order_index < $fromRank->order_index) {
            return back()->withErrors(['to_rank_id' => 'Rank tujuan tidak boleh lebih rendah dari rank saat ini.']);
        }

        if ($toRank->order_index === $fromRank->order_index && $validated['to_star'] <= $validated['from_star']) {
            return back()->withErrors(['to_star' => 'Jika rank tujuan sama dengan rank awal, bintang tujuan harus lebih besar dari bintang awal.']);
        }

        $totalPrice = $this->calculateTotalPrice($fromRank, $toRank, $validated['from_star'], $validated['to_star']);

        $order = Order::create([
            'customer_id'   => Auth::id(),
            'from_rank_id'  => $validated['from_rank_id'],
            'to_rank_id'    => $validated['to_rank_id'],
            'from_star'     => $validated['from_star'],
            'to_star'       => $validated['to_star'],
            'total_price'   => max($totalPrice, 0),
            'game_username' => $validated['game_username'],
            'game_password' => $validated['game_password'],
            'game_server'   => $validated['game_server'],
            'note'          => $validated['note'],
            'status'        => 'pending',
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Order berhasil dibuat! Silakan lakukan pembayaran.');
    }

    private function validateStarForRank(?int $rankOrder, int $star, string $field)
    {
        if ($rankOrder === null) {
            return 'Rank tidak valid.';
        }

        if ($rankOrder <= 6) {
            if ($star < 1 || $star > 5) {
                return 'Untuk rank Warrior sampai Legend, bintang harus antara 1 sampai 5.';
            }
        } elseif ($rankOrder === 7) {
            if ($star < 1 || $star > 24) {
                return 'Untuk Mythic, bintang harus antara 1 sampai 24.';
            }
        } elseif ($rankOrder === 8) {
            if ($star < 25 || $star > 49) {
                return 'Untuk Mythical Honor, bintang harus antara 25 sampai 49.';
            }
        } elseif ($rankOrder === 9) {
            if ($star < 50 || $star > 99) {
                return 'Untuk Mythical Glory, bintang harus antara 50 sampai 99.';
            }
        } else {
            if ($star < 100) {
                return 'Untuk Mythical Immortal, bintang harus minimal 100.';
            }
        }

        return null;
    }

    private function calculateTotalPrice(Rank $fromRank, Rank $toRank, int $fromStar, int $toStar): int
    {
        if ($fromRank->order_index === $toRank->order_index) {
            $totalPrice = 0;
            for ($star = $fromStar; $star < $toStar; $star++) {
                $totalPrice += $fromRank->price_per_star;
            }
            return max($totalPrice, 0);
        }

        $totalPrice = 0;
        $fromRange = $this->getRankStarRange($fromRank->order_index);
        $toRange = $this->getRankStarRange($toRank->order_index);

        // Tambahkan sisa bintang pada rank awal sampai batas rank tersebut
        for ($star = $fromStar; $star < $fromRange['max']; $star++) {
            $totalPrice += $fromRank->price_per_star;
        }

        // Tambahkan seluruh bintang pada rank di tengah jika ada
        for ($rankOrder = $fromRank->order_index + 1; $rankOrder < $toRank->order_index; $rankOrder++) {
            $rank = Rank::where('order_index', $rankOrder)->first();
            if (!$rank) {
                continue;
            }
            $range = $this->getRankStarRange($rankOrder);
            $starsInRank = $range['max'] - $range['min'] + 1;
            $totalPrice += $starsInRank * $rank->price_per_star;
        }

        // Tambahkan bintang pada rank tujuan dari awal rank sampai to_star
        $targetStars = $toStar - $toRange['min'] + 1;
        $totalPrice += max($targetStars, 0) * $toRank->price_per_star;

        return max($totalPrice, 0);
    }

    private function getRankStarRange(int $rankOrder): array
    {
        if ($rankOrder <= 6) {
            return ['min' => 1, 'max' => 5];
        }

        if ($rankOrder === 7) {
            return ['min' => 1, 'max' => 24];
        }

        if ($rankOrder === 8) {
            return ['min' => 25, 'max' => 49];
        }

        if ($rankOrder === 9) {
            return ['min' => 50, 'max' => 99];
        }

        return ['min' => 100, 'max' => 1000];
    }

    public function show(Order $order)
    {
        // Pastikan hanya customer pemilik yang bisa lihat
        abort_if($order->customer_id !== Auth::id(), 403);

        $order->load(['fromRank', 'toRank', 'joki', 'payment', 'review']);
        return view('customer.orders.show', compact('order'));
    }

    public function uploadPayment(Request $request, Order $order)
    {
        abort_if($order->customer_id !== Auth::id(), 403);
        abort_if(!in_array($order->status, ['pending']), 403);

        $request->validate([
            'proof_image' => 'required|image|max:2048',
            'method'      => 'required|in:transfer_bank,dana,ovo,gopay,qris',
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'order_id'    => $order->id,
            'amount'      => $order->total_price,
            'method'      => $request->input('method'),
            'status'      => 'pending',
            'proof_image' => $path,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }
}
