@extends('layouts.test')
@section('title') {{ $categorie->name }} @endsection


@section('content')
<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Details du produit</h3>
                </div>
                <div class="card-body">
                    <div class="row clearfix">
                        <div class="col-md-5">
                            <p class="lead"><b>ID de Category:</b> {{ $categorie->categorie_id }}</p>
                            <p class="lead"><b>Creation Date:</b> {{ $categorie->created_at }}</p>
                            <p class="lead"><b>Last Modification Date:</b> {{ $categorie->updated_at }}</p>
                            <p class="lead"><b>Name:</b> {{ $categorie->name }}</p>
                            <p class="lead"><b>Description:</b> {{ $categorie->description }}</p>
                            <p class="lead"><b>Parent Category:</b> {{ $categorie->parent_id ? $categorie->parent->name : 'N/A' }}</p>
                            <p class="lead"><b>Level:</b> {{ $categorie->level }}</p>
                        </div>
                        <div class="col-md-7">
                        @if($categorie->uploads && $categorie->uploads->isNotEmpty())
                            <div class="product-images">
                                <h2>Banner:</h2>
                                @foreach($categorie->uploads as $upload)
                                    <img src="{{ asset('storage/' . $upload->path) }}" alt="Banner image" class="img-thumbnail">
                                @endforeach
                            </div>
                        @endif
                        </div>
                    </div>
                    <a href="/categories/index" class="btn btn-primary mt-3">Back to All Categories</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection