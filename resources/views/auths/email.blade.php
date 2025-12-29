<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>Document</title>
   {{-- <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css')}}">
   <link rel="stylesheet" href="{{ asset('bootstrap/fontawesome-free/css/all.css') }}" />
   <link rel="stylesheet" href="{{ asset('bootstrap/css/stylelogin.css')}}"> --}}
</head>
<body>
   <h1>Votre requete de reinitialisation de mot de passe</h1>
   <p>Votre token est <strong class="text-primary">{{ $token}}</strong></p>
   <p>Veuillez copier votre token et le coller dans le formulaire de reinitialisation</p>
   {{-- <a href="{{ url('/reset-password/' . $token) }}">Réinitialiser mon mot de passe</a> --}}
</body>
</html>