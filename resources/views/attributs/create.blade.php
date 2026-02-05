<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
    <meta name="author" content="PuffinTheme the theme designer">

    <link rel="icon" href="favicon.ico" type="image/x-icon" />

    <title>:: Ajout d'un attribut</title>

    <!-- Bootstrap Core and vandor -->
    <link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css" />

    <link rel="stylesheet" href="../assets/plugins/bootstrap-multiselect/bootstrap-multiselect.css">
    <link rel="stylesheet" href="../assets/plugins/parsleyjs/css/parsley.css">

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
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#all-tab"><i class="fa fa-list-ul"></i> Tous</a></li>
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
                            <h1 class="page-title">Ajout d'un attribut</h1>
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
                                    <h3 class="card-title">Ajouter un attribut</h3>
                                </div>
                                <div class="card-body">
                                    <form action="/attributs/index" method="POST" id="attribut-form">
                                        @csrf
                                        <div class="row clearfix">
                                            <div class="col-5">
                                                <div class="form-group">
                                                    <label class="form-label">Nom</label>
                                                    <input type="text" class="form-control" name="nom"
                                                        placeholder="Ex: Ram" required>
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
                                                        <option value="liste">Liste de valeurs</option>
                                                        <option value="color">Couleur</option>
                                                        <option value="text">Texte</option>
                                                        <option value="numeric">Numérique</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mx-4">
                                                <div class="form-group" id="unit-section" style="display: none;">
                                                    <label for="food">Choisir une unité</label>
                                                    <br />
                                                    <select name="unite[]"
                                                        class="multiselect multiselect-custom msc" multiple="multiple"
                                                        data-parsley-required
                                                        data-parsley-trigger-after-failure="change"
                                                        data-parsley-errors-container="#error-multiselect">
                                                        @foreach(\App\Models\Unite::all() as $unite)
                                                        <option value="{{ $unite->nom }}">{{ $unite->nom }}</option>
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
                                            <div class="row clearfix">
                                                <div class="col-md-7">
                                                    <div class="form-group">
                                                        <label class="form-label">Valeur</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="valeur[]"
                                                                placeholder="Taper une valeur" disabled required>

                                                            <div class="input-group-append">
                                                                <button type="button"
                                                                    class="btn btn-outline-secondary add_value_button"
                                                                    id="plus-button" disabled>
                                                                    <i class="fe fe-plus"></i> <!-- Plus sign icon -->
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="5" cols="30"
                                                placeholder="taper la description de l'attribut.." required></textarea>
                                        </div>

                                        <br>
                                        <button type="submit" class="btn btn-primary">Valider</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- start plugin js file  -->
    <script src="../assets/plugins/bootstrap-multiselect/bootstrap-multiselect.js"></script>
    <script src="../assets/plugins/multi-select/js/jquery.multi-select.js"></script>
    <script src="../assets/plugins/parsleyjs/js/parsley.min.js"></script>


    <!-- jQuery and bootstrtap js -->
    <script src="../assets/bundles/lib.vendor.bundle.js"></script>

    <!-- start plugin js file  -->
    <script src="../assets/plugins/bootstrap-multiselect/bootstrap-multiselect.js"></script>
    <script src="../assets/plugins/multi-select/js/jquery.multi-select.js"></script>
    <script src="../assets/plugins/parsleyjs/js/parsley.min.js"></script>

    <!-- Start core js and page js -->
    <script src="../assets/js/core.js"></script>
    <script src="../assets/js/form/parsleyjs.js"></script>
    <script src="assets/js/form/form-advanced.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var attributeTypeSelect = document.getElementById('attribute-type');
        var unitSection = document.getElementById('unit-section');
        var colorSection = document.getElementById('color-section');
        var valeurInput = document.querySelector('input[name="valeur[]"]');
        var plusButton = document.getElementById('plus-button');

        // Function to update the disabled state of "Valeur" input and "+" button
        function updateInputState() {
            var selectedType = attributeTypeSelect.value;
            // Disable the "Valeur" input and "+" button for "Couleur"
            if (selectedType === 'color') {
                valeurInput.disabled = true;
                plusButton.disabled = true;

                // Remove dynamically generated "Valeur" inputs, but keep the first one
                var dynamicInputs = document.querySelectorAll('#show_value .row');
                for (var i = 1; i < dynamicInputs.length; i++) {
                    dynamicInputs[i].remove();
                }

                // Show the color checkboxes
                colorSection.style.display = 'block';

                // Hide the unit section
                unitSection.style.display = 'none';
            } else {
                // Enable the static "Valeur" input and "+" button
                valeurInput.disabled = false;
                plusButton.disabled = false;

                // Disable the static "Valeur" input if no type is selected
                if (selectedType === '') {
                    valeurInput.disabled = true;
                }

                // Remove dynamically generated "Valeur" inputs
                var dynamicInputs = document.querySelectorAll('#show_value .row');
                for (var i = 1; i < dynamicInputs.length; i++) {
                    dynamicInputs[i].remove();
                }

                // Show the first static "Valeur" input
                var staticInput = document.querySelector('#show_value .row:first-child');
                staticInput.style.display = 'block';

                // Show/hide unit and color sections based on the selected type
                if (selectedType === 'numeric') {
                    unitSection.style.display = 'block';
                    colorSection.style.display = 'none';
                } else {
                    unitSection.style.display = 'none';
                    colorSection.style.display = 'none';
                }
            }
        }




        // Disable the "Valeur" input and "+" button initially
        updateInputState();

        // Event listener for attribute type select element
        attributeTypeSelect.addEventListener('change', function() {
            // Update the disabled state of "Valeur" input and "+" button
            updateInputState();
        });

        // Function to update the "Valeur" input with selected colors


        $(document).ready(function() {
        $(".add_value_button").click(function(e) {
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

            // Insert new row after the last row
            $('#show_value').append(newRow);

            // Add event listener to remove the corresponding input field when the "x" button is clicked
            $(".remove_value_button").click(function() {
                $(this).closest('.row').remove();
            });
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
        var firstChecked = false; // Flag to track if any checkbox has been checked before
        colorCheckboxes.forEach(function(checkbox, index) {
            checkbox.addEventListener('change', function() {
                // Get the selected color
                var selectedColor = this.value;

                // Generate a new "Valeur" input with the selected color
                var newInput = generateColorInput(selectedColor);

                // Insert the new input after the last "Valeur" input
                var showValueDiv = document.getElementById('show_value');

                // Check if it's the first color checkbox being checked
                if (!firstChecked) {
                    // Update the value of the static input with the selected color
                    valeurInput.value = selectedColor;
                    firstChecked = true; // Set the flag to true after the first checkbox is checked
                } else {
                    // Add a new input with the selected color
                    if (this.checked) {
                        showValueDiv.insertAdjacentHTML('beforeend', newInput);
                    } else {
                        // Remove the corresponding input if the color is unchecked
                        var generatedInputs = showValueDiv.querySelectorAll('.row');
                        generatedInputs.forEach(function(input) {
                            if (input.querySelector('input[type="text"]').value === selectedColor) {
                                // Check if it's the first static input
                                if (input === document.querySelector('#show_value .row:first-child')) {
                                    // Clear the value instead of removing the input
                                    input.querySelector('input[type="text"]').value = '';
                                } else {
                                    // Remove the input
                                    input.remove();
                                }
                            }
                        });
                    }
                }

                // Check if all color checkboxes are unchecked
                var allUnchecked = true;
                colorCheckboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        allUnchecked = false;
                        return;
                    }
                });

                // Reset the firstChecked flag and clear static input value if all checkboxes are unchecked
                if (allUnchecked) {
                    firstChecked = false;
                    valeurInput.value = '';
                }
                

                // Add event listener to remove the corresponding input field when the "x" button is clicked
                var removeButtons = document.querySelectorAll('.remove_value_button');
                removeButtons.forEach(function(button) {
                    button.addEventListener('click', function() {
                        var rowToRemove = this.closest('.row');
                        var colorValue = rowToRemove.querySelector('input[type="text"]').value;

                        // Remove the row
                        rowToRemove.remove();

                        // Uncheck the corresponding color checkbox
                        var correspondingCheckbox = document.querySelector('input[name="color"][value="' + colorValue + '"]');
                        if (correspondingCheckbox) {
                            correspondingCheckbox.checked = false;
                        }
                    });
                });
            });
        });

        // Event listener for attribute type select element
        attributeTypeSelect.addEventListener('change', function() {
            // Uncheck all color checkboxes when the attribute type is changed
            colorCheckboxes.forEach(function(checkbox) {
                checkbox.checked = false;
            });
            firstChecked = false;
            valeurInput.value = ''; // Clear the static input value
        });


        
        $('#multiselect4-filter').multiselect({
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            maxHeight: 200
        });

        window.onload = function() {
        // Trigger a click event on the "Theme Radical" button
        document.querySelector('.theme1').click();
        };
    });
</script>
</body>

</html>