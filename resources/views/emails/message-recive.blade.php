<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Email</title>
</head>

<body>
    <p><strong>Recibiste un mensaje de:</strong> {{ $mensaje['nombape'] }}</p>
    <p><strong>Teléfono Fijo:</strong> {{ $mensaje['tlfFijo'] }}</p>
    <p><strong>Celular:</strong> {{ $mensaje['telefono'] }}</p>
    <p><strong>Email:</strong> {{ $mensaje['email'] }}</p>
    <p><strong>Empresa:</strong> {{ $mensaje['empresa'] }}</p>
    <p><strong>Rubro:</strong> {{ $mensaje['rubro'] }}</p>
    <p><strong>RUC:</strong> {{ $mensaje['ruc'] }}</p>
    <p><strong>Cargo:</strong> {{ $mensaje['cargo'] }}</p>
    <p><strong>Cantidad de puestos a buscar:</strong> {{ $mensaje['cntPuestos'] }}</p>
    <p><strong>Tipo de puesto:</strong> {{ $mensaje['tipoPuesto'] }}</p>
    <p><strong>Mensaje:</strong> {{ $mensaje['mensaje'] }}</p>



</body>

</html>