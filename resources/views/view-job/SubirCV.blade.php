<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="POST" action="{{route('contact')}}">
    @csrf
    <label>Nombre</label><input type="text" placeholder="name" name="name"><br>
    <label for="">APellido</label>
    <label>Archivo</label><input type="file" placeholder="email" name="email"><br>
    <input type="text" placeholder="asunto" name="subject"><br>
    <textarea name="content" cols="30" rows="10" placeholder="mensaje..........."></textarea><br>
    <button>enviar</button>
</form>
@if(session('alert'))
    <script>
        alert("{{ session('alert') }}");
    </script>
@endif


</body>
</html>

