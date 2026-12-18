<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::post('/auth', [AuthController::class, "auth"]);
Route::get('/unauthorized', [AuthController::class, "unauthorized"])->name('login');

// Routes sécurisées : accessibles uniquement avec un token valide
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/logout', [AuthController::class, "logout"]);

    Route::get('/produits', [ProduitController::class, "liste"]);
    Route::get('/produit/{id}', [ProduitController::class, "getProduit"]);

    Route::post('/commande/{idClient}/{idProduit}/{qte}', [CommandeController::class, "addCommande"]);
    Route::post('/ajoutcommande', [CommandeController::class, "addCommandeJSON"]);
    Route::get('/commandes/{idClient}', [CommandeController::class, "listCommandes"]);
    Route::post('/commandes', [CommandeController::class, "listCommandesProduits"]);
    Route::delete('/suppcommande', [CommandeController::class, "deleteCommande"]);

    Route::post('/ajoutclient', [ClientController::class, "ajouterClient"]);
});
