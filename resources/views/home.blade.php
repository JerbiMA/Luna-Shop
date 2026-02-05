@extends('layouts.test')

@section('title') Accueil d'administration @endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white">
                    <h3 class="card-title">Bienvenue !</h3>
                </div>
                <div class="card-body">
                    <p class="lead">Vous êtes connecté en tant que : <strong>{{ Auth::user()->name }}</strong> !</p>
                    <p class="lead">Vous avez l'accès à :</p>
                    <div class="d-grid gap-2 d-md-block">
                        @can('user-list')
                        <a href="/users" class="btn btn-secondary my-2"><i class="fa fa-users"></i> Gestion des utilisateurs</a>
                        @endcan
                        @can('role-list')
                        <a href="/roles" class="btn btn-secondary my-2"><i class="fa fa-user-o"></i> Gestion des roles</a>
                        @endcan
                        @can('categorie-list')
                        <a href="/categories/index" class="btn btn-secondary my-2"><i class="fa fa-tags"></i> Gestion des catégories</a>
                        @endcan
                        @can('produit-list')
                        <a href="/produits/index" class="btn btn-secondary my-2"><i class="fa fa-product-hunt"></i> Gestion des produits</a>
                        @endcan
                        @can('attribut-list')
                        <a href="/attributs/index" class="btn btn-secondary my-2"><i class="fa fa-th-list"></i> Gestion des attributs</a>
                        @endcan
                        @can('commande-list')
                        <a href="{{route('commandes.index')}}" class="btn btn-secondary my-2"><i class="fa fa-shopping-cart"></i> Gestion des commandes</a>
                        @endcan
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {!! session('success') !!}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection