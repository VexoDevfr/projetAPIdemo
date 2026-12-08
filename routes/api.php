<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ProduitController;
use Illuminate\Support\Facades\Route;

Route::get('/produits', [ProduitController::class, "liste"]);
Route::get('/produit/{id}', [ProduitController::class, "getProduit"]);
Route::post('/commande/{idClient}/{idProduit}/{qte}', [CommandeController::class, "addCommande"]);
Route::post('/ajoutcommande', [CommandeController::class, "addCommandeJSON"]);
Route::post('/auth', [AuthController::class, "auth"]);
Route::get('/logout', [AuthController::class, "logout"])->middleware('auth:sanctum');
