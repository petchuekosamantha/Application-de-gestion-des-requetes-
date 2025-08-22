<!DOCTYPE html>
<html>
<head>
    <title>Invitation à rejoindre notre site</title>
</head>
<body>
    <h1>Vous avez été invité à rejoindre notre site !</h1>
    <p>Cliquez sur le lien ci-dessous pour créer votre compte et devenir un administrateur :</p>
    <a href="{{ route('invite.accept', ['token' => $token]) }}">se connecter</a>
    <p>Ce lien est valide pour 7 jours.</p>
</body>
</html>