<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <style>
    @font-face {
        font-family: 'DejaVu Sans';
        src: url("{{ storage_path('fonts/DejaVuSans.ttf') }}") format('truetype');
    }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 14px;
    }
</style>
</head>
<body>
    <h1>Prueba PDF con Dompdf</h1>
    <p>Esto es una prueba para verificar que las letras no salgan pegadas.</p>
    <p>Caracteres especiales: áéíóú ñ ü ¿¡</p>
</body>
</html>
