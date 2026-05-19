<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        Les Techniciens: 
        @foreach ($techniciens as $t)
            <p>{{ $t->nom }}: {{ $t->telephone }}</p> 
            <form action="/technicien/delete/{{ $t->id }}" method="post">
                @method('DELETE')
                @csrf
                <button>Supprimer</button>
            </form>
            <a href="/technicien/update/{{ $t->id }}">Modifier</a>
        @endforeach

    </div>
</body>
</html>