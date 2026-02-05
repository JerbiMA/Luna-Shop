<?php

use App\Models\Acceuil;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\AttributController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CommandeController;
use Illuminate\Support\Facades\Route;
use App\Models\Categorie;
use App\Models\Valeur_attributs;
use App\Models\Attribut;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Models\Variation;
	

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Auth::routes();

Route::group(['middleware' => ['auth']], function() {
    
    Route::get('/', function () {
        return view('welcome');
    });
    
    Route::get('/test', function () {
        return view('maliketh');
    });
    
    
    
    Route::get('/get-attributes', function(Request $request) {
        $categorieId = $request->input('categorie');
        $attributs = Categorie::findOrFail($categorieId)->attributs()->get();
    
        return response()->json($attributs);
    });
    
    
    
    Route::get('/get-values', function(Request $request) {
        $attributId = $request->input('attribut_id');
        
        // Retrieve attribute values associated with the provided attribute ID
        $values = Valeur_attributs::where('attribut_id', $attributId)->get();
    
        return response()->json($values);
    });
    
    
    Route::get('/get-units', function (Request $request) {
        $attributId = $request->query('attribut_id');
    
        // Fetch the attribute with the provided ID
        $attribute = Attribut::find($attributId);
    
        // Check if attribute exists
        if (!$attribute) {
            return response()->json(['error' => 'Attribute not found'], 404);
        }
    
        // Return the units associated with the attribute
        return response()->json($attribute->unite);
    });
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::get('/roles/destroy/{id}', [RoleController::class,'destroy'])->name('roles.destroy');

    Route::get('/users/destroy/{id}', [UserController::class,'destroy'])->name('users.destroy');


    // Route::resource('products', ProductController::class);
    

Route::get('/categories/index' ,[CategorieController::class, 'index' ]);
Route::post('/categories/index' ,[CategorieController::class, 'store' ])->name('categories.store');
Route::get('/categories/create' ,[CategorieController::class, 'create' ])->name('categories.create');
Route::get('/categories/{categorie_id}',[CategorieController::class,'show'])->name('categories.show');
Route::get('/categories/edit/{categorie_id}',[CategorieController::class,'edit'])->name('categories.edit');
Route::put('/categories/edit/{categorie_id}',[CategorieController::class,'update'])->name('categories.update');
Route::get('/categories/delete/{categorie_id}',[CategorieController::class,'destroy'])->name('categories.delete');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/produits/index' ,[ProduitController::class, 'index' ])->name('produits.index');
Route::post('produits/index', [ProduitController::class, 'store' ])->name('produits.store');
Route::get('/produits/create',[ProduitController::class,'create'])->name('produits.create');
Route::get('/produits/{id_produit}',[ProduitController::class,'show'])->name('produits.show');
Route::get('/produits/edit/{id_produit}',[ProduitController::class,'edit'])->name('produits.edit');

Route::put('/produits/edit/{id_produit}',[ProduitController::class,'update'])->name('produits.update');
Route::get('/produits/delete/{id_produit}',[ProduitController::class,'destroy'])->name('produits.delete');



Route::get('/attributs/index' ,[AttributController::class, 'index' ])->name('attributs.index');
Route::post('attributs/index', [AttributController::class, 'store' ])->name('attributs.store');
Route::get('/attributs/create',[AttributController::class,'create'])->name('attributs.create');
Route::get('/attributs/edit/{attribut_id}',[AttributController::class,'edit'])->name('attributs.edit');
Route::get('/attributs/{attribut_id}',[AttributController::class,'show'])->name('attributs.show');
Route::put('/attributs/edit/{attribut_id}',[AttributController::class,'update'])->name('attributs.update');
Route::get('/attributs/delete/{attribut_id}',[AttributController::class,'destroy'])->name('attributs.delete');


Route::get('/commandes/index' ,[CommandeController::class, 'index' ])->name('commandes.index');
Route::post('/commandes/store', [CommandeController::class, 'store' ])->name('commandes.store');

Route::get('/commandes/confirmer/{id}', [CommandeController::class, 'confirmerCommande' ])->name('commandes.confirmer');
Route::get('/commandes/{id}', [CommandeController::class, 'show' ])->name('commandes.show');
Route::delete('/commandes/delete/{id}', [CommandeController::class, 'destroy' ])->name('commandes.destroy');



Route::get('/client/cart' ,[CartController::class, 'index' ])->name('cart.show');
Route::post('/cart/store', [CartController::class, 'addToCart'])->name('cart.store');
Route::put('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'removeCart'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');

Route::get('/client/checkout' ,[CheckoutController::class, 'index' ])->name('checkout.index');
Route::get('/client/checkout/complete/{commandeId}' ,[CheckoutController::class, 'showOrderComplete' ])->name('orderComplete.index');


});

Route::get('/accueil' ,[AccueilController::class, 'index' ])->name('accueil.index');
Route::get('/{slug}' ,[AccueilController::class, 'categorieShow' ])->name('categorie.show');
Route::get('/LunaShop/produits/{id_produit}' ,[AccueilController::class, 'produitShow' ])->name('produit.show');
