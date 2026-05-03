<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Primera Vista</title>
</head>
<body>
    <h1>¡Hola, {{ $nombre }}!</h1>
    
    <p>Tu fecha de nacimiento es: {{ $fecha_nacimiento }}</p>

    <h2>Tus comidas favoritas son:</h2>
    <ul>
        @foreach($comidas_favoritas as $comida)
            <li>{{ $comida }}</li>
        @endforeach
    </ul>
</body>
</html>
