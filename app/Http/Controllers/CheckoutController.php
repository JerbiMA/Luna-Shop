<?php

namespace App\Http\Controllers;
use App\Models\Categorie;
use App\Models\Commande;
use App\Models\Details_commandes;
use Cart;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(){

        $cartItems = Cart::instance('cart')->content();
        $categories = Categorie::where('level', 0)->get();
        return view('front-client.checkout.index', compact('cartItems','categories'));

    }

    public function showOrderComplete($commandeId)
    {
        $commande = Commande::findOrFail($commandeId);
        $detailsCommande = Details_commandes::where('commande_id', $commandeId)->with('produit')->get();
        $categories = Categorie::where('level', 0)->get();
        $cartItems = Cart::instance('cart')->content();
        return view('front-client.completeOrder.index', compact('commande', 'detailsCommande', 'categories', 'cartItems'));
    }
    //
}
