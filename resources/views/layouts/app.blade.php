<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PetLab - @yield('titulo')</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: #fff; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; }
        .btn { display: inline-block; padding: 6px 12px; background: #2c3e50; color: #fff;
               border: none; border-radius: 4px; text-decoration: none; cursor: pointer; }
        .btn-rojo { background: #c0392b; }
        .exito { background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: #c0392b; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>🐾 PetLab</h1>

    {{-- Mensaje de éxito después de insertar, actualizar o eliminar --}}
    @if (session('exito'))
        <div class="exito">{{ session('exito') }}</div>
    @endif

    @yield('contenido')
</body>
</html>