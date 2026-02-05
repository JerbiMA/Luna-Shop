<?php

namespace App\Http\Controllers;

use App\Models\Commande;

use App\Models\Details_commandes;
use App\Models\Produit;
use Illuminate\Http\Request;
use Auth;
use Cart;


class CommandeController extends Controller
{

    function __construct()
    {
         $this->middleware('permission:commande-list|commande-confirmerCommande|commande-delete', ['only' => ['index','show']]);
         
         $this->middleware('permission:commande-confirmerCommande', ['only' => ['confirmerCommande']]);
         $this->middleware('permission:commande-delete', ['only' => ['destroy']]);
    }
    public function index(){

        $commandes = Commande::all();
        return view('commandes.index', compact('commandes'));
    }

    public function store(Request $request)
    {
        $commande = new Commande();

        $commande->user_id = Auth::id();
        $commande->nom = $request->input('nom');
        $commande->prenom = $request->input('prenom');
        $commande->ville = $request->input('ville');
        $commande->adresse = $request->input('adresse');
        $commande->email = $request->input('email');
        $commande->telephone = $request->input('telephone');
        $commande->notes = $request->input('notes');

        // Définir la méthode de livraison de manière statique
        $commande->methode_de_livraison = 'Paiement en livraison';

        // Obtenir le montant total du panier
        $totalPanier = Cart::instance('cart')->subtotal();

        // Nettoyer la valeur pour supprimer les caractères non numériques
        $totalPanier = str_replace(['$', ','], '', $totalPanier);

        // Convertir en nombre flottant
        $commande->total = floatval($totalPanier);

        // Statut par défaut à 0 (non confirmé)
        $commande->status = 0;

        // Enregistrer la commande dans la base de données
        $commande->save();

        $cartItems = Cart::instance('cart')->content();

        foreach($cartItems as $item){
            
            $detailsCommande = new Details_commandes();

            $detailsCommande->commande_id = $commande->id;

            $detailsCommande->produit_id = $item->model->id_produit;

            $detailsCommande->quantite = $item->qty;

            $detailsCommande->save();

        }

        return redirect()->route('orderComplete.index', ['commandeId' => $commande->id]);
    }

    public function confirmerCommande($id){
        // Retrieve the command by its ID
        $commande = Commande::where('id', $id)->first();
    
        // Check if the command exists
        if ($commande) {
            // Update the status of the command
            $commande->status = 1;
            $commande->save();
    
            // Retrieve the details of the command
            $details = Details_commandes::where('commande_id', $id)->get();
    
            // Array to store products that reached stock_avertissement level
            $alertProducts = [];
    
            // Loop through each detail to update the product quantity
            foreach ($details as $detail) {
                // Retrieve the product by its ID
                $produit = Produit::where('id_produit', $detail->produit_id)->first();
                
                // Check if the product exists
                if ($produit) {
                    // Decrease the product quantity by the ordered amount
                    $produit->qt_stock -= $detail->quantite;
    
                    // Check if the quantity has reached or gone below the stock_avertissement level
                    if ($produit->qt_stock <= $produit->stock_avertissement) {
                        // Add product information to the alert array
                        $alertProducts[] = "Produit: {$produit->nom_produit} (ID: {$produit->id_produit})";
                    }
    
                    // Save the updated product information
                    $produit->save();
                }
            }
    
            // Create the success message
            $successMessage = 'Commande confirmée !';
    
            // Add alert message if any products reached stock_avertissement level
            if (!empty($alertProducts)) {
                $alertMessage = '<span style="color: red;">Alerte! Les produits suivants ont atteint ou dépassé la quantité d\'avertissement:<br>' . implode('<br>', $alertProducts) . '</span>';
                $successMessage .= '<br>' . $alertMessage;
            }
    
            // Redirect to home with success message
            return redirect('/home')->with('success', $successMessage);
        } else {
            // Redirect to home with error message if command not found
            return redirect('/home')->with('error', 'Commande non trouvée!');
        }
    }
    
    
    
    

    public function show($id){
        
        $commande = Commande::where('id', $id)->first();
        $detailsCommande = Details_commandes::where('commande_id', $id)->get();

        return view('commandes.show', compact('commande', 'detailsCommande'));
    }

    public function destroy($id){

        $commande = Commande::where('id', $id)->first();
        $commande->delete();
        
        return redirect('/home')->with('success', 'Commande supprimé !');

    }
    
}
