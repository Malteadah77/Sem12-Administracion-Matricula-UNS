<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Constancia de Matrícula</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .documento {
            width: 800px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 40px;
            border: 1px solid #ccc;
        }

        .encabezado {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #c4161c;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .encabezado img {
            height: 80px;
            margin-right: 20px;
        }

        .encabezado-texto {
            text-align: left;
        }

        .encabezado-texto h1 {
            margin: 0;
            color: #c4161c;
            font-size: 22px;
        }

        .encabezado-texto p {
            margin: 3px 0;
            font-size: 14px;
        }

        h2 {
            text-align: center;
            color: #c4161c;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .contenido p {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .datos-estudiante {
            margin: 20px 0;
            padding: 15px;
            background-color: #f5f5f5;
        }

        ul {
            margin-left: 30px;
        }

        ul li {
            margin-bottom: 8px;
        }

        .estado {
            margin-top: 25px;
            font-weight: bold;
        }

        .pie {
            margin-top: 50px;
            text-align: center;
            font-size: 14px;
        }

        .pie hr {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="documento">

        <!-- ENCABEZADO -->
        <div class="encabezado">
            <img src="https://upload.wikimedia.org/wikipedia/commons/1/1a/Universidad_Nacional_del_Santa_Logo.png">
            <div class="encabezado-texto">
                <h1>Universidad Nacional del Santa</h1>
                <p>Sistema Académico</p>
                <p>Chimbote – Perú</p>
            </div>
        </div>

        <!-- TITULO -->
        <h2>CONSTANCIA DE MATRÍCULA</h2>

        <!-- CONTENIDO -->
        <div class="contenido">

            <p>
                La Universidad Nacional del Santa deja constancia que el estudiante:
            </p>

            <div class="datos-estudiante">
                <p>
                    <strong>{{ session('estudiante_nombre') }}</strong><br>
                    Código de estudiante: {{ session('estudiante_id') }}
                </p>
            </div>

            <p>
                Se encuentra matriculado en el ciclo académico
                <strong>{{ $matricula->ciclo }}</strong>
                en los siguientes cursos:
            </p>

            <ul>
                @foreach($matricula->cursos as $curso)
                <li>{{ $curso->codigo }} - {{ $curso->nombre }}</li>
                @endforeach
            </ul>

            <p class="estado">
                Estado de matrícula: {{ $matricula->estado }}
            </p>

        </div>

        <!-- PIE -->
        <div class="pie">
            <hr>
            <p>
                Universidad Nacional del Santa<br>
                Chimbote – Perú
            </p>
        </div>

    </div>

</body>

</html>