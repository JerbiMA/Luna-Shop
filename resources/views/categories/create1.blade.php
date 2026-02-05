@extends('layouts.test')
@section('title') Ajout d'une categorie @endsection

@section('content')

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ajouter une categorie</h3>
                </div>
                    <div class="card-body">
                        <form method="POST" action="/categories/index" id="categoryForm" enctype="multipart/form-data">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-7">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Nom du categorie :</label>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Ordinateurs">
                                    </div>
                                </div>
                                <div class="col-4 mx-3">
                                    <label for="multiselect4-filter" class="form-label">Attributs :</label>
                                    <div class="form-group multiselect_div">
                                        <select id="multiselect2" name="attribut[]" class="multiselect multiselect-custom" multiple="multiple">
                                            @foreach(\App\Models\Attribut::all() as $attribut)
                                            <option value="{{ $attribut->nom }}">{{ $attribut->nom }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-group">
                            <label for="name">Category Name:</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Category Name">
                        </div> -->
                            <div class="form-group">
                                <label for="parent_id" class="form-label">Categorie parent:</label>
                                <select name="parent_id" id="parent_id" class="form-control xxxx">
                                    <option value="">Selectionnez une categorie</option>
                                    @foreach ($Categories as $category)
                                    @if ($category->level == 0)
                                    <option value="{{ $category->categorie_id }}">{{ $category->name }}</option>
                                    @endif

                                    @endforeach
                                </select>

                                <input type="hidden" name="last_selected_parent_id" id="last_selected_parent_id" value="">
                                <input type="hidden" name="last_selected_child_id" id="last_selected_child_id" value="">

                            </div>
                            <div id="container"></div>

                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Banniére :<small>Banniére du categorie </small></h3>
                                </div>
                                <div class="card-body bg-light p-3">
                                    <input name="image" type="file" class="dropify" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Description :</label>
                                <textarea class="form-control" name="description" rows="5" cols="30" placeholder="taper la description de la categorie" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Valider</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@php
$allCategories = $Categories->keyBy('categorie_id')->toArray();
@endphp

<script>
    var lastSelectedParentId = null;
    var lastSelectedChildId = null;

    function handleParentSelection(parentId) {

        lastSelectedParentId = parentId;
        document.getElementById('last_selected_parent_id').value = lastSelectedParentId;
        console.log('Last selected parent category ID:', lastSelectedParentId);
        lastSelectedChildId = null;
    }

    function handleChildSelection(childId) {
        lastSelectedChildId = childId;
        document.getElementById('last_selected_child_id').value = lastSelectedChildId;

        console.log('Last selected parent category ID:', lastSelectedChildId);
    }

    function attachEventListeners() {
        var elements = document.getElementsByClassName('xxxx');
        for (var i = 0; i < elements.length; i++) {
            (function(element) {
                element.addEventListener('change', function() {
                    // if (CheckIfChildren(element.value)) {
                    //     handleChildSelection(element.value);
                    // }

                    clearElementsAfterFirst(element);

                    if (CheckIfChildren(element.value)) {
                        createChildCategorySelect(element.value);
                        handleChildSelection(element.value);
                    } else {
                        handleChildSelection(element.value);
                    }


                });
            })(elements[i]);
        }
    }

    attachEventListeners();

    function createChildCategorySelect(selectedParentId) {
        if (CheckIfChildren(selectedParentId)) {
            var divFormGroup = document.createElement('div');
            divFormGroup.className = 'form-group';

            var label = document.createElement('label');
            label.setAttribute('for', 'child_categories');
            label.textContent = 'Child Category:';

            var select = document.createElement('select');
            select.name = 'child_categories';
            select.id = 'child_categories' + selectedParentId + 1;
            select.className = 'form-control xxxx';

            select.addEventListener('change', function() {
                clearElementsAfter(select);
                if (select.value != selectedParentId) {
                    if (CheckIfChildren(this.value)) {
                        createChildCategorySelect(this.value);
                    }
                }
                handleChildSelection(this.value);

            });

            var option = document.createElement('option');
            option.value = selectedParentId;
            // option.textContent = 'Select Parent Category';

            select.appendChild(option);
            divFormGroup.appendChild(label);
            divFormGroup.appendChild(select);

            var allCategories = @json($allCategories);

            Object.values(allCategories).forEach(function(category) {
                if (category.parent_id == selectedParentId) {
                    var option = document.createElement('option');
                    option.value = category.categorie_id;
                    option.text = category.name;
                    option.name = "";
                    select.appendChild(option);
                }
            });

            var container = document.getElementById('container');
            container.appendChild(divFormGroup);

        }
    }

    function CheckIfChildren(parentId) {
        var allCategories = @json($allCategories);
        var hasChildren = Object.values(allCategories).some(function(category) {
            return category.parent_id == parentId;
        });
        return hasChildren;
    }

    function clearElementsAfterFirst(element) {
        var selects = document.getElementById('container').getElementsByTagName('select');
        var found = false;

        for (var i = 0; i < selects.length; i++) {
            var currentElement = selects[0];
            container.removeChild(container.childNodes[i]);
            i--;
        }
    }


    // function clearElementsAfter(element) {
    //     var container = document.getElementById('container');
    //     var selects = container.getElementsByTagName('select');

    //     var found = false;
    //     var foundElementIndex = -1;

    //     for (var i = 0; i < selects.length; i++) {
    //         if (selects[i] === element ) {
    //             found = true;
    //             foundElementIndex = i;
    //             break;
    //         }
    //     }

    //     if (found) {
    //         for (var j = foundElementIndex +1 ; j < selects.length ; j++) {
    //             container.removeChild(selects[j].parentNode);
    //         }
    //     }
    // }
    function clearElementsAfter(element) {
        var container = document.getElementById('container');
        var selects = container.getElementsByTagName('select');

        var found = false;
        var foundElementIndex = -1;

        // Find the index of the current element
        for (var i = 0; i < selects.length; i++) {
            if (selects[i] === element) {
                found = true;
                foundElementIndex = i;
                break;
            }
        }

        // Remove elements after the found element
        if (found) {
            for (var j = selects.length - 1; j > foundElementIndex; j--) {
                container.removeChild(selects[j].parentNode);
            }
        }
    }
</script>
@endsection