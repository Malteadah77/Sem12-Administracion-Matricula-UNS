<!DOCTYPE html>
<html>

<head>
    <title>Historial Académico</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <div class="header">
        <img src="https://registro.uns.edu.pe/encuesta/faces/javax.faces.resource/images/logo_blanco_edit.png;jsessionid=E1JSs6FzOCq37pukMUT0nTpK5sBYP7b9-xHhSJav.srv-registro">
        <h1>Historial Académico</h1>
    </div>

    <div class="container">

        <h2>Cursos Matriculados</h2>

        @if($matriculas->isEmpty())
        <p>No registra matrículas.</p>
        @endif

        @foreach($matriculas as $matricula)
        <h3>Ciclo {{ $matricula->ciclo }}</h3>
        <p>Estado: <strong>{{ $matricula->estado }}</strong></p>

        <ul>
            @foreach($matricula->cursos as $curso)
            <li>
                {{ $curso->codigo }} - {{ $curso->nombre }}
            </li>
            @endforeach
        </ul>

        <hr>
        @endforeach

        <a href="/dashboard">← Volver al panel</a>

    </div>

</body>

</html>