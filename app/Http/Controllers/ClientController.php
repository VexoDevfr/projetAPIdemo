<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    function ajouterClient(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Requête JSON attendue'], 400);
        }

        $nom = $request->json('nom');
        $prenom = $request->json('prenom');
        $email = $request->json('email');
        $password = $request->json('password');

        if (!$nom || !$prenom || !$email || !$password) {
            return response()->json(['error' => 'nom, prenom, email et password sont obligatoires'], 422);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['error' => 'Email invalide'], 422);
        }
        if (Client::where('email', $email)->exists()) {
            return response()->json(['error' => 'Cet email est déjà utilisé'], 409);
        }
        if (strlen($password) < 8) {
            return response()->json(['error' => 'Le mot de passe doit faire au moins 8 caractères'], 422);
        }

        $client = new Client();
        $client->nom = $nom;
        $client->prenom = $prenom;
        $client->email = $email;
        $client->password = bcrypt($password);
        $client->save();

        return response()->json([
            'status' => 'Client créé',
            'data' => $client,
        ], 201);
    }
}
