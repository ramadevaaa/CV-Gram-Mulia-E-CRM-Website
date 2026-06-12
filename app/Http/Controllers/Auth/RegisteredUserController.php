<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'user_type' => ['required', 'in:perorangan,perusahaan,supplier'],
            'phone_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'company_name' => ['required_if:user_type,perusahaan', 'nullable', 'string', 'max:255'],
            'company_npwp' => ['required_if:user_type,perusahaan', 'nullable', 'string', 'max:50'],
            'company_position' => ['required_if:user_type,perusahaan', 'nullable', 'string', 'max:100'],
            'supplier_company_name' => ['required_if:user_type,supplier', 'nullable', 'string', 'max:255'],
            'supplier_material_type' => ['required_if:user_type,supplier', 'nullable', 'string', 'max:255'],
        ]);

        $userType = $request->user_type;
        $verificationStatus = ($userType === 'perorangan') ? 'verified' : 'pending';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => $userType,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'company_name' => $userType === 'perusahaan' ? $request->company_name : ($userType === 'supplier' ? $request->supplier_company_name : null),
            'company_npwp' => $userType === 'perusahaan' ? $request->company_npwp : null,
            'company_position' => $userType === 'perusahaan' ? $request->company_position : null,
            'supplier_material_type' => $userType === 'supplier' ? $request->supplier_material_type : null,
            'verification_status' => $verificationStatus,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
