@extends('layouts.test')
@section('title') Modification d'une categorie @endsection

@section('content')

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier une categorie</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', ['categorie_id' => $categorie->categorie_id]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row clearfix">
                            <div class="col-7">
                                <div class="form-group">
                                    <label for="name" class="form-label">Nom de la categorie :</label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ $categorie->name }}" required>
                                </div>
                            </div>

                            <div class="col-3 mx-3">
                                <label for="multiselect4-filter" class="form-label">Attributs :</label>
                                <div class="form-group multiselect_div">
                                    <select id="multiselect4-filter" name="attribut[]" class="multiselect multiselect-custom" multiple="multiple" required>
                                        @foreach(\App\Models\Attribut::all() as $attribut)
                                        @php $isSelected = in_array($attribut->nom, $selectedAttribut ?? []) ; @endphp
                                        <option value="{{ $attribut->nom }}" {{ $isSelected ? 'selected' : '' }}>{{ $attribut->nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            
                            <label for="parent_id" class="form-label">Categorie parent :</label>

                            <select name="parent_id" id="parent_id" class="form-control xxxx">
                                <option value="">No Parent</option>
                                @foreach ($categories1 as $cat)
                                @if ($cat->level == 0 || $cat->level < $categorie->level)
                                <option value="{{ $cat->categorie_id }}" {{ ($categorie->parent && $cat->categorie_id == $categorie->parent->categorie_id) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endif
                                
                                    @endforeach
                            </select>


                        </div>
                        <div class="form-group">
                            <label class="form-label">Description :</label>
                            <textarea class="form-control" name="description" rows="5" cols="30" placeholder="Taper la description de l'attribut.." required>{{ $categorie->description }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Valider</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#multiselect4-filter').multiselect({});
    });
</script>
@endsection