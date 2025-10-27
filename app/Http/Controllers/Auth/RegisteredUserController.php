<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Microfinance;
use App\Models\Agence;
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
        // ✅ Charger toutes les microfinances
        $microfinances = \App\Models\Microfinance::all();
        // dd( $microfinances);
        // $microfinances = Microfinance::where('is_active', true)->get();
        // return view('auth.register', compact('microfinances'));
        return view('inscription', compact('microfinances'));
    }

    // public function getAgences(Request $request)
    // {
    //     $agences = Agence::where('microfinance_id', $request->microfinance_id)
    //         ->where('is_active', true)
    //         ->get();

    //     return response()->json($agences);
    // }


    public function getAgences($microfinanceId)
{
    $agences = \App\Models\Agence::where('microfinance_id', $microfinanceId)->get(['id', 'nom']);
    return response()->json($agences);
}



    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    // Validation de base
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        'phone' => ['required', 'string', 'max:20', 'unique:' . User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role' => ['required', 'string'],
        'microfinance_id' => ['nullable', 'exists:microfinances,id'],
        'agence_id' => ['nullable', 'exists:agences,id'],
    ]);

    // Validation conditionnelle : si le rôle est microfinance, ces champs deviennent obligatoires
    if ($request->role === 'microfinance') {
        $request->validate([
            'microfinance_id' => ['required', 'exists:microfinances,id'],
            'agence_id' => ['required', 'exists:agences,id'],
        ]);
    }

    // Création de l'utilisateur
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'role' => $request->role,
        'microfinance_id' => $request->microfinance_id,
        'agence_id' => $request->agence_id,
        'password' => Hash::make($request->password),
    ]);

    // Attribution du rôle (si tu utilises spatie/laravel-permission)
    if ($request->has('role')) {
        $user->assignRole($request->role);
    } else {
        $user->assignRole('beneficiaire');
    }

    // Déclenchement de l’événement Registered
    event(new Registered($user));

    // Connexion automatique de l’utilisateur
    Auth::login($user);

    // Récupération du rôle et redirection selon celui-ci
    $role = $user->getRoleNames()->first();

    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'agent':
            return redirect()->route('agent.dashboard');
        case 'manager':
            return redirect()->route('manager.dashboard');
        case 'microfinance':
            return redirect()->route('microfinance.dashboard');
        case 'beneficiaire':
            return redirect()->route('beneficiaire.dashboard');
        default:
            return redirect('/dashboard');
    }
}

}


