<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <div class="header">
        <img src="https://registro.uns.edu.pe/encuesta/faces/javax.faces.resource/images/logo_blanco_edit.png;jsessionid=E1JSs6FzOCq37pukMUT0nTpK5sBYP7b9-xHhSJav.srv-registro">
        <h1>Panel del Estudiante</h1>
    </div>

    <div class="container">

        @if(session('success'))
        <div class="success">{{ session('success') }}</div>
        @endif

        <h2>Bienvenido</h2>

        <p>
            <strong>{{ session('estudiante_nombre') }}</strong><br>
            Código: {{ session('estudiante_id') }}
        </p>

        <ul>
            <li><a href="/matricula">Matrícula académica</a></li>
            <li><a href="/historial">Historial de cursos</a></li>
            <li><a href="/constancia">Descargar constancia</a></li>
            <li><a href="/logout">Cerrar sesión</a></li>
        </ul>

    </div>

</body>

</html>