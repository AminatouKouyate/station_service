@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('css')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>body.login-page { background-image: url('{{ asset('logo-principal.png') }}'); }</style>
@endsection

@section('auth_header', 'Mot de passe oublié ?')

@section('auth_body')

    <p class="login-box-msg">
        Saisissez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="post">
        @csrf

        {{-- Email field --}}
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" placeholder="E-mail" autofocus required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Send reset link button --}}
        <button type="submit" class="btn btn-block btn-flat btn-primary">
            <span class="fas fa-share-square"></span>
            Envoyer le lien de réinitialisation
        </button>
    </form>

@stop

@section('auth_footer')
    <p class="my-0">
        <a href="{{ route('login') }}">Retour à la connexion</a>
    </p>
@stop
