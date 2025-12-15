<!DOCTYPE html>
<html>

<head>
    <title>Matrícula Académica</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <div class="header">
        <img src="https://registro.uns.edu.pe/encuesta/faces/javax.faces.resource/images/logo_blanco_edit.png;jsessionid=E1JSs6FzOCq37pukMUT0nTpK5sBYP7b9-xHhSJav.srv-registro">
        <h1>Matrícula Académica</h1>
    </div>

    <div class="container">

        <h2>Selección de Cursos</h2>

        @if(session('error'))
        <div class="error">
            <strong>Error en el curso:</strong>
            {{ session('error')['curso'] }} <br>
            Motivo: {{ session('error')['mensaje'] }}
        </div>
        @endif


        <form method="POST" action="/matricula">
            @csrf

            @foreach($cursos as $curso)
            <div>
                <label>
                    <input type="checkbox" name="cursos[]" value="{{ $curso->codigo }}">
                    <strong>{{ $curso->codigo }}</strong> - {{ $curso->nombre }} <br>
                    Cupos: {{ $curso->cupos }} |
                    Horario: {{ $curso->horario }}
                </label>
            </div>
            <hr>
            @endforeach

            <button type="submit">Registrar Matrícula</button>
        </form>

        <br>
        <a href="/dashboard">← Volver al panel</a>

    </div>

</body>

</html>