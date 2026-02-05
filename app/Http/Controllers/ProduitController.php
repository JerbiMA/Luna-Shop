<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Variation;
use App\Models\Upload;
use Illuminate\Support\Facades\DB;

class ProduitController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:produit-list|produit-create|produit-edit|produit-delete', ['only' => ['index','show']]);
         $this->middleware('permission:produit-create', ['only' => ['create','store']]);
         $this->middleware('permission:produit-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:produit-delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $les_produits = Produit::all();
        return view('produits.index', ['les_produits' => $les_produits]);
    }

    public function create()
    {
        $categories = Categorie::all();
        
        return view('produits.create', compact('categories'));
    }


    public function store(Request $request)
    {
        // dd($request->all());
        // Store produit_id before the first foreach loop starts
        $produit_id = null;

        foreach ($request->input('prix') as $index => $prix) {
            // Create a new product instance
            $produit = new Produit();

            // Assign the request data to the product attributes
            $produit->nom_produit = $request->input('nom');
            $produit->description_produit = $request->input('description');
            $produit->qt_stock = $request->input('quantite');
            $produit->stock_avertissement = $request->input('stock_avertissement');
            $produit->payement_en_livrison = $request->input('paiement_en_livraison');
            $produit->marque = $request->input('marque');
            $produit->prix = $prix;
            $produit->id_categorie = $request->input('last_selected_child_id');

            // Handle start and end remise dates if provided
            if ($request->has('startremise')) {
                $startRemise = \DateTime::createFromFormat('m/d/Y', $request->input('startremise'));
                $produit->debut_remise = $startRemise->format('Y-m-d');
            }

            if ($request->has('endremise')) {
                $endRemise = \DateTime::createFromFormat('m/d/Y', $request->input('endremise'));
                $produit->fin_remise = $endRemise->format('Y-m-d');
            }

            // Save the product to the database
            $produit->save();

            // Store the produit_id if it's not already set
            if ($produit_id === null) {
                $produit_id = $produit->id_produit;
            }
            $ipi= $produit->id_produit;

            // Handle the corresponding image for this product
            $imageNameKey = "image." . $index;
            if ($request->hasFile($imageNameKey)) {
                $path = $request->file($imageNameKey)->store('uploads', 'public');
                $upload = new Upload();
                $upload->path = $path;
                $upload->type = 'image';
                $upload->produit_id = $ipi;
                $upload->categorie_id = null;
                $upload->marque = false;
                $upload->save();
            }

        }

        if ($request->hasFile($request->file('logo'))) {
        $path = $request->file('logo')->store('uploads', 'public');
            $upload = new Upload();
            $upload->path = $path;
            $upload->type = 'image';
            $upload->produit_id = null;
            $upload->categorie_id = null;
            $upload->marque = true;
            $upload->save();
        }

            
        // dd($request->input('valeur'));

        // Initialize a counter for variations
        $variationCounter = 0;

        // Loop through the hidden inputs
        foreach ($request->input('attribut') as $index => $attribut) {
            // Check if the 'valeur' array and the current index exist
            if (isset($request->input('valeur')[$index])) {
                // Get the value for this iteration
                $valeur = $request->input('valeur')[$index];

                // If the valeur is null, skip this iteration
                if ($valeur === null) {
                    continue; // Skip to the next iteration
                }

                // Create a new variation instance
                $variation = new Variation();

                // Assign the request data to the variation attributes
                $variation->produit_id = $produit_id;
                $variation->attribut_id = $attribut; // Use the value from the hidden input directly
                $variation->valeur = $valeur;
                $variation->unite = $request->input('unite')[$index] ?? null;
                $variation->parent_id = 0;
                $variation->attribut_variatif = false; 
                // Save the variation to the database
                $variation->save();
                
                // Increment the variation counter
                $variationCounter++;
            }
        }


        // Retrieve the value of the selected options count input
        $selectedOptionsCount = $request->input('selectedoptionscount');
        
        // Counter variable to keep track of loop iterations
        $loopCount = 0;

        // dd($request->input('valeurvar'));
        // dd($request->input('attributvar'));
        // dd($request->input('avs'));
        // Retrieve the arrays of selected options and values from the request
        $selectedAvs = $request->input('avs');
        $values = $request->input('valeurvar');
        $units = $request->input('unitevar');
        
        // Determine the number of variations to insert based on the length of the values array
        $numberOfVariations = count($values ?? []);

        // If $numberOfVariations is greater than 0, proceed with the loop
        if ($numberOfVariations > 0) {
            // Initialize a variable to track the number of cycles
            $cycles = 0;

            // Iterate over the indices of the values array
            for ($i = 0; $i < $numberOfVariations; $i++) {
                // Calculate the index for the selected option using modulo operator
                $selectedOptionIndex = $i % count($selectedAvs);

                // Retrieve the selected option for the current index
                $selectedOption = $selectedAvs[$selectedOptionIndex];

                // Create a new variation instance
                $variation = new Variation();

                // Assign the request data to the variation attributes
                $variation->produit_id = $produit_id + $variationCounter; // Increment produit_id by variation counter
                $variation->attribut_id = $selectedOption;
                $variation->valeur = $values[$i];
                $variation->unite = $units[$i] ?? null;
                $variation->parent_id = $produit_id;
                $variation->attribut_variatif = true; 

                $variation->save();

                // Increment the variation counter
                $variationCounter++;
            }
        }
        
        // Redirect or respond with a success message
        return redirect('/home')->with('success', 'Produit est créé !');
    }



    public function show($id_produit)
    {
        // Retrieve the product and its variations
        $produit = Produit::with('attributVariations')->where('id_produit', $id_produit)->first();

        // Check if the product exists
        if (!$produit) {
            // Handle the case where the product is not found, for example, by redirecting or showing an error page
            abort(404, 'Product not found');
        }

        // Retrieve the variations separately
        $variations = $produit->attributVariations;

        // Extract the IDs of the 'produits variatifs'
        $produitIds = $variations->pluck('produit_id');

        // Retrieve the rows from 'produits' table that match the extracted IDs
        $produitsVariatifs = Produit::whereIn('id_produit', $produitIds)->get();

        // Pass the product and its variatifs to the view
        return view("produits.show", compact('produit', 'produitsVariatifs'));
    }


    public function edit($id_produit)
    {
        $produit = Produit::where('id_produit', $id_produit)->first();
        $categories = Categorie::all();
        return view("produits.edit", compact('categories'), ['produit' => $produit] );
    }

    public function update(Request $request, $id_produit)
    {
        $produit = Produit::where('id_produit', $id_produit)->first();

        $produit->nom_produit = $request->input('nom');
        $produit->description_produit = $request->input('description');
        $produit->qt_stock = $request->input('quantite');
        $produit->stock_avertissement = $request->input('stock_avertissement');
        $produit->payement_en_livrison = $request->input('paiement_en_livraison');
        $produit->marque = $request->input('marque');
        $produit->prix = $request->input('prix');
        $produit->update();

        return redirect('/home')->with('success', 'Produit modifié !');
    }

    
    public function destroy($id_produit)
    {
        // Find all product IDs that have $id_produit as their parent ID in the variations table
        $related_product_ids = Variation::where('parent_id', $id_produit)->pluck('produit_id')->toArray();
        
        // Include the original product ID in the list
        $related_product_ids[] = $id_produit;

        // Delete all products in the related_product_ids list
        Produit::whereIn('id_produit', $related_product_ids)->delete();

        // Redirect with a success message
        return redirect('/home')->with('success', 'Produit supprimé !');
    }



}
