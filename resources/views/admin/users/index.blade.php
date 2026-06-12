<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Kelola & Verifikasi Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="font-bold text-slate-800 text-sm">Daftar Pengguna Portal E-CRM</h3>
                    <p class="text-xs text-slate-400 mt-1">Verifikasi perusahaan (B2B) untuk mengaktifkan metode transaksi menggunakan Purchase Order (PO) resmi serta termin pembayaran Net 30.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 font-semibold border-b uppercase tracking-wider">
                                <th class="p-4">Nama Pengguna</th>
                                <th class="p-4">Tipe Akun</th>
                                <th class="p-4">Kontak & Alamat</th>
                                <th class="p-4">Nama Perusahaan & NPWP</th>
                                <th class="p-4">Tipe Supplier</th>
                                <th class="p-4">Status Verifikasi</th>
                                <th class="p-4 text-center">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-slate-700">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <!-- Nama & Email -->
                                    <td class="p-4 font-bold text-slate-800">
                                        {{ $user->name }}
                                        <span class="block text-[10px] text-slate-400 font-normal">{{ $user->email }}</span>
                                    </td>
                                    <!-- Tipe Akun -->
                                    <td class="p-4">
                                        @if($user->user_type === 'perusahaan')
                                            <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold uppercase text-[9px] border border-blue-200">B2B Perusahaan</span>
                                        @elseif($user->user_type === 'supplier')
                                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold uppercase text-[9px] border border-emerald-200">Supplier Partner</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-800 font-bold uppercase text-[9px] border border-slate-200">B2C Perorangan</span>
                                        @endif
                                    </td>
                                    <!-- Kontak -->
                                    <td class="p-4">
                                        <div class="font-medium text-slate-800">{{ $user->phone_number }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal truncate max-w-[150px]">{{ $user->address }}</div>
                                    </td>
                                    <!-- Perusahaan & NPWP -->
                                    <td class="p-4">
                                        @if($user->user_type === 'perusahaan')
                                            <div class="font-semibold text-slate-800">{{ $user->company_name }}</div>
                                            <div class="text-[10px] text-slate-400">NPWP: {{ $user->company_npwp }}</div>
                                            <div class="text-[10px] text-slate-400">Jabatan: {{ $user->company_position }}</div>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <!-- Tipe Supplier -->
                                    <td class="p-4">
                                        @if($user->user_type === 'supplier')
                                            <div class="font-semibold text-slate-800">{{ $user->supplier_material_type ?? '-' }}</div>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <!-- Status Verifikasi -->
                                    <td class="p-4">
                                        @if($user->verification_status === 'verified')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase border border-green-200">
                                                Verified
                                            </span>
                                        @elseif($user->verification_status === 'rejected')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold uppercase border border-red-200">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase border border-yellow-200">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <!-- Aksi Verifikasi -->
                                    <td class="p-4 text-center">
                                        @if($user->verification_status === 'pending')
                                            <div class="flex items-center justify-center gap-2">
                                                <!-- Approve Form -->
                                                <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="verified">
                                                    <button type="submit" class="px-2.5 py-1 bg-green-700 hover:bg-green-600 text-white rounded text-[10px] font-bold transition">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <!-- Reject Form -->
                                                <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-2.5 py-1 bg-red-600 hover:bg-red-500 text-white rounded text-[10px] font-bold transition">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-slate-400 text-[10px]">Telah Ditinjau</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400">Belum ada pengguna terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
