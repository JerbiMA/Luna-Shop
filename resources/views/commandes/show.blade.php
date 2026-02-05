@extends('layouts.test')
@section('title') Details commande {{ $commande->id }} @endsection

@section('content')

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails de la commande</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Id de la commande :</b> {{ $commande->id }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Id de l'utilisateur :</b> {{ $commande->user_id }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Nom :</b> {{ $commande->nom }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Prénom :</b> {{ $commande->prenom }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Ville :</b> {{ $commande->ville }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Adresse :</b> {{ $commande->adresse }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Email :</b> {{ $commande->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Téléphone :</b> {{ $commande->telephone }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Notes :</b> {{ $commande->notes }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Méthode de livraison :</b> {{ $commande->methode_de_livraison }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Total :</b> ${{ number_format($commande->total, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Statut :</b> {{ $commande->status ? 'Confirmé' : 'Non confirmé' }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="lead"><b>Date de création :</b> {{ $commande->created_at }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="lead"><b>Dernière modification :</b> {{ $commande->updated_at }}</p>
                        </div>
                    </div>
                        
                    <table class="table table-bordered">
                        <p class="lead"><b>Produits du commande :</b></p>
                        <thead>
                            <tr>
                                <th>Produit ID</th>
                                <th>Nom du produit</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detailsCommande as $detail)
                                <tr>
                                    <td>{{ $detail->produit_id }}</td>
                                    <td>{{ $detail->produit->nom_produit ?? 'Produit non trouvé' }}</td>
                                    <td>{{ $detail->quantite }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <a href="{{ route('commandes.index') }}" class="btn btn-primary">Retour</a>
                </div>               
            </div>
        </div>
    </div>
</div>

@endsection
