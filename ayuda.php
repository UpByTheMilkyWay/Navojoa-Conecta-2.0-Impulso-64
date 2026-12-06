
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda</title>

    <link rel="stylesheet" href="busqueda.css">
    <link rel="stylesheet" href="botones.css">
    <link rel="stylesheet" href="controles-musica.css">

    <style>
        :root {
            --principal: #142B4A;
            --secundario: #F5EEDC;
            --boton: #315B7D;
            --botones: #315B7D;
            --fondo: #FCFAF5;
            --borde: #E5DFD1;
            --blanco: #FFFFFF;
            --texto: #263442;
            --texto-suave: #687582;
            --sombra: 0 4px 12px rgba(20, 43, 74, 0.08);
        }


        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: var(--fondo);
            color: var(--texto);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .ayuda-encabezado {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            padding: 20px 30px;
            background: var(--principal);
            border-bottom: 1px solid var(--borde);
        }

        .ayuda-encabezado img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 10px;
        }

        .ayuda-encabezado h2 {
            margin: 0;
            color: var(--blanco);
            font-size: 22px;
        }

        .ayuda-encabezado p {
            margin: 0;
            color: var(--blanco);
            font-weight: bold;
        }

        .app-frame {
            width: 100%;
            max-width: 560px;
            min-height: 100vh;
            margin: 0 auto;

            display: flex;
            flex-direction: column;

            background: var(--fondo);
            box-shadow: 0 0 28px rgba(20, 43, 74, 0.08);
        }
        #ayuda {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 30px;
            padding-bottom: 110px;
            min-height: calc(100vh - 110px);
            min-width: 0;
        }
        .ayuda-titulo,
        .ayuda-seccion {
            padding: 24px;
            margin-bottom: 20px;
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 15px;
            box-shadow: var(--sombra);
        }

        .ayuda-titulo h1 {
            margin: 0 0 5px;
            color: var(--principal);
            font-size: 30px;
        }

        .ayuda-titulo p {
            margin: 0;
            color: var(--texto-suave);
        }

        .ayuda-seccion h2 {
            margin: 0 0 15px;
            color: var(--principal);
            font-size: 21px;
        }

        .pregunta {
            padding: 12px 0;
            border-bottom: 1px solid var(--borde);
        }

        .pregunta:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .pregunta h3 {
            margin: 0 0 5px;
            font-size: 16px;
            color: var(--principal);
        }

        .pregunta p {
            margin: 0;
            font-size: 14px;
            color: var(--texto-suave);
        }


        .ayuda-contacto p {
            margin: 0 0 12px;
            font-size: 14px;
        }

        .ayuda-contacto a {
            color: var(--boton);
            font-weight: bold;
            transition: 0.3s;
        }

        .ayuda-contacto a:hover {
            color: var(--principal);
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .ayuda-encabezado {
                padding: 15px;
                gap: 12px;
            }

            .ayuda-encabezado img {
                width: 55px;
                height: 55px;
            }

            .ayuda-encabezado h2 {
                font-size: 19px;
            }

            .ayuda-encabezado p {
                font-size: 13px;
            }

            #ayuda {
                padding: 24px;
                padding-bottom: 100px;
            }
        @media (max-width: 600px) {
            #ayuda {
                padding: 14px;
                padding-bottom: 100px;
            }
        }

        @media (max-width: 360px) {
            #ayuda {
                padding: 10px;
                padding-bottom: 100px;
            }
        }

            .ayuda-titulo,
            .ayuda-seccion {
                padding: 18px;
            }

            .ayuda-titulo h1 {
                font-size: 25px;
            }
        }
        .boton-ayuda{
            background: var(--boton);
        }
        

        .barra-lateral .enlace {
            background: transparent;
            transition: background-color 0.3s ease,
                        color 0.3s ease,
                        transform 0.3s ease;
        }

        .barra-lateral .enlace:hover,
        .barra-lateral .enlace.activo {
            background: var(--boton);
            color: white;
        }

        .seccion-video {
            width: 100%;
            padding: 20px 18px;
            min-height: auto;

            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: var(--radio);

            box-shadow: var(--sombra);
            margin-bottom: 28px;
        }

        .video-encabezado {
            width: 100%;

            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;

            gap: 10px;
            margin-bottom: 28px;
            padding: 0;
        }

        .video-encabezado h2 {
            margin: 0;
            text-align: left;

            font-family: cursive;
            color: var(--principal);
        }

        .video-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            margin: 0 0 0 auto;
            padding: 11px 20px;

            background: var(--botones);
            color: white;

            border: 2px solid var(--principal);
            border-radius: 10px;

            font-family: cursive;
            font-size: 14px;
            font-weight: bold;

            cursor: pointer;
            flex-shrink: 0;

            transition:
                background 0.3s ease,
                transform 0.3s ease;
        }

        .video-toggle:hover {
            background: var(--principal);
            transform: translateY(-2px);
        }

        .video-toggle:active,
        .video-toggle[aria-expanded="true"] {
            background: var(--principal);
            color: white;
            border-color: var(--principal);
        }

        .video-contenedor {
            width: 100%;
        }

        .video-contenedor video {
            display: block;

            width: 100%;
            max-height: 480px;

            object-fit: contain;
            background: #000;

            border-radius: 14px;
        }


        .video-contenedor[hidden] {
            display: none;
        }

        @media (max-width: 600px) {

            .seccion-video {
                padding: 16px 12px;
            }

            .video-encabezado {
                margin-bottom: 23px;
                gap: 8px;
            }

            .video-encabezado h2 {
                font-size: 19px;
            }

            .video-toggle {
                padding: 9px 15px;
                font-size: 12px;
            }

            .video-contenedor video {
                max-height: 300px;
            }

        }
        .seccion-video {
            width: 100%;
            padding: 20px 18px;

            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 16px;
            box-shadow: 0 3px 14px rgba(20, 43, 74, 0.08);
            margin-bottom: 28px;
        }

    </style>
