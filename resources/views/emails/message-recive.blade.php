<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mensaje recibido</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">

  @php
    $nombreCompleto = explode(' ', $mensaje['nombape']);
    $saludo = $nombreCompleto[0] . (isset($nombreCompleto[1]) ? ' ' . $nombreCompleto[1] : '');
  @endphp

  <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 20px;">
    
    <tr>
      <td style="text-align: center; padding-bottom: 20px;">
        <h2 style="color: #333;">Hola, {{ $saludo }}</h2>
        <p style="color: #555;">Hemos recibido tu solicitud correctamente.</p>
      </td>
    </tr>

    <tr><td><hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;"></td></tr>

    <tr>
      <td>
        <p><strong>Nombre completo:</strong> {{ $mensaje['nombape'] }}</p>
        <p><strong>Email:</strong> {{ $mensaje['email'] }}</p>
        <p><strong>Teléfono fijo:</strong> {{ $mensaje['tlfFijo'] ?? 'No proporcionado' }}</p>
        <p><strong>Celular:</strong> {{ $mensaje['telefono'] }}</p>
      </td>
    </tr>

    <tr><td><hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;"></td></tr>

    <tr>
      <td>
        <p><strong>Empresa:</strong> {{ $mensaje['empresa'] }}</p>
        <p><strong>Rubro:</strong> {{ $mensaje['rubro'] }}</p>
        <p><strong>RUC:</strong> {{ $mensaje['ruc'] }}</p>
        <p><strong>Cargo:</strong> {{ $mensaje['cargo'] }}</p>
      </td>
    </tr>

    <tr><td><hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;"></td></tr>

    <tr>
      <td>
        <p><strong>Cantidad de puestos a buscar:</strong> {{ $mensaje['cntPuestos'] }}</p>
        <p><strong>Tipo de puesto:</strong> {{ $mensaje['tipoPuesto'] }}</p>
      </td>
    </tr>

    <tr><td><hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;"></td></tr>

    <tr>
      <td>
        <p><strong>Mensaje:</strong></p>
        <p style="background-color:#f0f0f0; padding: 10px; border-radius: 4px;">{{ $mensaje['mensaje'] }}</p>
      </td>
    </tr>

    <tr><td><hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;"></td></tr>

    <tr>
      <td style="text-align: center; padding: 10px 0;">
        <p style="font-style: italic; color: #666;">Seguiremos mejorando para ti.</p>
      </td>
    </tr>

    <tr>
      <td style="text-align: center; padding-top: 10px; font-size: 12px; color: #999;">
        <p>Este correo fue generado automáticamente, no es necesario responder.</p>
        <p>© {{ date('Y') }} IBHUNTER - Todos los derechos reservados.</p>
      </td>
    </tr>
  </table>

</body>
</html>
