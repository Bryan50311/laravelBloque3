<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            width: 300px;
            margin: 0 auto;
            box-shadow: 2px 2px 12px rgba(0,0,0,0.1);
        }
        .precio {
            color: green;
            font-size: 1.5em;
            font-weight: bold;
        }
        .volver {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>{{ $producto['nombre'] }}</h2>
        <p><strong>ID:</strong> {{ $producto['id'] }}</p>
        <p><strong>Categoría:</strong> {{ $producto['categoria'] }}</p>
        <p><strong>Stock disponible:</strong> {{ $producto['stock'] }}</p>
        <p class="precio">${{ number_format($producto['precio'], 2) }}</p>
    </div>

    <a href="/catalogo" class="volver">← Volver al catálogo</a>

</body>
</html>
