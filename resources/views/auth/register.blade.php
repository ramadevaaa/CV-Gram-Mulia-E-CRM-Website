<x-guest-layout>
    <div x-data="{ userType: '{{ old('user_type', 'perorangan') }}' }" class="w-full">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-slate-900 font-heading">Daftar Akun Baru</h2>
            <p class="text-slate-500 text-xs mt-1">Bergabung dengan ekosistem E-CRM CV Griya Alam Mulia</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- User Type Selection (Radio Buttons) -->
            <div>
                <x-input-label for="user_type" :value="__('Saya mendaftar sebagai:')" class="font-bold mb-2 block" />
                <div class="grid grid-cols-3 gap-2">
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition text-center hover:bg-slate-50"
                           :class="userType === 'perorangan' ? 'border-[#004B87] bg-blue-50/40 text-[#004B87] font-semibold' : 'border-slate-200 text-slate-600'">
                        <input type="radio" name="user_type" value="perorangan" x-model="userType" class="hidden">
                        <span class="text-xs">Perorangan</span>
                        <span class="text-[9px] opacity-75 mt-0.5">(B2C Klien)</span>
                    </label>

                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition text-center hover:bg-slate-50"
                           :class="userType === 'perusahaan' ? 'border-[#004B87] bg-blue-50/40 text-[#004B87] font-semibold' : 'border-slate-200 text-slate-600'">
                        <input type="radio" name="user_type" value="perusahaan" x-model="userType" class="hidden">
                        <span class="text-xs">Perusahaan</span>
                        <span class="text-[9px] opacity-75 mt-0.5">(B2B Klien/PT)</span>
                    </label>

                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition text-center hover:bg-slate-50"
                           :class="userType === 'supplier' ? 'border-[#004B87] bg-blue-50/40 text-[#004B87] font-semibold' : 'border-slate-200 text-slate-600'">
                        <input type="radio" name="user_type" value="supplier" x-model="userType" class="hidden">
                        <span class="text-xs">Supplier</span>
                        <span class="text-[9px] opacity-75 mt-0.5">(Bahan Baku)</span>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('user_type')" class="mt-2" />
            </div>

            <!-- Name / PIC Name -->
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap PIC')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Alamat Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Phone Number -->
            <div>
                <x-input-label for="phone_number" :value="__('Nomor WhatsApp / Kontak')" />
                <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')" required />
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
            </div>

            <!-- Address -->
            <div>
                <x-input-label for="address" :value="__('Alamat Lengkap')" />
                <textarea id="address" name="address" rows="2" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>{{ old('address') }}</textarea>
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <!-- B2B Perusahaan Fields -->
            <div x-show="userType === 'perusahaan'" x-transition class="space-y-4" style="display: none;">
                <div>
                    <x-input-label for="company_name" :value="__('Nama Perusahaan (PT/CV)')" />
                    <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name')" ::required="userType === 'perusahaan'" />
                    <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="company_npwp" :value="__('NPWP Badan Usaha')" />
                        <x-text-input id="company_npwp" class="block mt-1 w-full" type="text" name="company_npwp" :value="old('company_npwp')" ::required="userType === 'perusahaan'" />
                        <x-input-error :messages="$errors->get('company_npwp')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="company_position" :value="__('Jabatan Anda')" />
                        <x-text-input id="company_position" class="block mt-1 w-full" type="text" name="company_position" :value="old('company_position')" ::required="userType === 'perusahaan'" />
                        <x-input-error :messages="$errors->get('company_position')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Supplier Fields -->
            <div x-show="userType === 'supplier'" x-transition class="space-y-4" style="display: none;">
                <div>
                    <x-input-label for="supplier_company_name" :value="__('Nama Toko / PT Material')" />
                    <x-text-input id="supplier_company_name" class="block mt-1 w-full" type="text" name="supplier_company_name" :value="old('supplier_company_name')" ::required="userType === 'supplier'" />
                    <x-input-error :messages="$errors->get('supplier_company_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="supplier_material_type" :value="__('Jenis Material Utama (Baja, Besi, dll)')" />
                    <x-text-input id="supplier_material_type" class="block mt-1 w-full" type="text" name="supplier_material_type" :value="old('supplier_material_type')" placeholder="Contoh: Plat Baja, Besi Cor, Stainless Steel" ::required="userType === 'supplier'" />
                    <x-input-error :messages="$errors->get('supplier_material_type')" class="mt-2" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between pt-4">
                <a class="underline text-xs text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    {{ __('Sudah terdaftar?') }}
                </a>

                <x-primary-button class="bg-[#004B87] hover:bg-blue-700 active:bg-[#004B87]">
                    {{ __('Daftar Sekarang') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
