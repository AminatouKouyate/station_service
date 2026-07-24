<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérifier votre adresse e-mail</title>
</head>
<body>
    <h1>Vérification d'adresse e-mail</h1>

    @if (session('status') === 'verification-link-sent')
        <div>Un nouveau lien de vérification a été envoyé à votre adresse e-mail.</div>
    @endif

    <p>Avant de continuer, veuillez vérifier votre e-mail en cliquant sur le lien que nous vous avons envoyé.</p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Renvoyer le lien de vérification</button>
    </form>
</body>
</html>
