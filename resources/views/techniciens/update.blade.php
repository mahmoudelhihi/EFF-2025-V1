<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    {{-- <form action="/technicien/update/{{ $t->id }}" method="post"> --}}
    <form action="{{ route('modify', $t->id) }}" method="post">
        {{--  nom, telephone, email, specialite --}}
        @csrf
        Nom: 
        <input type="text" name="nom" value="{{ $t->nom }}" />
        Tel: 
        <input type="text" name="tel" value="{{ $t->telephone }}" />
        Email:
        <input type="email" name="email" value="{{ $t->email }}" />
        specialite:
        <input type="text" name="spect" value="{{ $t->specialite }}" />
        <button>Submit</button>
    </form>
</body>
</html>