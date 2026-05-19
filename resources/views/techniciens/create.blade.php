<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="/techniciens/store" method="post">
        {{--  nom, telephone, email, specialite --}}
        @csrf
        Nom: 
        <input type="text" name="nom"/>
        Tel: 
        <input type="text" name="tel"/>
        Email:
        <input type="email" name="email"/>
        specialite:
        <input type="text" name="spect"/>
        <button>Submit</button>
    </form>
</body>
</html>