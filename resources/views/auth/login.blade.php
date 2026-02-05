<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta name="description" content="Crush it Able The most popular Admin Dashboard template and ui kit">
<meta name="author" content="PuffinTheme the theme designer">

<link rel="icon" href="favicon.ico" type="image/x-icon"/>

<title>Login</title>

<!-- Bootstrap Core and vandor -->
<link rel="stylesheet" href="../assets/plugins/bootstrap/css/bootstrap.min.css" />

<!-- Core css -->
<link rel="stylesheet" href="../assets/css/main.css"/>
<link rel="stylesheet" href="../assets/css/theme4.css" id="stylesheet"/>

</head>
<body class="font-opensans">

<div class="auth">
    <div class="card">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="text-center mb-5">
                <a class="header-brand" href="index.html"><i class="fe fe-command brand-logo"></i></a>
            </div>
            <div class="card-body">
                <div class="card-title ">Connectez-vous à votre compte</div>
                <div class="form-group style2">

                    <label class="form-label">{{ __('Adresse électronique') }}</label>

                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Saisissez votre adresse électronique" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror

                </div>
                <div class="form-group style2">
                    <label class="form-label">Mot de passe
                        @if (Route::has('password.request'))
                        <a class="btn btn-link" href="{{ route('password.request') }}">
                            {{ __('Mot de passe oublié ?') }}
                        </a>
                        @endif
                    </label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Entrer votre mot de passe" name="password" required autocomplete="current-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div>
                    <div class="">
                        <div class="form-check">

                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                            <label class="form-check-label" for="remember" style="color: #fff ;">
                                {{ __('Se souvenir de moi') }}
                            </label>

                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-primary btn-block">
                        {{ __('Login') }}
                    </button>
                </div>
            </div>
            <div class="text-center text-muted">
            Vous n'avez pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a>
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