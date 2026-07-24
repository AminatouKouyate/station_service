@extends('adminlte::auth.auth-page', ['authType' => 'login'])

@section('css')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>body.login-page { background-image: url('{{ asset('logo-principal.png') }}'); }</style>
@endsection

@section('auth_header', 'Réinitialiser le mot de passe')

@section('auth_body')

    <form action="{{ route('password.store') }}" method="post">
        @csrf

        {{-- Token field --}}
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- Email field --}}
        <div class="input-group mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $email) }}" placeholder="E-mail" autofocus required>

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

        {{-- Password field --}}
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                placeholder="Nouveau mot de passe" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Password confirmation field --}}
        <div class="input-group mb-3">
            <input type="password" name="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror"
                placeholder="Confirmer le mot de passe" required>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock"></span>
                </div>
            </div>

            @error('password_confirmation')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Confirm password reset button --}}
        <button type="submit" class="btn btn-block btn-flat btn-primary">
            <span class="fas fa-sync-alt"></span>
            Réinitialiser le mot de passe
        </button>
    </form>

@stop

@section('auth_footer')
    <p class="my-0">
        <a href="{{ route('login') }}">Retour à la connexion</a>
    </p>
@stop
