<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ComplaintTicket;
use App\Models\ComplaintMessage;
use App\Models\Order;

class ComplaintController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tickets = ComplaintTicket::with('order')->where('user_id', $user->id)->latest()->get();
        return view('client.tickets.index', compact('tickets'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $orderId = $request->query('order_id');
        
        // Hanya dapat mengeluhkan order milik sendiri
        $orders = Order::where('user_id', $user->id)->get();
        
        return view('client.tickets.create', compact('orders', 'orderId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'attachment_proof' => 'nullable|file|image|mimes:jpg,png,jpeg|max:5120', // Max 5MB
        ]);

        $user = Auth::user();
        
        // Verifikasi bahwa order milik user
        $order = Order::where('user_id', $user->id)->findOrFail($request->order_id);

        $filePath = null;
        if ($request->hasFile('attachment_proof')) {
            $filePath = $request->file('attachment_proof')->store('complaints/proofs', 'public');
        }

        $ticket = ComplaintTicket::create([
            'order_id' => $order->id,
            'user_id' => $user->id,
            'subject' => $request->subject,
            'description' => $request->description,
            'attachment_proof_path' => $filePath,
            'status' => 'open',
        ]);

        // Kirim pesan deskripsi awal ke percakapan tiket
        ComplaintMessage::create([
            'ticket_id' => $ticket->id,
            'sender_id' => $user->id,
            'message' => "Deskripsi Masalah:\n" . $request->description,
        ]);

        return redirect()->route('client.tickets.show', $ticket->id)
            ->with('success', 'Tiket keluhan berhasil dibuat. Hubungi kami langsung melalui chat di bawah ini.');
    }

    public function show($id)
    {
        $user = Auth::user();
        $ticket = ComplaintTicket::with('order', 'messages.sender')->where('user_id', $user->id)->findOrFail($id);
        return view('client.tickets.show', compact('ticket'));
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $ticket = ComplaintTicket::where('user_id', $user->id)->findOrFail($id);

        ComplaintMessage::create([
            'ticket_id' => $ticket->id,
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);

        // Update status tiket kembali ke open/in_progress jika sudah resolved
        if ($ticket->status === 'resolved' || $ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        return redirect()->route('client.tickets.show', $ticket->id);
    }
}
