<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
<meta name="author" content="PuffinTheme the theme designer">

<link rel="icon" href="favicon.ico" type="image/x-icon"/>

<title>:: Categories</title>

<!-- Bootstrap Core and vandor -->
<link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css" />

<!-- Plugins css -->
<link rel="stylesheet" href="../assets/plugins/datatable/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="../assets/plugins/datatable/fixedeader/dataTables.fixedcolumns.bootstrap4.min.css">
<link rel="stylesheet" href="../assets/plugins/datatable/fixedeader/dataTables.fixedheader.bootstrap4.min.css">
<style>
    td.details-control {
    background: url('../assets/images/details_open.png') no-repeat center center;
    cursor: pointer;
}
    tr.shown td.details-control {
        background: url('../assets/images/details_close.png') no-repeat center center;
    }
</style>
<!-- Core css -->
<link rel="stylesheet" href="../assets/css/main.css"/>
<link rel="stylesheet" href="../assets/css/theme4.css" id="stylesheet"/>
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
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#all-tab"><i class="fa fa-list-ul"></i> Tous </a></li>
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

    <!-- start main body part-->
    <div class="page">

        <!-- start body header -->
        <div id="page_top" class="section-body">
            <div class="container-fluid">
                <div class="page-header">
                    <div class="left">
                        <h1 class="page-title">Categories</h1>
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
                <!-- <div class="container-fluid"> -->
                    <div class="row clearfix">
                        <div class="col-md-12">

                    <!-- <div class="col-md-9"> -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Arbre des categories</h3>
                            </div>
                            <div class="card-body">
                                <div id="categoryTree">
                                    <!-- Render category tree here -->
                                    @include('categories.tree', ['categories' => $hierarchicalCategories])
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            @can('categorie-create')
                            <div class="card-header">
                                <h3 class="card-title">Liste des categories</h3>
                                <div class="card-options">
                                    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Ajouter categorie</a>
                                </div>
                            </div>
                            @endcan
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-vcenter table-striped" cellspacing="0" id="addrowExample">
                                        <thead>
                                            <tr>
                                                <th>categorie_id</th>
                                                <th>created_at</th>
                                                <th>updated_at</th>
                                                <th>nom</th>
                                                <th>slug</th>
                                                <th>description</th>
                                                <th>Categorie parent</th>
                                                <th>Niveau</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($categories as $categorie)
                                            <tr>
                                                <td>{{ $categorie->categorie_id }}</td>
                                                <td>{{ $categorie->created_at }}</td>
                                                <td>{{ $categorie->updated_at }}</td>
                                                <td>{{ $categorie->name }}</td>
                                                <td>{{ $categorie->slug }}</td>
                                                <td>{{ $categorie->description }}</td>
                                                <td>{{ $categorie->parent_id ? $categorie->parent->name : 'No Parent' }}</td>
                                                <td>{{ $categorie->level }}</td>
                                                <td class="actions">
                                                    @can('categorie-list')
                                                    <a href="{{ route('categories.show', ['categorie_id' => $categorie->categorie_id]) }}" class="btn btn-sm btn-icon on-editing m-r-5 button-save" data-toggle="tooltip" data-original-title="View"><i class="icon-drawer"></i></a>
                                                    @endcan
                                                    @can('categorie-edit')
                                                    <a href="{{ route('categories.edit', ['categorie_id' => $categorie->categorie_id]) }}" class="btn btn-sm btn-icon on-default m-r-5 button-edit" data-toggle="tooltip" data-original-title="Edit"><i class="icon-pencil"></i></a>
                                                    @endcan
                                                    @can('categorie-delete')
                                                    <a href="{{ route('categories.delete', ['categorie_id' => $categorie->categorie_id]) }}" class="btn btn-sm btn-icon on-default button-remove" data-toggle="tooltip" data-original-title="Delete"><i class="icon-trash"></i></a>
                                                    @endcan
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <!-- </div> -->
                </div>
            </div>

            <!-- Start page footer -->
            <div class="section-body">
                        <footer class="footer">
                            
                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery and bootstrtap js -->
<script src="../assets/bundles/lib.vendor.bundle.js"></script>

<!-- start plugin js file  -->
<script src="../assets/bundles/dataTables.bundle.js"></script>

<!-- Start core js and page js -->
<script src="../assets/js/core.js"></script>
<script src="assets/js/table/datatable.js"></script>
<script>
    window.onload = function() {
        // Trigger a click event on the "Theme Radical" button
        document.querySelector('.theme1').click();
        };
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Bootstrap dropdown
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });
    });
</script>
</body>
</html>
