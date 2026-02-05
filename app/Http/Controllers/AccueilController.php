<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Upload;
use App\Models\Attribut;
use App\Models\Variation;
use Cart;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        $categories = Categorie::where('level', 0)->with('children.children')->get();
        $produits = Produit::with(['variations.attribut'])->get();
        $marqueLogos = Upload::where('marque', true)->get();
        $cartItems = Cart::instance('cart')->content();
        return view('front-client.accueil.index', compact('categories', 'produits', 'marqueLogos','cartItems'));
    }




    public function categorieShow($slug, Request $request)
    {
        $categories = Categorie::where('level', 0)->get();
        
        // Retrieve category based on slug
        $category = Categorie::where('slug', $slug)->first();

        // Check if the category exists
        if (!$category) {
            abort(404);
        }

        // Fetch category image
        $categoryImage = Upload::where('categorie_id', $category->categorie_id)->first();

        // Fetch products of the category and its subcategories
        $products = Produit::whereIn('id_categorie', function ($query) use ($category) {
            $query->select('categorie_id')
                ->from('categories')
                ->where('categorie_id', $category->categorie_id)
                ->orWhere('parent_id', $category->categorie_id)
                ->orWhereIn('parent_id', function ($query) use ($category) {
                    $query->select('categorie_id')
                        ->from('categories')
                        ->where('parent_id', $category->categorie_id);
                });
        })->get();

        $attributs = Attribut::whereIn('attribut_id', function ($query) use ($category) {
            $query->select('attribut_id')
                ->from('categories_attributs')
                ->where('categorie_id', $category->categorie_id);
        })->get();

        // Filter products based on attributes
        $produitsFiltre = null;
        if ($request->has('attributes')) {
            $attributes = $request->input('attributes');
            $produitsFiltre = Produit::whereIn('id_categorie', function ($query) use ($category) {
                $query->select('categorie_id')
                    ->from('categories')
                    ->where('categorie_id', $category->categorie_id)
                    ->orWhere('parent_id', $category->categorie_id)
                    ->orWhereIn('parent_id', function ($query) use ($category) {
                        $query->select('categorie_id')
                            ->from('categories')
                            ->where('parent_id', $category->categorie_id);
                    });
            });

            foreach ($attributes as $attributeId => $values) {
                $produitsFiltre->whereHas('variations', function ($query) use ($attributeId, $values) {
                    $query->where('attribut_id', $attributeId)
                        ->whereIn('valeur', $values);
                });
            }
            $produitsFiltre = $produitsFiltre->get();
        }

        $cartItems = Cart::instance('cart')->content();

        $selectedValues = $request->input('attributes', []);
        
        return view('front-client.categoriesClient.index', compact('category', 'categoryImage', 'products', 'categories', 'attributs', 'cartItems', 'produitsFiltre', 'selectedValues'));
    }



    public function produitShow($id_produit)
    {
        $produit = Produit::findOrFail($id_produit);

        $categories = Categorie::where('level', 0)->get();

        $marqueProduits = Produit::where('marque', $produit->marque)
                            ->where('id_produit', '!=', $produit->id_produit)
                            ->get();

        $catSim = Produit::where('id_categorie', $produit->id_categorie)
                            ->where('id_produit', '!=', $produit->id_produit)
                            ->get();
        
        $cartItems = Cart::instance('cart')->content();

        $variations = Variation::where('produit_id', $id_produit)->get();

                            
        return view('front-client.produitsClient.index', compact('produit', 'categories', 'marqueProduits', 'catSim','cartItems','variations'));
    }

}
