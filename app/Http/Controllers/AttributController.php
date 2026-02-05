<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attribut;
use App\Models\Valeur_attributs;
use App\Models\Categories_attributs;

class AttributController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:attribut-list|attribut-create|attribut-edit|attribut-delete', ['only' => ['index','show']]);
         $this->middleware('permission:attribut-create', ['only' => ['create','store']]);
         $this->middleware('permission:attribut-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:attribut-delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $attributs = Attribut::with('valeur_attributs')->get();
        return view('attributs.index',['attributs'=>$attributs]);
    }

    public function create()
    {
        return view( 'attributs.create');

    }


    public function store(Request $request)
    {
        // Create the attribute
        $attribut = new Attribut();
        $attribut->nom = $request->input('nom');
        $attribut->type = $request->input('type');
        $attribut->description = $request->input('description');
        $attribut->unite = $request->input('unite');
        $attribut->save();
    
        // Save the attribute values
        $values = $request->input('valeur');
        foreach ($values as $value) {
            // Create a new value_attribut instance for each value
            $valeurAttribut = new Valeur_attributs();
            // Assign the attribut_id from the newly created $attribut instance
            $valeurAttribut->attribut_id = $attribut->attribut_id;
            $valeurAttribut->valeur = $value;
            $valeurAttribut->save();
        }
    
    
        return redirect('/home')->with('success', 'Attribut est créé !');
    }
    


    public function show($attribut_id)
    {
        $attribut = Attribut::where('attribut_id', $attribut_id)->first();
        return view( "attributs.show", ['attribut'=>$attribut]); 
    }

    public function edit($attribut_id)
    {
        $attribut = Attribut::where('attribut_id', $attribut_id)->first();
        
        return view("attributs.edit", ['attribut' => $attribut]);
    }


    

    public function update(Request $request, $attribut_id)
{
    $attribut = Attribut::findOrFail($attribut_id);

    // Update the attribute's properties
    $attribut->nom = $request->input('nom');
    $attribut->type = $request->input('type');
    $attribut->description = $request->input('description');
    $attribut->unite = $request->input('unite');
    $attribut->save(); // Save the changes to the attribute

    // Update the attribute's values
    $newValues = $request->input('valeur');
    $attribut->valeur_attributs()->delete(); // Delete existing values

    // Save new values
    foreach ($newValues as $value) {
        // Create a new valeur_attributs instance for each value
        $valeurAttribut = new Valeur_attributs();
        $valeurAttribut->valeur = $value;
        $attribut->valeur_attributs()->save($valeurAttribut);
    }

    return redirect('/home')->with('success', 'Attribut est modifié !');
}




    public function destroy($attribut_id)
    {
        // Find the product by ID
        $attribut = Attribut::findOrFail($attribut_id);

        // Delete the product
        $attribut->delete();

        // Redirect with a success message
        return redirect('/home')->with('success', 'Attribut supprimé avec succès!');
    }



    //
}
