<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(route('dashboard', absolute: false));
    // }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
        // return redirect()->route('connexion');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));


        $user = Auth::user();
        // dd($user);

        $role = $user->getRoleNames()->first();

        if (!$role) {
        Auth::logout(); // déconnexion immédiate
        return back()->withErrors([
            'role' => "Aucun rôle n'est attribué à votre compte. Veuillez contacter l'administrateur."
        ]);
    }



        // dd($role);

        // get the names of the user's roles
        //$roles = $user->getRoleNames(); // Returns a collection

        // if (!$role || !$user->hasRole($role->name)) {
        //     Auth::logout();
        //     return back()->withErrors(['role_id'=>'Rôle invalide pour cet utilisateur']);
        // }
        // $role->name
         // 🔁 Redirection selon le rôle
        switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'agent':
                return redirect()->route('agent.dashboard');
            case 'manager':
                return redirect()->route('manager.dashboard');
            case 'microfinance': // ✅ correction ici
                return redirect()->route('microfinance.dashboard');
            case 'beneficiaire':
                return redirect()->route('beneficiaire.dashboard');
            default:
                // Si aucun rôle valide n’est trouvé
                Auth::logout();
                return redirect()->route('connexion')->withErrors([
                    'role' => "Rôle utilisateur inconnu. Contactez l'administrateur."
                ]);
            // default:
            // return back()->withErrors([
            //         'role' => "Le rôle <strong>{$role}</strong> n'est pas reconnu. Veuillez contacter l'administrateur."
            //     ]);
        }
    }

    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();
    //     $request->session()->regenerate();

    //     $user = Auth::user();
    //     $role = $user->getRoleNames()->first(); // Récupère le premier rôle de l'utilisateur

    //     // Vérifie si l'utilisateur a un rôle valide
    //     if (!$role) {
    //         Auth::logout(); // Déconnecte l'utilisateur
    //         return back()->withErrors([
    //             'role' => "Aucun rôle n'est attribué à votre compte. Veuillez contacter l'administrateur."
    //         ]);
    //     }

    //     // Si le rôle existe mais n'est pas reconnu dans le switch
    //     switch ($role) {
    //         case 'admin':
    //             return redirect()->route('admin.dashboard');
    //         case 'agent':
    //             return redirect()->route('agent.dashboard');
    //         case 'manager':
    //             return redirect()->route('manager.dashboard');
    //         case 'microfinance':
    //             return redirect()->route('microfinance.dashboard');
    //         case 'beneficiaire':
    //             return redirect()->route('beneficiaire.dashboard');
    //         default:
    //             Auth::logout();
    //             return back()->withErrors([
    //                 'role' => "Le rôle <strong>{$role}</strong> n'est pas reconnu. Veuillez contacter l'administrateur."
    //             ]);
    //     }
    // }


    /**
     *  store nouveau
     */

//     public function store(Request $request)
// {
//     $request->validate([
//         'phone' => ['required'],
//         'password' => ['required'],
//         'role_id' => ['required','integer'],
//     ]);

//     if (!Auth::attempt(['phone' => $request->phone, 'password' => $request->password])) {
//         return back()->withErrors(['phone' => 'Identifiants incorrects']);
//     }

//     $user = Auth::user();
//     $role = Role::find($request->role_id);
//     $role = $user->getRoleNames()->first();

//     // get the names of the user's roles
//     //$roles = $user->getRoleNames(); // Returns a collection

//     if (!$role || !$user->hasRole($role->name)) {
//         Auth::logout();
//         return back()->withErrors(['role_id'=>'Rôle invalide pour cet utilisateur']);
//     }

//     switch ($role->name) {
//         case 'admin': return redirect()->route('admin.dashboard');
//         case 'agent': return redirect()->route('agent.dashboard');
//         case 'manager': return redirect()->route('manager.dashboard');
//         case 'microfiance': return redirect()->route('microfiance.dashboard');
//         case 'beneficiaire': return redirect()->route('beneficiaire.dashboard');
//         default: return redirect('/dashboard');
//     }
// }
}
