<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('user_type', '!=', 'admin')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'verification_status' => $request->status,
        ]);

        $statusMsg = $request->status === 'verified' ? 'disetujui' : 'ditolak';

        return redirect()->route('admin.users')
            ->with('success', "Akun pengguna {$user->name} berhasil {$statusMsg}.");
    }
}