</head>

<body>

<div class="app-frame">

    <header class="ayuda-encabezado">
        <img src="imagenes/Cbtis64.png"
             alt="Logo del CBTis No. 64">
        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
        </div>
    </header>

    <main id="ayuda">

        <section class="ayuda-titulo">
            <h1>Ayuda??</h1>
            <p>Consulta video tutoriales para obtener ayuda al momento de realizar tramites en linea</p>
        </section>

        <!--<section class="ayuda-seccion">

            <h2>Preguntas</h2>

            !--<div class="pregunta">
                <h3>¿Qué es el PAEC?</h3>
                <p><b>Programa Aula, Escuela, Comunidad:</b> es un programa dirigido
                    hacia la comunidad desarrollado por la DGTis, donde cada año
                    evalúan distintas problematicas en la comunidad y solucionarlas
                    con apoyo de las escuelas y alumnos.
                    <ol type="I" style="color: #687582;">
                        <li>2026 - 2027: Ayuda Digital</li>
                        <li>2025 - 2026: ...</li>
                        <li>2024 - 2025: ...</li>
                    </ol>
                </p>
            </div>
            <div class="pregunta">
                <h3>¿Qué es Acerca?</h3>
                <p>Es un apartado dirigido hacia 5to A Programación,
                    con la finalidad de prestar creditos al grupo.</p>
            </div>
            <div class="pregunta">
                <h3>¿Cómo puedo utilizar la App?</h3>
                <p>Al entrar a la app, tendras distintas opciones y ayudas
                    para navagar y solicitar tramites en línea de manera Segurida,
                    sin riesgo de exponer información sencible.</p>
            </div>

            <div class="pregunta">
                <h3>¿Necesito crear un cuenta para utilizarla?</h3>
                <p>La app no requiere de un inicio de seccion ni contraseña, requiere de un identificardor
                    para recomendaciones. <param name="" value=""></p>
            </div>

            <div class="pregunta">
                <h3>¿Cómo regreso al inicio?</h3>
                <p>Selecciona Inicio en la barra de navegación ubicada en la parte inferior de la página.</p>
            </div>

            <div class="pregunta">
                <h3>¿Las Herramientas tiene algún costo?</h3>
                <p>Nuestra Aplicación es gratitua a todo usuario sin costo alguno
                    incluyendo nustras herramientas.</p>
            </div>

            <div class="pregunta">
                <h3>¿Qué hago si una opción no funciona?</h3>
                <p>Comprueba tu conexión y vuelve a intentarlo. Si el problema continúa, comunícalo al responsble de la practica.</p>
            </div>

        </section>

        <section class="ayuda-seccion ayuda-contacto">

            <h3>Como puedo utilizar un Codigo QR?</3>
            <br>
            <p style="color: var(--texto-sueve);">sin codigo qr por el momento</p>
            <br>

            
            <video controls width="100%">
                <source src="tutoriales/LooksStars.mp4" type="video/mp4">
            </video>

            <p>Si necesitas más información, consulta las redes socialesoficiales del plantel desde el apartado Perfil.</p>
            <p><a href="perfil.php">Consultar redes sociales</a></p>
        </section>
    </main>-->


