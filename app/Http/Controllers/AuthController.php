<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const ADMIN_EMAIL_PATTERN = '/^admin.*@biblio\.com$/i';

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

            $user = $request->user();

            // Lecteur sans genres : il les choisit d'abord
            if ($user && ! $user->administrateur()->exists() && $user->genresChoisis()->count() === 0) {
                return redirect()->route('preferences.genres');
            }

            return redirect()->route('dashboard')
                ->with('successMsg', 'Connexion réussie.');
        }

        return back()
            ->withErrors(['email' => 'Identifiants invalides.'])
            ->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
    'nom' => ['required', 'string', 'max:100'],
    'prenom' => ['required', 'string', 'max:100'],
    'email' => ['required', 'email', 'max:190', 'unique:UTILISATEUR,email'],
    'password' => ['required', 'string', 'min:6', 'confirmed'],
], [
    'email.unique' => 'Cet email est déjà utilisé. Essayez par exemple admin1@biblio.com.',
]);

$user = User::create([
    'nom' => $data['nom'],
    'prenom' => $data['prenom'],
    'email' => $data['email'],
    'mot_de_passe' => Hash::make($data['password']),
    'date_inscription' => now(),
]);

$email = strtolower($data['email']);
$isAdminEmail = (bool) preg_match('/^admin\d*@biblio\.com$/i', $email);

if ($isAdminEmail) {
    \Illuminate\Support\Facades\DB::table('ADMINISTRATEUR')->updateOrInsert(
        ['id_user' => $user->id_user],
        ['niveau_droits' => 'standard']
    );

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard')
        ->with('successMsg', 'Compte administrateur créé.');
}

Auth::login($user);
$request->session()->regenerate();

return redirect()->route('preferences.genres')
    ->with('successMsg', 'Compte créé. Choisissez vos genres préférés.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}