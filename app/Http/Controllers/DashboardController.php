<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Rfq;
use App\Models\Order;
use App\Models\ComplaintTicket;
use App\Models\SupplierTender;
use App\Models\SupplierBid;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'admin') {
            // Stats untuk Admin
            $pendingUsersCount = User::where('user_type', '!=', 'admin')->where('verification_status', 'pending')->count();
            $pendingRfqsCount = Rfq::where('status', 'pending_review')->count();
            $activeOrdersCount = Order::whereNotIn('production_status', ['completed'])->count();
            $openTicketsCount = ComplaintTicket::whereIn('status', ['open', 'in_progress'])->count();

            // Ambil data terbaru untuk dashboard admin
            $pendingUsers = User::where('user_type', '!=', 'admin')->where('verification_status', 'pending')->latest()->take(5)->get();
            $rfqs = Rfq::with('user', 'items')->latest()->take(5)->get();
            $orders = Order::with('user', 'rfq')->latest()->take(5)->get();
            $tickets = ComplaintTicket::with('user', 'order')->latest()->take(5)->get();

            return view('dashboard.admin', compact('pendingUsersCount', 'pendingRfqsCount', 'activeOrdersCount', 'openTicketsCount', 'pendingUsers', 'rfqs', 'orders', 'tickets'));
        } 
        
        if ($user->user_type === 'supplier') {
            // Stats untuk Supplier
            $openTendersCount = SupplierTender::where('status', 'open')->count();
            $myBidsCount = SupplierBid::where('supplier_id', $user->id)->count();

            // Tenders dan Bids
            $tenders = SupplierTender::where('status', 'open')->latest()->get();
            $myBids = SupplierBid::with('tender')->where('supplier_id', $user->id)->latest()->get();

            return view('dashboard.supplier', compact('openTendersCount', 'myBidsCount', 'tenders', 'myBids'));
        }

        // Klien Perorangan / Perusahaan (B2C & B2B)
        $myRfqsCount = Rfq::where('user_id', $user->id)->count();
        $myOrdersCount = Order::where('user_id', $user->id)->count();
        $myTicketsCount = ComplaintTicket::where('user_id', $user->id)->count();
        $completedOrdersCount = Order::where('user_id', $user->id)->where('production_status', 'completed')->count();

        $rfqs = Rfq::with('items')->where('user_id', $user->id)->latest()->get();
        $orders = Order::with('rfq')->where('user_id', $user->id)->latest()->get();
        $tickets = ComplaintTicket::where('user_id', $user->id)->latest()->get();

        // CRM: Latest active ticket with last message for chat widget
        $latestTicket = ComplaintTicket::with(['messages' => function ($q) {
            $q->latest()->limit(1);
        }, 'messages.sender'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['open', 'in_progress'])
            ->latest()
            ->first();

        return view('dashboard.client', compact('myRfqsCount', 'myOrdersCount', 'myTicketsCount', 'completedOrdersCount', 'rfqs', 'orders', 'tickets', 'latestTicket'));
    }
}
