<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    function liste(){
        return response()->json(Produit::all());
    }
    function getProduit($id)
    {
        return response()->json(Produit::query()->find($id));
    }
}
