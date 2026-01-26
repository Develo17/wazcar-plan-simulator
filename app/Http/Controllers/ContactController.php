<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function sendEmail(Request $request)
    {
        // Validation des données
        $request->validate([
            'userEmail' => 'required|email',
            'userPhone' => 'required|string',
            'carPrice' => 'required|numeric|min:4500000|max:35000000',
            'netSalary' => 'required|numeric|min:250000',
            'depositPercent' => 'required|numeric|min:0|max:50',
            'depositAmount' => 'required|numeric',
            'monthlyPayment' => 'required|numeric',
            'loanDuration' => 'required|numeric|min:6|max:48'
        ]);

        // Récupérer les données de simulation depuis la requête
        $simulationData = $request->only([
            'carPrice', 'netSalary', 'depositPercent', 'depositAmount', 
            'monthlyPayment', 'loanDuration', 'userEmail', 'userPhone'
        ]);

        // Envoyer l'email
        Mail::to('developrogram78@gmail.com')->send(new ContactMail($simulationData));

        // Retourner une réponse JSON pour AJAX
        return response()->json([
            'success' => true,
            'message' => 'Votre demande de contact a été envoyée avec succès. Un conseiller CAR PLAN vous contactera bientôt à l\'adresse email fournie.'
        ]);
    }
}
