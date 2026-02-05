<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Produit;
use Cart;
class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::instance('cart')->content();
        
        $categories = Categorie::where('level', 0)->get();

        return view('front-client.cart.index', compact('cartItems','categories'));
    }

    public function addToCart(Request $request){

        $product = Produit::find($request->id);

        $price = $product->prix ? $product->prix : $product->prix;

        $uploadPath = $product->uploads->first()->path;
        $options = ['image' => $uploadPath,];

        Cart::instance('cart')->add($product->id_produit,$product->nom_produit,$request->quantity,$price,$options)->associate('App\Models\Produit');
        
        return redirect()->back()->with('message','Success ! Item has been added successfully!');
    }

    
    public function updateCart(Request $request)
    {
        Cart::instance('cart')->update($request->rowId,$request->quantity);
        return redirect()->route('cart.show');
    } 

    public function removeCart(Request $request)
    {
        $rowId = $request->rowId;
        Cart::instance('cart')->remove($rowId);
        return redirect()->back();
    }

    public function clearCart()
    {
        Cart::instance('cart')->destroy();
        return redirect()->route('cart.show');
    }
    
}
