<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Kolektor;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'NamaKolektor' => ['required', 'string', 'max:255'],
            'Email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:kolektor,Email'],
            'NoHp' => ['nullable', 'string', 'max:20'],
            'Password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $kolektor = Kolektor::create([
            'NamaKolektor' => $request->NamaKolektor,
            'Email' => $request->Email,
            'NoHp' => $request->NoHp,
            'Password' => Hash::make($request->Password),
        ]);

        event(new Registered($kolektor));

        Auth::login($kolektor);

        return redirect(route('dashboard', absolute: false));
    }
}
