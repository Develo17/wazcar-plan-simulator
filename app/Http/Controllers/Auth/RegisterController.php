<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        // Log pour déboguer
        \Log::info('Register request received', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'headers' => $request->headers->all(),
            'data' => $request->all()
        ]);

        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255|unique:utilisateurs',
            'password' => 'required|string|min:8|confirmed',
            'civilite' => 'required|string|in:M,Mme',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|regex:/^[0-9]{8}$/',
            'profession' => 'required|string',
            'entreprise' => 'required|string|max:255',
            'secteur' => 'required|string',
            'poste' => 'required|string|max:255',
            'anciennete' => 'required|string',
            'revenu_mensuel' => 'required|numeric|min:150000',
            'ville' => 'required|string',
            'quartier' => 'nullable|string',
            'logement' => 'required|string|in:proprietaire,locataire,chez_parents',
            'type_vehicule' => 'required|string',
            'budget' => 'required|numeric|min:3000000',
            'delai' => 'required|string',
            'conditions' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            Log::error('Validation errors', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Créer l'utilisateur avec toutes les données
        $utilisateur = Utilisateur::create([
            'civilite' => $request->civilite,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'profession' => $request->profession,
            'entreprise' => $request->entreprise,
            'secteur' => $request->secteur,
            'poste' => $request->poste,
            'anciennete' => $request->anciennete,
            'revenu_mensuel' => $request->revenu_mensuel,
            'ville' => $request->ville,
            'quartier' => $request->quartier,
            'logement' => $request->logement,
            'type_vehicule' => $request->type_vehicule,
            'budget' => $request->budget,
            'delai_achat' => $request->delai,
        ]);

        // Connexion automatique après inscription
        auth()->login($utilisateur);

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie !',
            'data' => [
                'user_id' => $utilisateur->id,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'redirect' => '/dashboard'
            ]
        ]);
    }
}