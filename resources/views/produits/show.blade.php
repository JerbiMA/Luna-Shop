@extends('layouts.test')
@section('title') {{ $produit->nom_produit }} @endsection

@section('content')

<style>
    .fixed-size-img {
        width: 350px;
        height: 350px;
        object-fit: cover;
    }
    .attribut-name {
        font-weight: bold;
    }
</style>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Détails du produit</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Nom du produit :</b></p>
                                <p>{{ $produit->nom_produit }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Id du produit :</b></p>
                                <p>{{ $produit->id_produit }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Date de création du produit :</b></p>
                                <p>{{ $produit->created_at }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Dernière modification du produit :</b></p>
                                <p>{{ $produit->updated_at }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Description du produit :</b></p>
                                <p>{{ $produit->description_produit }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Prix du produit :</b></p>
                                <p>{{ $produit->prix }} $</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Quantité en stock :</b></p>
                                <p>{{ $produit->qt_stock }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Stock d'avertissement :</b></p>
                                <p>{{ $produit->stock_avertissement }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Marque :</b></p>
                                <p>{{ $produit->marque }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Paiement en livraison :</b></p>
                                <p>{{ $produit->payement_en_livrison ? 'Oui' : 'Non' }}</p>
                            </div>
                            <div class="mb-3">
                                <p class="lead mb-1"><b>Catégorie du produit :</b></p>
                                <p>{{ $produit->categorie->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-5">
                            @if($produit->uploads && $produit->uploads->isNotEmpty())
                                <div class="product-images mb-3">
                                    <h4>Images :</h4>
                                    @foreach($produit->uploads as $upload)
                                        <img src="{{ asset('storage/' . $upload->path) }}" alt="Product Image" class="img-thumbnail fixed-size-img mb-2">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    @if($produitsVariatifs && $produitsVariatifs->isNotEmpty())
                        <hr>
                        <h4>Produits Variatifs :</h4>
                        <div class="row">
                            @foreach($produitsVariatifs as $variatif)
                                @php
                                    $attributVariations = $produit->attributVariations()->get()->groupBy('attribut_id');
                                @endphp
                                <div class="col-md-4 mb-4">
                                    <div class="card shadow-sm">
                                        <div class="card-body">
                                            <p class="lead mb-1"><b>Id du produit variatif :</b> {{ $variatif->id_produit }}</p>
                                            <p class="lead mb-1"><b>Prix :</b> {{ $variatif->prix }} $</p>
                                            @if($variatif->uploads && $variatif->uploads->isNotEmpty())
                                                <div class="product-images mb-3">
                                                    @foreach($variatif->uploads as $upload)
                                                        <img src="{{ asset('storage/' . $upload->path) }}" alt="Product Image" class="img-thumbnail fixed-size-img mb-2">
                                                    @endforeach
                                                </div>
                                            @endif
                                            @foreach($attributVariations as $variationGroup)
                                                @php
                                                    $attributName = $variationGroup->first()->attribut->nom;
                                                    $value = $variationGroup->where('produit_id', $variatif->id_produit)->first()->valeur;
                                                @endphp
                                                <div class="mb-2">
                                                    <span class="attribut-name">{{ $attributName }}:</span>
                                                    <span>{{ $value }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <a href="/produits/index" class="btn btn-primary mt-3">Retour</a>
                </div>               
            </div>
        </div>
    </div>
</div>

@endsection
