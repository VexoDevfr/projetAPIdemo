<?php

use Illuminate\Support\Facades\Route;

Route::get('/produits', [ProduitController::class, "liste"]);
