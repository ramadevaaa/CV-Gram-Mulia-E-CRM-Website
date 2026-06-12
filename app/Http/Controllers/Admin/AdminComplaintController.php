<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ComplaintTicket;
use App\Models\ComplaintMessage;

class AdminComplaintController extends Controller
{
    public function index()
    {
        $tickets = ComplaintTicket::with('user', 'order')->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = ComplaintTicket::with('user', 'order', 'messages.sender')->findOrFail($id);
        return view('admin.tickets.show', compact('ticket'));
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $ticket = ComplaintTicket::findOrFail($id);

        ComplaintMessage::create([
            'ticket_id' => $ticket->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        // Tandai tiket menjadi 'in_progress' ketika admin menanggapi
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return redirect()->route('admin.tickets.show', $ticket->id);
    }

    public function resolve($id)
    {
        $ticket = ComplaintTicket::findOrFail($id);
        $ticket->update(['status' => 'resolved']);

        return redirect()->route('admin.tickets.show', $ticket->id)
            ->with('success', 'Tiket komplain berhasil diselesaikan (status: Resolved).');
    }
}
