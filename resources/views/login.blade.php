<!DOCTYPE html>
<html>

<head>
    <title>Login UNS</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <div class="header">
        <img src="https://registro.uns.edu.pe/encuesta/faces/javax.faces.resource/images/logo_blanco_edit.png;jsessionid=E1JSs6FzOCq37pukMUT0nTpK5sBYP7b9-xHhSJav.srv-registro">
        <h1>Sistema de Matrícula Académica</h1>
    </div>

    <div class="container">
        <h2>Ingreso Institucional</h2>

        @if(session('error'))
        <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <label>Código de Estudiante</label>
            <input type="text" name="codigo" required>

            <label>Contraseña</label>
            <input type="password" name="password">

            <button type="submit">Ingresar</button>
        </form>
    </div>

</body>

</html>