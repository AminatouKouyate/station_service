<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer le mot de passe</title>
</head>
<body>
    <h1>Confirmer le mot de passe</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/confirm-password') }}">
        @csrf

        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required autofocus>

        <button type="submit">Confirmer</button>
    </form>
</body>
</html>
