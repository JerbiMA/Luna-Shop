<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\Categories_attributs;
use App\Models\Upload;

class CategorieController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:categorie-list|categorie-create|categorie-edit|categorie-delete', ['only' => ['index','show']]);
         $this->middleware('permission:categorie-create', ['only' => ['create','store']]);
         $this->middleware('permission:categorie-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:categorie-delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        // Retrieve all categories
        $categories = Categorie::all();

        // Organize categories into a hierarchical structure
        $hierarchicalCategories = $this->organizeCategories($categories);

        return view('categories.index', compact('hierarchicalCategories'), ['categories' => $categories]);
    }

    private function organizeCategories($categories, $parentId = null)
    {
        $result = [];

        foreach ($categories as $category) {
            if ($category->parent_id === $parentId) {
                $children = $this->organizeCategories($categories, $category->categorie_id);
                $category->children = $children;
                $result[] = $category;
            }
        }

        return $result;
    }




    // public function create()
    // {
    //     return view( 'categories.create');

    // }
    public function hasChildren($categorie_Id)
    {
        // Use your Laravel model or database query to check if the category has children
        // For example, if you have a Category model and a 'children' relationship:
        $category = Categorie::find($categorie_Id);

        // Check if the category exists
        if ($category) {
            $childrenCount = $category->children()->count();

            // If the count of children is greater than zero, return true
            // Otherwise, return false
            return $childrenCount > 0;
        }

        // If the category doesn't exist, return false or handle it as appropriate for your application
        return false;
    }
    public function create()
    {
        // Retrieve all categories
        $categories = Categorie::all();

        // Fetch categories with no parent (level 0)
        $allCategories = Categorie::whereNull('parent_id')->get();
        $categorieschild = Categorie::with('children')->whereNull('parent_id')->get();


        // Determine if each category has children
        $categoriesWithChildren = [];
        foreach ($categories as $category) {
            $hasChildren = $this->hasChildren($category->categorie_id);
            $categoriesWithChildren[$category->categorie_id] = $hasChildren;
        }




        return view('categories.create1', [
            'allCategories' => $allCategories,
            'Categories' => $categories,
            'categorieschild' => $categorieschild,
            'categoriesWithChildren' => $categoriesWithChildren
        ]);
    }
    // public function create() {
    //     $categories = Categorie::all();
    //     $hierarchicalCategories = $this->organizeCategories($categories);

    //     return view('categories.create', [
    //         'hierarchicalCategories' => $hierarchicalCategories,
    //     ]);
    // }

    // public function  store()
    // {
    //     $categories= new Categorie();
    //     $categories->nom=request("nom");
    //     $categories->description=request("description");
    //     $categories->save();

    //     return redirect('/home')->with('msg', 'categorie est cree!');

    // }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $category = new Categorie();
        $category->name = $request->input('name');
        $category->description = $request->input('description');

        // Check if a child category is selected, otherwise use the parent category
        $category->parent_id = $request->input('last_selected_child_id') ? $request->input('last_selected_child_id') : $request->input('last_selected_child_id');

        if ($category->parent_id) {
            $parent = Categorie::find($category->parent_id);
            $category->level = $parent->level + 1;
        } else {
            $category->level = 0;
        }
        

        $category->save();
        // Get the selected categories from the form
        $attributNames = $request->input('attribut');
        if($attributNames){
        foreach ($attributNames as $attributNames) {
            // Find the category by name
            $attribut = \App\Models\Attribut::where('nom', $attributNames)->first();

            // Create a new Categories_attributs instance
            $categoriesAttributs = new Categories_attributs();
            // Assign the category_id and attribute_id
            $categoriesAttributs->categorie_id = $category->categorie_id;
            $categoriesAttributs->attribut_id = $attribut->attribut_id;
            $categoriesAttributs->save();
        }
    }


    $path = $request->file('image')->store('uploads', 'public');

    // Create a new Upload record
    $upload = new Upload();
    $upload->path = $path;
    $upload->type = 'image';
    $upload->produit_id = null;
    
    // Assuming $category is defined somewhere in your code
    $upload->categorie_id = $category->categorie_id;
    $upload->marque = false;
    
    // Save the Upload record
    $upload->save();

        return redirect('/home')->with('msg', 'categorie est cree!');
    }








    public function show($categorie_id)
    {
        $categorie = Categorie::where('categorie_id', $categorie_id)->first();
        return view("categories.show", ['categorie' => $categorie]);
    }



    public function edit($categorie_id)
    {
        $categories1 = Categorie::all();
        $categorie = Categorie::where('categorie_id', $categorie_id)->first();
        $selectedAttribut = $categorie->attributs()->pluck('nom')->toArray();

        return view("categories.edit", [
            'categorie' => $categorie,
            'categories1' => $categories1,
            'selectedAttribut' =>  $selectedAttribut

        ]);
    }

    public function update(Request $request, $categorie_id)
    {
        $categorie = Categorie::where('categorie_id', $categorie_id)->first();

        $categorie->name = $request->input('name');
        $categorie->parent_id = $request->input('parent_id');
        $categorie->description = $request->input('description');
        if ($categorie->parent_id) {
            // Retrieve the parent category
            $parent = Categorie::find($categorie->parent_id);
            // Update the level based on the parent's level
            $categorie->level = $parent->level + 1;
        } else {
            // If no parent category is selected, set the level to 0
            $categorie->level = 0;
        }

        $categorie->save();
        $attributesNames = $request->input('attribut');
        $categorie->attributs()->detach(); // Remove existing categories
        
        foreach ($attributesNames as $attributesName) {
            $attribut = \App\Models\Attribut::where('nom', $attributesName)->first();

            // $attribut->categories()->attach($categorie->categorie_id);
            $categorie->attributs()->attach($attribut->attribut_id);
        }
    

        return redirect('/home')->with('success', 'categorie updated successfully !');
    }
    // to use the cate_attribute 
    //     $categorie = Categorie::find($categorieId);
    // $attribut = Attribut::find($attributId);

    // $categorie->attributs()->attach($attribut->id);
    // $attributs = $categorie->attributs;
    // $categories = $attribut->categories;

    public function destroy($categorie_id)
    {
        // Find the product by ID
        $categorie = Categorie::findOrFail($categorie_id);

        // Delete the product
        $categorie->delete();

        // Redirect with a success message
        return redirect('/home')->with('success', 'Categorie supprimé avec succès!');
    }
}