<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IBhunters</title>
    <style>
        /* Estilo básico para visualización */
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; }
        .login-container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .5rem; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #071e40; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0a2a5a; }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <form action="#" method="POST">

            <div class="form-group">
                <label for="username">Correo Electrónico:</label>
                <input type="email" id="username" name="email" required placeholder="usuario@email.com">
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="********">
            </div>

            <button type="submit">Ingresar</button>

            <p style="font-size: 0.8rem; text-align: center; margin-top: 1rem;">
                <a href="#">¿Olvidaste tu contraseña?</a>
            </p>
        </form>
    </div>

</body>
</html>
