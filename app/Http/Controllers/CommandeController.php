<?php

namespace App\Http\Controllers;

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
}
