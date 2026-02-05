<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
    <meta name="author" content="PuffinTheme the theme designer">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />

    <title>::Modification d'attribut</title>

    <!-- Bootstrap Core and vandor -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-multiselect/bootstrap-multiselect.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/parsleyjs/css/parsley.css') }}">

    <!-- Core css -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme4.css') }}" id="stylesheet" />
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
                                src="{{ asset('assets/images/user.png') }}" alt="" /></a>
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
                <h5 class="brand-name">E-commerce</h5>
                <div class="theme_btn">
                    <a class="theme1" data-toggle="tooltip" title="Theme Radical" href="#"
                        onclick="setStyleSheet('{{ asset('assets/css/theme1.css') }}', 0);"></a>
                    <a class="theme2" data-toggle="tooltip" title="Theme Turmeric" href="#"
                        onclick="setStyleSheet('{{ asset('assets/css/theme2.css') }}', 0);"></a>
                    <a class="theme3" data-toggle="tooltip" title="Theme Caribbean" href="#"
                        onclick="setStyleSheet('{{ asset('assets/css/theme3.css') }}', 0);"></a>
                    <a class="theme4" data-toggle="tooltip" title="Theme Cascade" href="#"
                        onclick="setStyleSheet('{{ asset('assets/css/theme4.css') }}', 0);"></a>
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
                            class="fa fa-list-ul"></i> All</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#app-tab">Elements</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#setting-tab">Settings</a></li>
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
                            <h1 class="page-title">Modification d'un attribut</h1>
                        </div>
                        <div class="right">
                            <div class="notification d-flex">
                                <button type="button" class="btn btn-facebook"><i
                                        class="fa fa-info-circle mr-2"></i>Need Help</button>
                                <button type="button" class="btn btn-facebook"><i class="fa fa-file-text mr-2"></i>Data
                                    export</button>
                                <button type="button" class="btn btn-facebook"><i class="fa fa-power-off mr-2"></i>Sign
                                    Out</button>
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
                                    <h3 class="card-title">Modifier un attribut</h3>
                                </div>
                                <div class="card-body">
                                    <form
                                        action="{{ route('attributs.update', ['attribut_id' => $attribut->attribut_id]) }}"
                                        method="POST" id="attribut-form">
                                        @method('PUT')
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-7">  
                                                <div class="form-group">
                                                    <label class="form-label">Nom</label>
                                                    <input type="text" class="form-control" name="nom"
                                                     placeholder="Nom de l'attribut" value="{{ $attribut->nom }}" required>
                                                </div>
                                            </div>
                                        </div>

                                        


                                        <div class="row clearfix">
                                            <div class="col-md-4">
                                                <div class="form-group ">
                                                    <label class="form-label">Type</label>
                                                    <select class="form-control custom-select" name="type"
                                                        id="attribute-type" required>
                                                        <option value="">None Selected</option>
                                                        <option value="liste"
                                                            {{ $attribut->type === 'liste' ? 'selected' : '' }}>Liste de
                                                            valeurs</option>
                                                        <option value="color"
                                                            {{ $attribut->type === 'color' ? 'selected' : '' }}>Couleur
                                                        </option>
                                                        <option value="text"
                                                            {{ $attribut->type === 'text' ? 'selected' : '' }}>Texte
                                                        </option>
                                                        <option value="numeric"
                                                            {{ $attribut->type === 'numeric' ? 'selected' : '' }}>
                                                            Numérique</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mx-4">
                                                <div class="form-group" id="unit-section">
                                                    <label for="food">Choisir une unité</label>
                                                    <br />
                                                    <select name="unite[]"
                                                        class="multiselect multiselect-custom msc" multiple="multiple"
                                                        data-parsley-required
                                                        data-parsley-trigger-after-failure="change"
                                                        data-parsley-errors-container="#error-multiselect">
                                                        @foreach(\App\Models\Unite::all() as $unite)
                                                        @php $isSelected = in_array($unite->nom, $attribut['unite'] ??
                                                        []); @endphp
                                                        <option value="{{ $unite->nom }}"
                                                            {{ $isSelected ? 'selected' : '' }}>{{ $unite->nom }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    <p id="error-multiselect"></p>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div id="colorInputDiv">
                                                    <div class="form-group" id="color-section" style="display: none;">
                                                        <label class="form-label">Color Input</label>
                                                        <div class="row gutters-xs">
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="azure"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-azure"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="indigo"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-indigo"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="purple"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-purple"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="pink"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-pink"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="red"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-red"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="orange"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-orange"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="yellow"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-yellow"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="lime"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-lime"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="green"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-green"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-auto">
                                                                <label class="colorinput">
                                                                    <input name="color" type="checkbox" value="teal"
                                                                        class="colorinput-input" />
                                                                    <span class="colorinput-color bg-teal"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div id="show_value">
                                            @foreach($attribut->valeur_attributs as $key => $valeur_attribut)
                                            <div class="row clearfix">
                                                <div class="col-md-7">
                                                    <div class="form-group">
                                                        <label class="form-label">Valeur</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="valeur[]"
                                                                value="{{ $valeur_attribut->valeur }}"
                                                                placeholder="Taper une valeur" required
                                                                {{ $attribut->type === 'color' ? 'disabled' : '' }}>
                                                            <div class="input-group-append">
                                                                @if($key === 0)
                                                                <!-- Plus icon button for the first input -->
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary add_value_button">
                                                                    <i class="fe fe-plus"></i>
                                                                </button>
                                                                @else
                                                                <!-- "x" icon button for the rest of the inputs -->
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary remove_value_button">
                                                                    <i class="fe fe-trash-2"></i>
                                                                </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach

                                        </div>


                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea class="form-control" name="description" rows="5" cols="30"
                                                placeholder="Taper la description de l'attribut.."
                                                required>{{ $attribut->description }}</textarea>
                                        </div>


                                        <br>
                                        <button type="submit" class="btn btn-primary">Validate</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- jQuery and bootstrtap js -->
    <script src="{{ asset('assets/bundles/lib.vendor.bundle.js') }}"></script>

    <!-- start plugin js file  -->
    <script src="{{ asset('assets/plugins/bootstrap-multiselect/bootstrap-multiselect.js') }}"></script>
    <script src="{{ asset('assets/plugins/multi-select/js/jquery.multi-select.js') }}"></script>
    <script src="{{ asset('assets/plugins/parsleyjs/js/parsley.min.js') }}"></script>

    <!-- Start core js and page js -->
    <script src="{{ asset('assets/js/core.js') }}"></script>
    <script src="{{ asset('assets/js/form/parsleyjs.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var attributeTypeSelect = document.getElementById('attribute-type');
        var unitSection = document.getElementById('unit-section');
        var colorSection = document.getElementById('color-section');

        // Function to update the disabled state of "Valeur" input and "+" button
        function updateInputState() {
            var selectedType = attributeTypeSelect.value;
            var valeurInput = document.querySelector('input[name="valeur[]"]');
            var plusButton = document.querySelector('.add_value_button');

            // Disable the "Valeur" input and "+" button for "Couleur" and "None Selected"
            if (selectedType === 'color' || selectedType === '') {
                valeurInput.disabled = true;
                plusButton.disabled = true;
            } else {
                valeurInput.disabled = false;
                plusButton.disabled = false;
            }

            // Show/hide unit and color sections based on the selected type
            if (selectedType === 'numeric') {
                unitSection.style.display = 'block';
                colorSection.style.display = 'none';
            } else if (selectedType === 'color') {
                unitSection.style.display = 'none';
                colorSection.style.display = 'block';
            } else {
                unitSection.style.display = 'none';
                colorSection.style.display = 'none';
            }
        }

        // Disable the "Valeur" input and "+" button initially
        updateInputState();

        // Event listener for attribute type select element
        attributeTypeSelect.addEventListener('change', function() {
            // Update the disabled state of "Valeur" input and "+" button
            updateInputState();
        });

        $(document).ready(function() {
            $(document).on('click', '.add_value_button', function(e) {
                e.preventDefault();
                // Add a new enabled input and button
                var newRow = `<div class="row clearfix">
            <div class="col-md-7">
                <div class="form-group">
                    <label class="form-label">Valeur</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="valeur[]" placeholder="Taper une valeur" required>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-secondary remove_value_button">
                                <i class="fe fe-trash-2"></i> <!-- x sign icon -->
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

        

                // Add new row below the current row
                $(this).closest('.row').after(newRow);
            });

            // Event listener to remove the corresponding input field when the "x" button is clicked
            $(document).on('click', '.remove_value_button', function() {
                $(this).closest('.row').remove();
            });

            // Remove the 'disabled' attribute from 'valeur' inputs before form submission
            $('#attribut-form').submit(function() {
                $('input[name="valeur[]"]').prop('disabled', false);
            });
        });



        // Function to generate a new "Valeur" input for each selected color
        function generateColorInput(color) {
            var newRow = `<div class="row clearfix">
            <div class="col-md-7">
                <div class="form-group">
                    <label class="form-label">Valeur</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="valeur[]" placeholder="Taper une valeur" value="${color}" disabled required>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-secondary remove_value_button">
                                <i class="fe fe-trash-2"></i> <!-- x sign icon -->
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

            return newRow;
        }

       // Event listener for color checkboxes
var colorCheckboxes = document.querySelectorAll('input[name="color"]');
colorCheckboxes.forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        var selectedColor = this.value;
        var showValueDiv = document.getElementById('show_value');

        if (!this.checked) {
            // Remove the corresponding input if the color is unchecked
            var generatedInputs = showValueDiv.querySelectorAll('.row');
            generatedInputs.forEach(function(input) {
                if (input.querySelector('input[type="text"]').value === selectedColor) {
                    input.remove();
                }
            });
        } else {
            // Generate a new "Valeur" input with the selected color
            var newInput = generateColorInput(selectedColor);
            showValueDiv.insertAdjacentHTML('beforeend', newInput);
        }
    });
});

// Event listener for remove buttons
var showValueDiv = document.getElementById('show_value');
showValueDiv.addEventListener('click', function(event) {
    if (event.target.classList.contains('remove_value_button')) {
        var rowToRemove = event.target.closest('.row');
        var colorValue = rowToRemove.querySelector('input[type="text"]').value;
        
        rowToRemove.remove();

        // Uncheck the corresponding color checkbox
        var correspondingCheckbox = document.querySelector('input[name="color"][value="' + colorValue + '"]');
        if (correspondingCheckbox) {
            correspondingCheckbox.checked = false;
        }
    }
});

// Function to check color checkboxes based on attribute values
function checkColorCheckboxes() {
    var couleurValues = {!! json_encode($attribut->valeur_attributs->pluck('valeur')) !!};

    couleurValues.forEach(function(color) {
        var checkbox = document.querySelector('input[name="color"][value="' + color + '"]');
        if (checkbox) {
            checkbox.checked = true;
        }
    });
}

// Call the function to check color checkboxes
checkColorCheckboxes();

        
        
        window.onload = function() {
        // Trigger a click event on the "Theme Radical" button
        document.querySelector('.theme1').click();
        };

    });
    </script>

</body>

</html>