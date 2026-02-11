<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir CV</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f0f2f5; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        input[type="file"] { margin: 1rem 0; display: block; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Subir Curriculum</h2>
        <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="cv" accept=".pdf" required>
            <button type="submit">Procesar con IA y Drive</button>
        </form>
    </div>
</body>
</html>
