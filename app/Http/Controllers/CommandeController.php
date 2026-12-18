<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    function addCommande($idClient, $idProduit, $qte)
    {
        $commande = new Commande();
        $commande->id_client = $idClient;
        $commande->id_produit = $idProduit;
        $commande->quantite = $qte;
        $commande->date = now();
        $commande->save();

        return response()->json([
            'status' => "Commande créée",
            'data' => $commande,
        ]);
    }
    function addCommandeJSON(Request $request)
    {
        $commande = new Commande();
        $commande->id_client = $request->json('idClient');
        $commande->id_produit = $request->json('idProduit');
        $commande->quantite = $request->json('qte');
        $commande->date = now();
        $commande->save();

        return response()->json([
            'status' => "Commande créée",
            'data' => $commande,
        ]);
    }

    function listCommandes($idClient)
    {
        $client = Client::find($idClient);
        if (!$client) {
            return response()->json(['error' => 'Client introuvable'], 404);
        }

        return response()->json($client->commandes()->get());
    }

    function listCommandesProduits(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Requête JSON attendue'], 400);
        }
        $client = Client::find($request->json('idClient'));
        if (!$client) {
            return response()->json(['error' => 'Client introuvable'], 404);
        }

        return response()->json($client->commandes()->with('produit')->get());
    }

    function deleteCommande(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Requête JSON attendue'], 400);
        }
        $id = $request->json('idCommande');
        if (!$id) {
            return response()->json(['error' => 'idCommande manquant'], 400);
        }
        if (Commande::destroy($id) === 0) {
            return response()->json(['error' => 'Commande introuvable'], 404);
        }

        return response()->json(['message' => "Commande $id supprimée"]);
    }
}
