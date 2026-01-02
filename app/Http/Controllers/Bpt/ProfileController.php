<?php

namespace App\Http\Controllers\Bpt;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user's profile with orders and reservations.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $pedidos = $user->pedidos()->with('detalles.producto')->latest()->get();
        $reservas = $user->reservas()->with('pista.complejo')->latest()->get();

        return view('profile.show', [
            'user' => $user,
            'pedidos' => $pedidos,
            'reservas' => $reservas,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.show')->with('status', 'profile-updated');
    }

    /**
     * Update the user's measurements.
     */
    public function updateMedidas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'talla_pie' => 'nullable|string|max:10',
            'talla_camiseta' => 'nullable|string|max:10',
            'talla_pantalon' => 'nullable|string|max:10',
            'altura' => 'nullable|numeric|min:120|max:250',
            'peso' => 'nullable|numeric|min:30|max:200',
            'nivel_juego' => 'nullable|string|in:principiante,intermedio,avanzado,profesional',
            'mano_dominante' => 'nullable|string|in:diestra,zurda',
        ]);

        $request->user()->update($validated);

        return Redirect::route('profile.show')->with('status', 'measurements-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
