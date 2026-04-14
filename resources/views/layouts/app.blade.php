
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <!-- Hace que la página sea adaptable a celular -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Copix Papelería y Más</title>

    <!-- Bootstrap (diseño moderno listo) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        /* Fondo general */
        body {
            background: #f8f9fa;
        }

        /* Color azul principal */
        .bg-copix {
            background-color: #0B50B5;
        }

        /* Botón principal rojo */
        .btn-copix {
            background-color: #D92C09;
            color: white;
        }

        .btn-copix:hover {
            background-color: #b82207;
        }

        /* Texto rojo */
        .text-copix {
            color: #D92C09;
        }
    </style>

</head>
<body>

    <!-- Aquí irá el menú -->
    @include('components.navbar')

    <!-- Aquí cambia el contenido de cada página -->
    <div class="container mt-3">
        @yield('content')
    </div>

    <!-- Pie de página -->
    @include('components.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>