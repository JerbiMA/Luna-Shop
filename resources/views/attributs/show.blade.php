@extends('layouts.test')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Details de l'attribut</div>
                <div class="card-body">
                    <h1>Nom de l'attribut : {{ $attribut->nom }}</h1>
                    <p class="lead"><b>Id de l'attribut :</b> {{ $attribut->attribut_id }}</p>
                    <p class="lead"><b>Date de creation de l'attribut :</b> {{ $attribut->created_at }}</p>
                    <p class="lead"><b>Derniere modification de l'attribut :</b> {{ $attribut->updated_at }}</p>
                    <p class="lead"><b>Type de l'attribut :</b> {{ $attribut->type }}</p>
                    <p class="lead"><b>Description de l'attribut :</b> {{ $attribut->description }}</p>
                    <p class="lead"><b>Valeurs de l'attribut :</b>
                        @foreach ($attribut->valeur_attributs as $valeur_attribut)
                            {{ $valeur_attribut->valeur }},
                        @endforeach
                    </p>
                    <p class="lead"><b>Unité de l'attribut :</b> 
                        @if($attribut->unite)
                            {{ $attribut->unite['nom'] ?? '--' }}
                        @else
                            --
                        @endif
                    </p>

                    <a href="/attributs/index" class="btn btn-primary">Retour au page d'attributs</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
