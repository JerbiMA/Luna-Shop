<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
<meta name="author" content="PuffinTheme the theme designer">

<link rel="icon" href="favicon.ico" type="image/x-icon"/>

<title>:: Crush it :: Register</title>

<!-- Bootstrap Core and vandor -->
<link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css" />

<!-- Core css -->
<link rel="stylesheet" href="../assets/css/main.css"/>
<link rel="stylesheet" href="../assets/css/theme4.css" id="stylesheet"/>

</head>
<body class="font-opensans">

<div class="auth">
    <div class="card">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="text-center mb-5">
                <a class="header-brand" href="index.html"><i class="fe fe-command brand-logo"></i></a>
            </div>
            <div class="card-body">
                <div class="card-title">Créer un nouveau compte</div>
                <div class="form-group style2">
                    <label class="form-label">Nom</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Entrer votre nom" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                    @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="form-group style2">
                    <label class="form-label">Adresse électronique</label>
                    <div class="col-md-6">
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Entrer votre email" name="email" value="{{ old('email') }}" required autocomplete="email">

                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group style2">
                    <label class="form-label">Mot de passe</label>
                    <div class="col-md-6">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Entrer votre mot de passe" name="password" required autocomplete="new-password">

                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group style2">
                    <label class="form-label">Confirmer mot de passe</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Confirmer votre mot de passe" required autocomplete="new-password">

                </div>
                <div class="form-group style2">
                    <label class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" />
                        <span class="custom-control-label">Convenir de la <a href="#">conditions et politique</a></span>
                    </label>
                </div>
                <div class="form-footer">

                    <button type="submit" class="btn btn-primary btn-block ">
                        {{ __('Registre') }}
                    </button>
                </div>
            </div>
            <div class="text-center text-muted">
            Vous avez déjà un compte ? <a href="{{ route('login') }}">Login</a>
            </div>
            <div class="card-footer text-center mt-3">
                <button type="button" class="btn btn-icon btn-facebook"><i class="fa fa-facebook"></i></button>
                <button type="button" class="btn btn-icon btn-twitter"><i class="fa fa-twitter"></i></button>
                <button type="button" class="btn btn-icon btn-google"><i class="fa fa-google"></i></button>
                <button type="button" class="btn btn-icon btn-youtube"><i class="fa fa-youtube"></i></button>
                <button type="button" class="btn btn-icon btn-vimeo"><i class="fa fa-vimeo"></i></button>
            </div>
    </div>
    </form>
</div>

<!-- jQuery and bootstrtap js -->
<script src="../assets/bundles/lib.vendor.bundle.js"></script>

<!-- start plugin js file  -->
<!-- Start core js and page js -->
<script src="../assets/js/core.js"></script>
</body>
</html>