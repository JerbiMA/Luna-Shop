<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
    <meta name="author" content="PuffinTheme the theme designer">

    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    <title>Document</title>
    
    <!-- Bootstrap Core and vandor -->
    
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.css') }} " />
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }} " />

    <link rel="stylesheet" href="{{ asset('assets/plugins/multi-select/css/multi-select.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/plugins/dropify/css/dropify.min.css') }} ">

    <link rel="stylesheet" href="../assets/plugins/multi-select/css/multi-select.css">

    <!-- <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-multiselect/bootstrap-multiselect.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/parsleyjs/css/parsley.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/jquery-steps/jquery.steps.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/dataTables.bootstrap4.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css')}} ">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css')}} "> -->


    <!-- Plugins css -->

    <style>
        td.details-control {
            background: url("{{ asset('assets/images/details_open.png') }}") no-repeat center center;
            cursor: pointer;
        }

        tr.shown td.details-control {
            background: url("{{ asset('assets/images/details_close.png')}}") no-repeat center center;
        }
    </style>


    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])



    <!-- Core css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }} " />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/css/theme1.css')}}" id="stylesheet" />
</head>

<body class="font-opensans">

    <div class="page-loader-wrapper">
        <div class="loader">
        </div>
    </div>
    <div id="main_content">
        <div id="header_top" class="header_top">
            <div class="container">
                <div class="hleft">
                    <div class="dropdown">
                        <a href="javascript:void(0)" class="nav-link user_btn"><img class="avatar" src="{{ asset('assets/images/user.png') }}" alt="" /></a>
                        <a href="page-search.html" class="nav-link icon"><i class="fa fa-search"></i></a>
                        <a href="index.html" class="nav-link icon"><i class="fa fa-home"></i></a>
                        <a href="app-email.html" class="nav-link icon app_inbox"><i class="fa fa-envelope"></i></a>
                        <a href="app-chat.html" class="nav-link icon xs-hide"><i class="fa fa-comments"></i></a>
                        <a href="app-filemanager.html" class="nav-link icon app_file xs-hide"><i class="fa fa-folder"></i></a>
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
        <div id="left-sidebar" class="sidebar">
            <div class="d-flex justify-content-between brand_name">
                <h5 class="brand-name">LunaShop</h5>
                <div class="theme_btn">
                    <a class="theme1" data-toggle="tooltip" title="Theme Radical" href="#" onclick="setStyleSheet('{{ asset('assets/css/theme1.css') }}', 0);"></a>
                    <a class="theme2" data-toggle="tooltip" title="Theme Turmeric" href="#" onclick="setStyleSheet('{{ asset('assets/css/theme2.css') }}', 0);"></a>
                    <a class="theme3" data-toggle="tooltip" title="Theme Caribbean" href="#" onclick="setStyleSheet('{{ asset('assets/css/theme3.css') }}', 0);"></a>
                    <a class="theme4" data-toggle="tooltip" title="Theme Cascade" href="#" onclick="setStyleSheet('{{ asset('assets/css/theme4.css') }}', 0);"></a>
                </div>
            </div>
            <div class="input-icon">
                <span class="input-icon-addon">
                    <i class="fe fe-search"></i>
                </span>
                <input type="text" class="form-control" placeholder="Search...">
            </div>
            <ul class="nav nav-tabs b-none">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#all-tab"><i class="fa fa-list-ul"></i> Tous </a></li>
                <!-- <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#app-tab">Elements</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#setting-tab">Settings</a></li>  -->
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
                            @can('commande-list')
                            <li><a href="/commandes/index"><i class="fe fe-corner-down-right"></i><span data-hover="Gérer Commandes">Gestion des commandes</span></a></li>
                            @endcan

                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <div class="page">

            <div id="page_top" class="section-body">
                <div class="container-fluid">
                    <div class="page-header">
                        <div class="left">
                            <h1 class="page-title">@yield('title')</h1>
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
            <main class="container-fluid">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- jQuery and bootstrtap js -->
    <script src="{{ asset('assets/bundles/lib.vendor.bundle.js')}} "></script>
    <script src="{{ asset('assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js')}}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-multiselect/bootstrap-multiselect.js')}}"></script>

    <script src="{{ asset('assets/plugins/multi-select/js/jquery.multi-select.js')}}"></script>
    <script src="{{ asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/jquery-inputmask/jquery.inputmask.bundle.js')}}"></script>
    <script src="{{ asset('assets/plugins/dropify/js/dropify.min.js')}}"></script>
    
    <!-- <script src="{{ asset('assets/bundles/summernote.bundle.js')}} "></script>
    <script src="{{ asset('assets/bundles/dataTables.bundle.js')}}"></script> -->

    <script src="{{ asset('assets/js/core.js')}}"></script>
    <script src="{{ asset('assets/js/form/form-advanced.js')}}"></script>

    <!-- <script src="{{ asset('assets/js/form/parsleyjs.js')}}"></script> -->
    

    <!-- start plugin js file  -->
    <!-- <script src="{{ asset('assets/bundles/dataTables.bundle.js')}}"></script>
    <script src="{{ asset('assets/bundles/lib.vendor.bundle.js')}}"></script>

    <script src="{{ asset('assets/plugins/parsleyjs/js/parsley.min.js')}}"></script>


    <script src="{{ asset('assets/js/table/datatable.js')}}"></script> -->


    <!-- Start core js and page js -->
<!-- 
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggler = document.getElementsByClassName("caret");
            var i;

            for (i = 0; i < toggler.length; i++) {
                toggler[i].addEventListener("click", function() {
                    this.parentElement.querySelector(".nested").classList.toggle("active");
                    this.classList.toggle("caret-down");
                });
            }
        });
    </script> -->



</body>

</html>