<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Consultar tu Acta de Nacimiento?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>

    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/actastuto.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>

<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Consultar tu CURP?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/curptuto.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>

<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Crear una Cuenta de Gmail?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/gmail.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>

<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Consultar tu Numero de Seguridad Social?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/nss.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>

<!--<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Puedo Consultar mi Recibo de CFE?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/cfe.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>-->

<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como puedo Crear un curriculum</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/cvtuto.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>
<!--
<section class="seccion-video">
    <div class="video-encabezado">
        <h2>Como Puedo Calcular mi Consumo de Energia?</h2>
        <button type="button"
                class="video-toggle"
                aria-expanded="false">
            Ver Tutorial
        </button>
    </div>
    <div class="video-contenedor" hidden>
        <video controls preload="metadata">
            <source src="tutoriales/calculadora.mp4" type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>-->

<!--
<div class="reproductor-flotante" id="reproductor">

    <button
        type="button"
        class="reproductor-toggle"
        id="reproductorToggle"
        aria-expanded="false"
        aria-controls="controlesMusica">
        ›
    </button>

    <div class="controles-musica" id="controlesMusica">

        <details class="volumen-menu">
            <summary
                class="boton-volumen"
                aria-label="Mostrar volumen"
                title="Volumen">
                🔊
            </summary>
            <div class="panel-volumen">
                <label for="volumenMusica"></label>
                <input
                    type="range"
                    id="volumenMusica"
                    min="0"
                    max="1"
                    step="0.01"
                    value="0.3">
            </div>
        </details>
        <div class="botones-musica">
            <button id="btnAnterior" type="button"
                aria-label="Canción anterior" title="Anterior">
                ⏮
            </button>
            <button id="btnMusica" type="button"
                aria-label="Reproducir música" title="Play / Pausa">
                ▶
            </button>
            <button id="btnSiguiente" type="button"
                aria-label="Siguiente canción" title="Siguiente">
                ⏭
            </button>
        </div>
    </div>
</div>-->

    <div class="menu-extra" id="menuExtra">

    <button type="button"
            class="menu-extra-toggle"
            id="menuExtraToggle"
            aria-expanded="false"
            aria-controls="menuExtraOpciones">

        <span class="texto-menu"></span>
        <span class="flecha">☪</span>
    </button>

    <div class="menu-extra-opciones" id="menuExtraOpciones">

        <a href="acerca.php">
            ✮ Acerca
        </a>

        <a href="ayuda.php">
             Ayuda
        </a>

        <a href="index.php?cerrar=1">
             Cerrar sesión
        </a>

    </div>

</div>

    <aside class="barra-lateral" id="barraLateral">
        <nav class="menu">
            <a href="index.php" class="enlace">
                <span class="icono">⌂</span>
                <span class="texto">Inicio</span>
            </a>
            <a href="tramites.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Trámites</span>
            </a>
            <a href="comunidad.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Comunidad</span>
            </a>
            <a href="herramientas.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Herramientas</span>
            </a>
            <a href="perfil.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Perfil</span>
            </a>
        </nav>
    </aside>
</div>
<script src="botones.js"></script>
<script src="musica.js"></script>

<script>

const botonesVideo = document.querySelectorAll(".video-toggle");

botonesVideo.forEach(function(boton) {

    boton.addEventListener("click", function() {

        const seccion = boton.closest(".seccion-video");
        const contenidoVideo = seccion.querySelector(".video-contenedor");
        const video = contenidoVideo.querySelector("video");

        const estaVisible = !contenidoVideo.hidden;

        contenidoVideo.hidden = estaVisible;

        boton.textContent = estaVisible
            ? "Ver Tutorial"
            : "Ocultar";

        boton.setAttribute(
            "aria-expanded",
            String(!estaVisible)
        );

        // Detener el video al ocultarlo
        if (estaVisible) {
            video.pause();
        }

    });

});

</script>
</body>
</html>
