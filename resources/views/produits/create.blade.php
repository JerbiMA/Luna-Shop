<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
    <meta name="author" content="PuffinTheme the theme designer">

    <link rel="icon" href="favicon.ico" type="image/x-icon" />

    <title>:: Ajout d'un produit</title>

    <!-- Bootstrap Core and vandor -->
    <link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" />
    <link rel="stylesheet" href="../assets/plugins/bootstrap-multiselect/bootstrap-multiselect.css">
    <link rel="stylesheet" href="../assets/plugins/parsleyjs/css/parsley.css">
    <link rel="stylesheet" href="../assets/plugins/dropify/css/dropify.min.css">

    <!-- Core css -->
    <link rel="stylesheet" href="../assets/css/main.css" />
    <link rel="stylesheet" href="../assets/css/theme4.css" id="stylesheet" />


</head>

<body class="font-opensans">

    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
        </div>
    </div>

    <!-- Start main html -->
    <div id="main_content">

        <!-- Small icon top menu -->
        <div id="header_top" class="header_top">
            <div class="container">
                <div class="hleft">
                    <div class="dropdown">
                        <a href="javascript:void(0)" class="nav-link user_btn"><img class="avatar"
                                src="../assets/images/user.png" alt="" /></a>
                        <a href="page-search.html" class="nav-link icon"><i class="fa fa-search"></i></a>
                        <a href="index.html" class="nav-link icon"><i class="fa fa-home"></i></a>
                        <a href="app-email.html" class="nav-link icon app_inbox"><i class="fa fa-envelope"></i></a>
                        <a href="app-chat.html" class="nav-link icon xs-hide"><i class="fa fa-comments"></i></a>
                        <a href="app-filemanager.html" class="nav-link icon app_file xs-hide"><i
                                class="fa fa-folder"></i></a>
                    </div>
                </div>
                <div class="hright">
                    <div class="dropdown">
                        <a href="javascript:void(0)" class="nav-link icon settingbar"><i class="fa fa-bell"></i></a>
                        <a href="javascript:void(0)" class="nav-link icon menu_toggle"><i class="fa fa-navicon"></i></a>
                    </div>
                </div>
            </div>
        </div>



        <!-- start Main menu -->
        <div id="left-sidebar" class="sidebar">
            <div class="d-flex justify-content-between brand_name">
            <h5 class="brand-name">LunaShop</h5>
                <div class="theme_btn">
                    <a class="theme1" data-toggle="tooltip" title="Theme Radical" href="#"
                        onclick="setStyleSheet('../assets/css/theme1.css', 0);" selected></a>
                    <a class="theme2" data-toggle="tooltip" title="Theme Turmeric" href="#"
                        onclick="setStyleSheet('../assets/css/theme2.css', 0);"></a>
                    <a class="theme3" data-toggle="tooltip" title="Theme Caribbean" href="#"
                        onclick="setStyleSheet('../assets/css/theme3.css', 0);"></a>
                    <a class="theme4" data-toggle="tooltip" title="Theme Cascade" href="#"
                        onclick="setStyleSheet('../assets/css/theme4.css', 0);"></a>
                </div>
            </div>
            <div class="input-icon">
                <span class="input-icon-addon">
                    <i class="fe fe-search"></i>
                </span>
                <input type="text" class="form-control" placeholder="Search...">
            </div>
            <ul class="nav nav-tabs b-none">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#all-tab"><i
                            class="fa fa-list-ul"></i> Tous</a></li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade active show" id="all-tab">
                    <nav class="sidebar-nav">
                        <ul class="metismenu ci-effect-1">
                            <li class="g_heading">Gestions</li>
                            <li>
                                <a href="/home" class="has-arrow arrow-b"><i class="icon-home"></i><span data-hover="Dashboard">Dashboard</span></a>
                                @can('user-list')
                            <li><a href="{{ route('users.index') }}"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Utilisateurs">Gestion des utilisateurs</span></a></li>
                            @endcan
                            @can('role-list')
                            <li><a href="{{ route('roles.index') }}"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Roles">Gestion des roles</span></a></li>
                            @endcan
                            @can('categorie-list')
                            <li><a href="/categories/index"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Categories">Gestion des categories</span></a></li>
                            @endcan
                            @can('produit-list')
                            <li><a href="/produits/index"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Porduits">Gestion des produits</span></a></li>
                            @endcan
                            @can('attribut-list')

                            <li><a href="/attributs/index"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Attributs">Gestion des attributs</span></a></li>
                            @endcan

                            <li><a href="/commandes/index"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Commandes">Gestion des commandes</span></a></li>

                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- start main body part-->
        <div class="page">

            <!-- start body header -->
            <div id="page_top" class="section-body">
                <div class="container-fluid">
                    <div class="page-header">
                        <div class="left">
                            <h1 class="page-title">Ajout d'un produit</h1>
                        </div>
                        <div class="right">
                            <div class="notification d-flex">
                                <ul class="navbar-nav ms-auto">
                                    @guest
                                    @if (Route::has('login'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('login') }}"> {{ __('Login') }} </a>
                                    </li>
                                    @endif
                                    @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                    @endif
                                    @else
                                    <li class="nav-item dropdown">
                                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                            {{ Auth::user()->name }}
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                        document.getElementById('logout-form').submit();">
                                                {{ __('Logout') }}
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </div>
                                    </li>
                                    @endguest
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="section-body">
                <div class="container-fluid">
                    <div class="row clearfix">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Ajouter un produit</h3>
                                </div>
                                <div class="card-body">
                                    <form action="/produits/index" method="POST" id="attribut-form" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-md-8">
                                                <div class="row clearfix">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Nom :</label>
                                                            <input type="text" class="form-control" name="nom"
                                                                placeholder="Ex: Iphone 12" required>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            
                                                <div class="row clearfix">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Marque :</label>
                                                            <input type="text" class="form-control" name="marque"
                                                                placeholder="Ex: Apple" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Quantité :</label>
                                                            <input type="number" name="quantite" class="form-control" placeholder="Ex: 69" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="row clearfix">
                                                        <div class="col-md-6 prix">
                                                            <label class="form-label">Prix :</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i
                                                                            class="fa fa-dollar"></i></span>
                                                                </div>
                                                                <input type="text" class="form-control money-dollar"
                                                                    name="prix[]" placeholder="Ex: 99,99 $" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                        <label class="form-label">Quantité alert :</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i
                                                                            class="fa fa-exclamation"></i></span>
                                                                </div>
                                                                <input type="number" class="form-control money-dollar"
                                                                    name="stock_avertissement" placeholder="Ex: <69" required>
                                                            </div>                                                   
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="row clearfix">
                                                        <div class="col-md-12">
                                                            <label class="form-label">Remise : <input type="checkbox"
                                                                    id="dateSwitch" name="custom-switch-checkbox"
                                                                    class="custom-switch-input">
                                                                <span class="custom-switch-indicator"></span></label>
                                                            <div class="input-daterange input-group" data-provide="datepicker">
                                                                <span class="input-group-text"><i
                                                                        class="icon-calendar"></i></span>
                                                                <input type="text" class="input-sm form-control" name="startremise"
                                                                    placeholder="Ex: 30/07/2024" disabled>
                                                                <span class="input-group-addon range-to">to</span>
                                                                <input type="text" class="input-sm form-control" name="endremise"
                                                                    placeholder="Ex: 05/08/2024" disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h3 class="card-title">Image :<small>Image du produit</small></h3>
                                                    </div>
                                                    <div class="card-body bg-light p-3">
                                                        <input name="image[0]" type="file" class="dropify" required>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group">
                                            <div class="row clearfix">
                                                <div class="col-md-4">
                                                    <label class="form-label">Paiement en livraison :</label>
                                                    <div class="custom-controls-stacked">
                                                        <label class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" class="custom-control-input" name="paiement_en_livraison" value="1" checked>
                                                            <span class="custom-control-label">Oui</span>
                                                        </label>
                                                        <label class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" class="custom-control-input" name="paiement_en_livraison" value="0">
                                                            <span class="custom-control-label">Non</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Logo du marque :</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="logo" name="logo">
                                                        <label class="custom-file-label" for="logo">Choisir une image</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="row clearfix">
                                                <div class="col-md-8">                     
                                                    <label for="parent_id" class="form-label">Categorie :</label>
                                                    <select name="categorie" id="parent_id" class="form-control xxxx">
                                                        <option value="">Selectionner une categorie</option>
                                                        @foreach ($categories as $category)
                                                            @if ($category->level == 0)
                                                                <option value="{{ $category->categorie_id }}">{{ $category->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>

                                                    <input type="hidden" name="last_selected_parent_id" id="last_selected_parent_id" value="">
                                                    <input type="hidden" name="last_selected_child_id" id="last_selected_child_id" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row clearfix">
                                            <div class="col-md-8">
                                                <div id="container"></div>
                                            </div>
                                        </div>

                                        <!-- Move the loading animation outside the attributes section -->
                                        <div class="loading-animation" style="display: none;">
                                            <div class="spinner-border text-primary mb-3" role="status">
                                            </div>
                                        </div>

                                        <div class="form-group attributs-section">
                                            <div class="border rounded p-3 mb-2">                                               
                                                <label class="form-label my-3">Liste des attributs generales :</label>
                                                <div id="attributes-container">
                                                    <!-- Attributes will be dynamically appended here -->
                                                </div>
                                                <div>
                                                    <div class="form-group">
                                                        <label class="form-label mt-4">Liste des attributs variatifs :</label>
                                                        <select id="multiselectav" name="avs[]" class="multiselect multiselect-custom" multiple="multiple">
                                                        </select>
                                                    </div>
                                                </div>
                                                <label class="form-label custom-switch-label mt-4">
                                                    Variation :
                                                    <input type="checkbox" id="VariationSwitch" name="custom-switch-checkbox" class="custom-switch-input">
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                                <div id="alertMessage" style="color: red; font-size: 0.8em; display: none;">Sélectionner des attributs variatifs</div>
                                            </div>
                                        </div>


                                        <div class="form-group variations-section">
                                            <h4 class="text-primary">Liste des variations :</h4>
                                            <div class="border rounded p-3 mb-3">
                                                <h5 class="text-secondary mb-3 font-weight-bold">Variation :</h5>                                          
                                                <div id="displayContainer">
                                                    <!-- Variations will be dynamically appended here -->
                                                </div>
                                                <a href="#" class="btn btn-link float-right" hidden>+ une variation</a>
                                            </div>
                                        </div>



                                        <input type="hidden" id="priceInputCount" name="priceInputCount">
                                        <input type="hidden" id="selected-count" name="selected_count" value="0">
                                        
 
                                        <div class="form-group pb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="5" cols="30" placeholder="taper la description du produit .." required></textarea>
                                        </div>

                                        <br>

                                        <div class="clearfix">
                                            <button type="submit" class="btn btn-primary float-left">Valider</button>
                                            
                                        </div>

                                        <input type="hidden" id="priceInputCount" name="priceInputCount">

                                    </form>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
            
        </div>
    </div>

    @php
    $allCategories = $categories->keyBy('categorie_id')->toArray();
    @endphp

    <!-- jQuery and bootstrtap js -->
    <script src="../assets/bundles/lib.vendor.bundle.js"></script>

    <!-- start plugin js file  -->
    <script src="../assets/plugins/bootstrap-multiselect/bootstrap-multiselect.js"></script>
    <script src="../assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script src="../assets/plugins/parsleyjs/js/parsley.min.js"></script>
    <script src="../assets/plugins/dropify/js/dropify.min.js"></script>
    

    <!-- Start core js and page js -->
    <script src="../assets/js/core.js"></script>
    <script src="../assets/js/form/parsleyjs.js"></script>
    <script src="assets/js/form/form-advanced.js"></script>

<script>
    var lastSelectedParentId = null;
    var lastSelectedChildId = null;
    document.querySelector('.attributs-section').style.display = 'none';
    
    

    function handleParentSelection(parentId) {

        lastSelectedParentId = parentId;
        document.getElementById('last_selected_parent_id').value = lastSelectedParentId;
        console.log('Last selected parent category ID:', lastSelectedParentId);
        lastSelectedChildId = null;
    }

    function handleParentSelection(parentId) {
        lastSelectedParentId = parentId;
        document.getElementById('last_selected_parent_id').value = lastSelectedParentId;
        console.log('Last selected parent category ID:', lastSelectedParentId);
        lastSelectedChildId = null;

        // Hide the attributes section when selecting a new parent category
        if (parentId !== "") {
            document.querySelector('.attributs-section').style.display = 'none';
        }
    }

    function handleChildSelection(childId) {
        // Hide loading animation initially
        document.querySelector('.loading-animation').style.display = 'none';
        
        document.getElementById('attributes-container').innerHTML = '';
        if (childId !== "") {
            // Show loading animation while fetching attributes
            document.querySelector('.loading-animation').style.display = 'block';
            
            if (!CheckIfChildren(childId)) {
                fetchAttributes(childId);
                // Add a delay to display the attributes section
                setTimeout(() => {
                    document.querySelector('.attributs-section').style.display = 'block';
                    // Hide loading animation after attributes are fetched
                    document.querySelector('.loading-animation').style.display = 'none';
                }, 1669); // Delay the display by 2 seconds (adjust as needed)
            } else {
                // If the selected child category has children, hide the attributes section
                document.querySelector('.attributs-section').style.display = 'none';
                // Hide loading animation if no attributes to fetch
                document.querySelector('.loading-animation').style.display = 'none';
            }
        } else {
            // Hide the attributes section if the first static option "none selected" is chosen
            document.querySelector('.attributs-section').style.display = 'none';
            // Hide loading animation if no category selected
            document.querySelector('.loading-animation').style.display = 'none';
        }

        lastSelectedChildId = childId;
        document.getElementById('last_selected_child_id').value = lastSelectedChildId;

        console.log('Last selected parent category ID:', lastSelectedChildId);
    }


    function attachEventListeners() {
        var elements = document.getElementsByClassName('xxxx');
        for (var i = 0; i < elements.length; i++) {
            (function(element) {
                element.addEventListener('change', function() {
                    clearElementsAfterFirst(element);

                    if (CheckIfChildren(element.value)) {
                        createChildCategorySelect(element.value);
                        handleChildSelection(element.value);
                    } else {
                        fetchAttributes(element.value);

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
            label.textContent = 'Categorie fils:';
            label.className = 'form-label';

            var select = document.createElement('select');
            select.name = 'categorie';
            select.id = 'child_categories' + selectedParentId + 1;
            select.className = 'form-control xxxx';

            select.addEventListener('change', function() {
                clearElementsAfter(select);
                if (select.value != selectedParentId) {
                    if (CheckIfChildren(this.value)) {
                        createChildCategorySelect(this.value);
                    }else{
                    }
                }
                handleChildSelection(this.value);

            });

            var option = document.createElement('option');
            option.value = selectedParentId;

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

    function fetchAttributes(selectedCategory) {
    fetch('/get-attributes?categorie=' + selectedCategory)
        .then(response => response.json())
        .then(data => {
            console.log('Fetched Attributes:', data);

            // Clear existing content in the attributes container
            var attributesContainer = document.getElementById('attributes-container');
            attributesContainer.innerHTML = '';

            // Clear existing options in multiselect
            var multiselect = document.getElementById('multiselectav');
            multiselect.innerHTML = '';

            // Add fetched attributes, values, and units under the description field
            data.forEach((attribute, index) => {
                console.log('Attribute:', attribute); // Log the attribute object
                var attributeName = attribute.nom;
                var attributeId = attribute.attribut_id;
                console.log('Attribute ID:', attributeId); // Log the attribute ID

                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'attribut[' + index + ']');
                hiddenInput.setAttribute('value', attributeId);
                hiddenInput.setAttribute('id', 'hidden-input-' + attributeId); // Assign unique ID based on attribute ID
                hiddenInput.setAttribute('data-attribute-id', attributeId); // Add data attribute for attribute ID
                attributesContainer.appendChild(hiddenInput);

                console.log('Hidden Input - Name:', hiddenInput.name); // Log hidden input name
                console.log('Hidden Input - Value:', hiddenInput.value); // Log hidden input value

                // Create option for multiselect
                var option = new Option(attributeName, attributeId);
                option.setAttribute('data-index', index); // Add data attribute for index
                multiselect.appendChild(option);

                // Create div for the attribute row
                var attributeRow = document.createElement('div');
                attributeRow.classList.add('attribute-row', 'row', 'mb-3');
                // Set data-attribute-id attribute with the attribute ID
                attributeRow.setAttribute('data-attribute-id', attributeId);
                attributeRow.setAttribute('data-index', index); // Add data attribute for index

                // Create div for the attribute name
                var attributeNameDiv = document.createElement('div');
                attributeNameDiv.classList.add('col-md-2', 'pl-4');

                // Create label for the attribute name
                var attributeNameLabel = document.createElement('label');
                attributeNameLabel.classList.add('form-label', 'attribute-name');
                attributeNameLabel.textContent = attributeName;
                attributeNameDiv.appendChild(attributeNameLabel);

                // Append the attribute name div to the attribute row
                attributeRow.appendChild(attributeNameDiv);

                // Append attribute row to attributes container
                attributesContainer.appendChild(attributeRow);

                // Fetch values for the current attribute
                fetch('/get-values?attribut_id=' + attributeId)
                    .then(response => response.json())
                    .then(values => {
                        console.log('Fetched Values for Attribute', attributeName, ':', values);
                        // Create select element for values
                        var valueSelectDiv = document.createElement('div');
                        valueSelectDiv.classList.add('col-md-3', 'value-select');
                        var valueSelect = document.createElement('select');
                        valueSelect.classList.add('form-control', 'custom-select', 'valeur-select');
                        valueSelect.setAttribute('name', 'valeur[' + index + ']'); // Include index in the name
                        valueSelect.innerHTML = `<option value="">Select ${attributeName}</option>`;
                        valueSelectDiv.appendChild(valueSelect);
                        attributeRow.appendChild(valueSelectDiv);
                        // Populate select dropdown with values
                        values.forEach(value => {
                            var option = new Option(value.valeur, value.valeur);
                            valueSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching values:', error);
                    });

                // Fetch units for the current attribute
                if (attribute.unite !== null) {
                    fetch('/get-units?attribut_id=' + attributeId)
                        .then(response => response.json())
                        .then(units => {
                            console.log('Fetched Units for Attribute', attributeName, ':', units);
                            // Create select element for units
                            var unitSelectDiv = document.createElement('div');
                            unitSelectDiv.classList.add('col-md-2', 'unit-select');
                            var unitSelect = document.createElement('select');
                            unitSelect.classList.add('form-control', 'custom-select', 'unit-select');
                            unitSelect.setAttribute('name', 'unite[' + index + ']'); // Include index in the name
                            unitSelect.innerHTML = `<option value="">Select Unit</option>`;
                            unitSelectDiv.appendChild(unitSelect);
                            attributeRow.appendChild(unitSelectDiv);
                            // Populate select dropdown with units
                            units.forEach(unit => {
                                var option = new Option(unit, unit);
                                unitSelect.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching units:', error);
                        });
                } else {
                    // Create hidden select element for units if attribute.unite is null
                    var unitSelectDiv = document.createElement('div');
                    unitSelectDiv.classList.add('col-md-2', 'unit-select', 'd-none'); // Hide the div
                    var unitSelect = document.createElement('select');
                    unitSelect.classList.add('form-control', 'custom-select', 'unit-select');
                    unitSelect.setAttribute('name', 'unite[' + index + ']'); // Include index in the name
                    unitSelect.innerHTML = `<option value="">Select Unit</option>`;
                    unitSelectDiv.appendChild(unitSelect);
                    attributeRow.appendChild(unitSelectDiv);
                }
            });

            // Reinitialize the multiselect plugin
            $(multiselect).multiselect('rebuild');
            // Log options in multiselect after fetching
            console.log('Multiselect Options:', multiselect);
        })
        .catch(error => {
            console.error('Error fetching attributes:', error);
        });
    }


</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var categorieFilter = document.querySelector('select[name="categorie"]');
        var dateSwitch = document.getElementById('dateSwitch');
        var startDateInput = document.querySelector('input[name="startremise"]');
        var endDateInput = document.querySelector('input[name="endremise"]');
        var multiselectInstance;

        
        // Initialize the multi-select dropdown
        var multiselectInstance = $('.multiselect').multiselect();

        // Get reference to the switch element and the alert message element
        var variationSwitch = document.getElementById('VariationSwitch');
        var alertMessage = document.createElement('div');
        alertMessage.textContent = "Sélectionner des attributs variatifs";
        alertMessage.style.color = 'red'; // Style the alert message
        alertMessage.style.fontSize = '0.8em'; // Adjust the font size
        alertMessage.style.fontWeight = 'normal';
        variationSwitch.parentNode.appendChild(alertMessage);

        // Initially disable the switch
        variationSwitch.disabled = true;

        // Function to show or hide the alert message based on selection state
        function toggleAlertMessage() {
            if ($('.multiselect').val() !== null) {
                alertMessage.style.display = 'none'; // Hide the alert message if an option is selected
            } else {
                alertMessage.style.display = 'block'; // Show the alert message if no option is selected
            }
        }

        // Add event listener to the multiselect plugin's 'change' event to enable switch when an option is selected
        multiselectInstance.on('change', function() {
            // Check if any option is selected
            var selectedOptions = $('.multiselect').val();
            console.log('Selected Options:', selectedOptions);

            if (selectedOptions && selectedOptions.length > 0) {
                variationSwitch.disabled = false; // Enable the switch
            } else {
                variationSwitch.disabled = true; // Disable the switch if no option is selected
            }

            toggleAlertMessage(); // Show or hide the alert message

            // Iterate through attribute rows
            var attributeRows = document.getElementsByClassName('attribute-row');
            for (var i = 0; i < attributeRows.length; i++) {
                var attributeRow = attributeRows[i];
                var attributeId = attributeRow.getAttribute('data-attribute-id');
                var index = attributeRow.getAttribute('data-index'); // Get the index associated with the attribute row
                console.log('Attribute ID:', attributeId);

                // Retrieve the hidden input corresponding to the attribute row
                var hiddenInputId = 'hidden-input-' + attributeId;
                var hiddenInput = document.getElementById(hiddenInputId);
                console.log('Hidden Input:', hiddenInput);

                // Check if the attribute row's ID matches any selected option
                if (selectedOptions && selectedOptions.includes(attributeId)) {
                    console.log('Match found:', attributeId);
                    // Hide the attribute row
                    attributeRow.style.display = 'none';
                    // Remove the existing hidden input if it exists
                    if (hiddenInput) {
                        console.log('Removing existing hidden input:', hiddenInputId);
                        hiddenInput.parentNode.removeChild(hiddenInput);
                    }
                    // Create a new hidden input with the updated name and assign it to the row
                    var newHiddenInput = document.createElement('input');
                    newHiddenInput.setAttribute('type', 'hidden');
                    newHiddenInput.setAttribute('name', 'attributvar[]'); // Include index in the name
                    newHiddenInput.setAttribute('value', attributeId);
                    newHiddenInput.setAttribute('id', hiddenInputId); // Assign the same ID as before
                    newHiddenInput.setAttribute('data-attribute-id', attributeId);
                    attributeRow.appendChild(newHiddenInput);
                    console.log('New hidden input created and assigned to attribute row:', newHiddenInput);
                } else {
                    // If the option is unchecked, make the row appear again
                    attributeRow.style.display = ''; // Display the attribute row
                }
            }

            console.log("Multiselect option changed");

            // Call the function to display checked attributes
            displayCheckedAttributes(true);
        });


        
        // Function to enable/disable date inputs based on the switch state
        function toggleDateInputs() {
            var checked = dateSwitch.checked;
            startDateInput.disabled = !checked;
            endDateInput.disabled = !checked;
        }

        // Initially disable the date inputs
        toggleDateInputs();

        // Add event listener to the switch
        dateSwitch.addEventListener('change', toggleDateInputs);

        

        // Function to toggle the visibility of the variation section
        function toggleVariationSection() {
            var variationSection = document.querySelector('.variations-section');
            if (variationSwitch.checked) {
                variationSection.style.display = 'block'; // Show the variation section when the switch is checked
            } else {
                variationSection.style.display = 'none'; // Hide the variation section when the switch is unchecked
            }
        }

        // Initially hide the variation section
        toggleVariationSection();

        // Add an event listener to the checkbox
        variationSwitch.addEventListener("change", function() {
            console.log("Switch state changed");
            // Check if the checkbox is checked
            if (this.checked) {
                console.log("Switch is checked");
                // If checked, call the function to display attributes
                displayCheckedAttributes();
            } else {
                console.log("Switch is unchecked");
                // If unchecked, clear the display area
                var displayContainer = document.getElementById('displayContainer');
                displayContainer.innerHTML = ''; // Clear existing content
            }
            // Toggle the visibility of the variation section
            toggleVariationSection();
        });

        var imageInputCounter = 1;

        // Function to display checked attributes
function displayCheckedAttributes(fromMultiselectChange = false) {
    console.log("Displaying checked attributes");

    // Initialize a flag to track whether the function is called from multiselect onchange
    var isFromMultiselectChange = fromMultiselectChange;

    // Retrieve the selected options from the multiselect
    var selectedOptions = $('#multiselectav').val();

    // Log the selected options to the console
    console.log("Selected Options after triggering the switch:", selectedOptions);

    // Container to display checked attributes
    var displayContainer = document.getElementById('displayContainer');
    displayContainer.innerHTML = ''; // Clear existing content
    console.log("Display container cleared");

    // Show "Liste des attributs"
    var attributesHeader = document.createElement('label');
    attributesHeader.textContent = "Liste des attributs :";
    attributesHeader.classList.add('form-label', 'pb-2');
    displayContainer.appendChild(attributesHeader);

    // Iterate over each option in the multiselect
    var multiselectOptions = document.getElementById('multiselectav').options;
    for (var i = 0; i < multiselectOptions.length; i++) {
        var optionId = multiselectOptions[i].value;
        // Check if the current option is selected
        if (selectedOptions.includes(optionId)) {
            console.log("Iterating over selected option:", optionId);
            // Find the corresponding attribute row by its attribute ID
            var attributeRow = document.querySelector('.attribute-row[data-attribute-id="' + optionId + '"]');

            // Log the attribute row to see if it's found
            console.log("Attribute row:", attributeRow);

            // Clone the attribute row
            if (attributeRow) {
                var clonedRow = attributeRow.cloneNode(true);

                // Remove the 'display: none;' style attribute to make the row visible
                clonedRow.style.display = '';

                // Update the name attribute of the valeur select
                var valeurSelect = clonedRow.querySelector('select[name="valeur[' + i + ']"]');
                if (valeurSelect) {
                    console.log("Valeur select name before change:", valeurSelect.getAttribute('name'));
                    valeurSelect.setAttribute('name', 'valeurvar[]'); // Include index in the name
                    console.log("Valeur select name after change:", valeurSelect.getAttribute('name'));
                }

                // Update the name attribute of the unite select
                var uniteSelect = clonedRow.querySelector('select[name="unite[' + i + ']"]');
                if (uniteSelect) {
                    console.log("Unite select name before change:", uniteSelect.getAttribute('name'));
                    uniteSelect.setAttribute('name', 'unitevar[]'); // Include index in the name
                    console.log("Unite select name after change:", uniteSelect.getAttribute('name'));
                }

                // Show the cloned row in the display container
                displayContainer.appendChild(clonedRow);
            }
        }
    }

    // Declare and append the price input
    var prixInput = document.createElement('div');
    prixInput.className = 'col-md-5 prix';
    prixInput.innerHTML = `
        <label class="form-label">Prix :</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-dollar"></i></span>
            </div>
            <input type="text" class="form-control money-dollar" name="prix[]" placeholder="Ex: 99,99 $" required>
        </div>`;
    displayContainer.appendChild(prixInput);
    logNumberOfPriceInputs();

    // Increment the image input counter if not called from multiselect onchange
    if (!isFromMultiselectChange) {
        // Declare and append the image input
        var imageInput = document.createElement('div');
        imageInput.className = 'col-md-12';
        imageInput.innerHTML = `
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Image :<small>Image du produit</small></h3>
                </div>
                <div class="card-body bg-light p-3">
                    <input name="image[${imageInputCounter}]" type="file" class="dropify">
                </div>
            </div>`;
        displayContainer.appendChild(imageInput);
        $(imageInput).find('.dropify').dropify();
        imageInputCounter++;  // Increment after adding

        // Optionally, log to ensure the name is set correctly
        var fileInput = imageInput.querySelector('input[type="file"].dropify');
        console.log('New file input name:', fileInput.getAttribute('name'));
    }

    

    // Add the general attributes section
    var generalAttributesSection = document.createElement('div');
    generalAttributesSection.className = 'border rounded bg-light p-3 mb-2';
    generalAttributesSection.innerHTML = `
        <label class="form-label">Liste des attributs generales :</label>
        <!-- Add content for the general attributes section here -->
    `;

    // Find unchecked options and add their names to the general attributes section
    var uncheckedOptions = [];
    var attributeRows = document.getElementsByClassName('attribute-row');
    for (var i = 0; i < attributeRows.length; i++) {
        var attributeId = attributeRows[i].getAttribute('data-attribute-id');
        if (!selectedOptions.includes(attributeId)) {
            // Extract the name from the option
            var optionName = attributeRows[i].textContent.trim().split('Select')[0];
            uncheckedOptions.push(optionName);
        }
    }

    // Add unchecked option names to the general attributes section
    if (uncheckedOptions.length > 0) {
        var uncheckedOptionsList = document.createElement('ul');
        uncheckedOptions.forEach(function(option) {
            var listItem = document.createElement('li');
            listItem.textContent = option;
            uncheckedOptionsList.appendChild(listItem);
        });
        generalAttributesSection.appendChild(uncheckedOptionsList);
    } else {
        generalAttributesSection.innerHTML += '<p class="text-danger">Pas d attributs generales</p>';
    }

    displayContainer.appendChild(generalAttributesSection);

    // Add the button
    var variationButton = document.createElement('a');
    variationButton.href = "#";
    variationButton.className = "btn btn-link";
    variationButton.textContent = "+ une variation";
    displayContainer.appendChild(variationButton);
}




        // Function to clone the container
        function cloneContainer() {
            // Get the display container
            var displayContainer = document.getElementById('displayContainer');
            // Clone the container
            var clonedContainer = displayContainer.cloneNode(true);
            // Remove the "clone" class from the cloned container to prevent duplicate clones
            clonedContainer.classList.remove('clone');
            // Create a new paragraph element for the "Nouvelle variation" text
            var newVariationText = document.createElement('p');
            newVariationText.textContent = "Nouvelle variation :";
            // Add Bootstrap classes to the new paragraph element for styling
            newVariationText.classList.add('h5', 'my-3', 'text-secondary', 'font-weight-bold'); // Add margin-top and make text bold
            // Insert the new text before the existing content of the cloned container
            clonedContainer.insertBefore(newVariationText, clonedContainer.firstChild);
            
            // Add the remove button
            var removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-outline-secondary remove_value_button float-right';
            removeButton.innerHTML = '<i class="fe fe-trash-2"></i>'; // x sign icon
            // Add event listener to remove the clone when the button is clicked
            removeButton.addEventListener('click', function() {
                clonedContainer.remove();
                logNumberOfPriceInputs(); // Update the priceInputCount after removing a variation
            });
            // Append the remove button to the cloned container
            clonedContainer.appendChild(removeButton);

            
            
            // Update the name attribute of the file input in the cloned container
            var fileInput = clonedContainer.querySelector('input[type="file"].dropify');
            if (fileInput) {
                fileInput.setAttribute('name', `image[${imageInputCounter}]`);
                $(fileInput).dropify(); // Re-initialize Dropify for the new file input
            }

            // Increment the global counter for a new unique image input
            imageInputCounter++;
            
            // Append the cloned container after the last existing clone
            var lastClone = displayContainer.parentNode.lastElementChild;
            lastClone.parentNode.insertBefore(clonedContainer, lastClone.nextSibling);
            
            // Optionally, log to ensure the name is set correctly
            console.log('New file input name:', fileInput.getAttribute('name'));
        }


        // Event listener for the "+ une variation" button
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('btn-link') && event.target.textContent === "+ une variation") {
                // Clone the container
                cloneContainer();
                logNumberOfPriceInputs(); // Update the priceInputCount after adding a new variation
                        
                // Prevent default behavior of the anchor element
                event.preventDefault();
            }
        });


        // Function to log the number of price inputs
        function logNumberOfPriceInputs() {
            // Count the number of price inputs displayed on the page
            var priceInputs = document.querySelectorAll('.col-md-5.prix');
            var numberOfPriceInputs = priceInputs.length;
            console.log('Number of price inputs:', numberOfPriceInputs);
            var hiddenInput = document.getElementById('priceInputCount');
            hiddenInput.value = numberOfPriceInputs;
            console.log('Value of hidden input', hiddenInput.value);
        }


        // Add an event listener to the form submission event
        document.querySelector('form').addEventListener('submit', function(event) {
            // Count the number of price inputs displayed on the page
            var priceInputs = document.querySelectorAll('.col-md-5.prix');
            var numberOfPriceInputs = priceInputs.length;
                    
            // Update the value of the hidden input field
            document.getElementById('priceInputCount').value = numberOfPriceInputs;
                    
            // Optionally, you can log the updated value for debugging
            console.log('Updated priceInputCount:', numberOfPriceInputs);

            var selectedCountInput = document.getElementById('selected-count');
            var selectedCount = selectedCountInput.value;
            console.log('Selected Count before submission:', selectedCount);
        });

        
        $(document).ready(function(){
            $('.dropify').dropify();
        });

        // Trigger a click event on the "Theme Radical" button
        document.querySelector('.theme1').click();
    });
    
</script>


</body>

</html>