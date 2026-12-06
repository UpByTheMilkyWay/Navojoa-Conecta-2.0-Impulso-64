
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herramientas - NAVOJOA CONECTA 2.0</title>

    <link rel="stylesheet" href="busqueda.css">
    <link rel="stylesheet" href="botones.css">
    <link rel="stylesheet" href="controles-musica.css">

    <style>
        :root {
            --principal: #142B4A;
            --secundario: #F5EEDC;
            --botones: #315B7D;
            --fondo: #FCFAF5;
            --blanco: #FFFFFF;
            --texto: #333333;
            --texto-suave: #687586;
            --borde: #DCE2E8;
            --sombra: 0 4px 12px rgba(20, 43, 74, .08);
        }

        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding-bottom: 100px;
            background: var(--fondo);
            color: var(--texto);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .herramientas-encabezado {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            padding: 20px 30px;
            background: var(--principal);
            border-bottom: 1px solid #DED8C9;
        }

        .herramientas-encabezado img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .herramientas-encabezado h2 {
            margin: 0;
            color: var(--blanco);
            font-size: 22px;
        }

        .herramientas-encabezado p {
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

            #herramientas {
                width: 100%;
                max-width: 100%;
                padding: 30px;
                min-height: calc(100vh - 110px);
                min-width: 0;
            }

        .herramientas-titulo {
            padding: 24px;
            margin-bottom: 25px;
            background: var(--blanco);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            box-shadow: var(--sombra);
        }

        .herramientas-titulo h1 {
            margin: 0 0 5px;
            color: var(--principal);
            font-size: 30px;
        }

        .herramientas-titulo p {
            margin: 0;
            color: var(--texto-suave);
        }

        /* CUADRÍCULA */

        .herramientas-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .herramienta-tarjeta {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            min-width: 0;
            padding: 20px;
            text-align: center;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 18px;
            box-shadow: var(--sombra);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .herramienta-tarjeta:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 20px rgba(20, 43, 74, .14);
        }

        /* NOMBRE */

        .herramienta-nombre {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 75px;
            padding: 12px;
            margin-bottom: 18px;
            color: var(--principal);
            background: var(--blanco);
            border: 1px solid #DED8C9;
            border-radius: 14px;
            font-size: 19px;
            font-weight: bold;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .herramienta-tarjeta .descripcion {
            margin: 0 0 18px;
            color: var(--texto-suave);
            font-size: 14px;
            line-height: 1.7;
        }

        /* ENLACES */

        .herramienta-enlace {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 45px;
            margin-top: auto;
            padding: 10px 20px;
            background: var(--botones);
            border: 1px solid var(--botones);
            border-radius: 12px;
            color: var(--blanco);
            font-weight: bold;
            text-align: center;
            transition: .25s ease;
        }

        .herramienta-enlace:hover {
            background: var(--principal);
            border-color: var(--principal);
            transform: translateY(-3px);
            box-shadow: 0 5px 12px rgba(20, 43, 74, .15);
        }

        .juego-tarjeta {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: stretch;
            gap: 25px;
            min-height: 330px;
            padding: 25px;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 18px;
            box-shadow: var(--sombra);
        }

        .juego-informacion {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            min-width: 0;
            padding: 10px;
            text-align: center;
        }

        .juego-informacion h2 {
            margin: 0;
            color: var(--principal);
            font-size: 28px;
        }

        .juego-boton {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 150px;
            padding: 25px;
            background: var(--botones);
            border: 1px solid var(--botones);
            border-radius: 16px;
            color: var(--blanco);
            font-size: 27px;
            font-weight: bold;
            text-align: center;
            transition: .25s ease;
        }

        .juego-boton:hover {
            background: var(--principal);
            transform: translateY(-4px);
            box-shadow: 0 7px 15px rgba(20, 43, 74, .18);
        }

        .juego-imagen {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            min-height: 260px;
            padding: 15px;
            background: var(--blanco);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            overflow: hidden;
        }

        .juego-imagen img {
            display: block;
            width: 100%;
            max-width: 400px;
            max-height: 290px;
            object-fit: contain;
            border-radius: 20px;
        }

        /* AYUDA FLOTANTE */

        .herramientas-ayuda {
            position: fixed;
            right: 20px;
            bottom: 95px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: var(--botones);
            color: var(--blanco);
            border-radius: 50%;
            font-size: 23px;
            font-weight: bold;
            box-shadow: var(--sombra);
            z-index: 200;
            transition: .25s ease;
        }

        .herramientas-ayuda:hover {
            background: var(--principal);
            transform: translateY(-4px);
        }

        .herramienta-enlace:focus-visible,
        .juego-boton:focus-visible,
        .herramientas-ayuda:focus-visible {
            outline: 2px solid var(--principal);
            outline-offset: 3px;
        }

        @media (max-width: 768px) {
            .herramientas-encabezado {
                padding: 15px;
                gap: 12px;
            }

            .herramientas-encabezado img {
                width: 55px;
                height: 55px;
            }

            .herramientas-encabezado h2 {
                font-size: 19px;
            }

            .herramientas-encabezado p {
                font-size: 13px;
            }

            #herramientas {
                padding: 24px;
            }

            .herramientas-titulo {
                padding: 18px;
            }

            .herramientas-titulo h1 {
                font-size: 25px;
            }

            .herramientas-grid {
                gap: 12px;
            }

            .herramienta-tarjeta {
                padding: 15px 10px;
            }

            .herramienta-nombre {
                min-height: 70px;
                padding: 8px;
                font-size: 15px;
            }

            .herramienta-tarjeta .descripcion {
                font-size: 13px;
            }

            .herramienta-enlace {
                padding: 9px 10px;
                font-size: 13px;
            }

            .juego-tarjeta {
                grid-template-columns: 1fr;
                gap: 15px;
                padding: 15px;
            }

            .juego-boton {
                min-height: 110px;
                font-size: 24px;
            }

            .juego-imagen {
                min-height: 200px;
            }

            .juego-imagen img {
                max-height: 230px;
            }

            .herramientas-ayuda {
                bottom: 85px;
                right: 15px;
            }
        }

        @media (max-width: 380px) {
            #herramientas {
                padding: 10px;
            }

            .herramientas-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .herramienta-tarjeta {
                padding: 15px;
            }

            .herramienta-nombre {
                font-size: 16px;
            }

            .herramienta-tarjeta .descripcion {
                font-size: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition: none !important;
                animation: none !important;
            }
        }
        @media (max-width: 600px) {
            #herramientas {
                padding: 14px;
            }
        }
        /* CURRÍCULUM OCUPA TODO EL ESPACIO */
.herramienta-tarjeta:first-child {
    grid-column: 1 / -1;
}
    </style>
</head>

<body>

<div class="app-frame">

    <header class="herramientas-encabezado">
        <img src="imagenes/Cbtis64.png"
             alt="Logo del CBTis No. 64">
        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
        </div>
    </header>
    <main id="herramientas">

        <section class="herramientas-titulo">
            <h1>Somos Toros</h1>
            <p>Pequeñas apps de prueba para ayudarte en tu dia a dia</p>
        </section>

        <section class="herramientas-grid"
                 aria-label="Herramientas disponibles">

            <article class="herramienta-tarjeta">

                <div class="herramienta-nombre">
                    Crea tu currículum
                </div>

                <p class="descripcion">
                    Organiza tu información para preparar tu currículum.
                </p>

<a href="index.php?visita=curriculum"
   class="herramienta-enlace">
    Abrir herramienta
</a>
            </article>

            <!--<article class="herramienta-tarjeta">

                <div class="herramienta-nombre">
                    Calcula tu consumo de energía
                </div>

                <p class="descripcion">
                    Consulta el apartado para calcular tu consumo eléctrico.
                </p>

               <a href="index.php?visita=cfe"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="herramienta-enlace">
                    Abrir calculadora
                </a>

            </article>-->

            <article class="juego-tarjeta">

                <div class="juego-informacion">

                    <h2>Conoce de Tramites</h2>

                    <a href="index.php?visita=juego"
   class="juego-boton">
    Ingresar
</a>

                </div>

                <div class="juego-imagen">
                    <img src="imagenes/juego.jpeg"
                         alt="Imagen decorativa del juego"
                         onerror="this.style.display='none';">
                </div>

            </article>

        </section>
    </main>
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
</div>

-->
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
                <span class="texto" style="font-family:cursive;">Inicio</span>
            </a>
            <a href="tramites.php" class="enlace">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Trámites</span>
            </a>
            <a href="comunidad.php" class="enlace">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Comunidad</span>
            </a>
            <a href="herramientas.php" class="enlace activo">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Herramientas</span>
            </a>
            <a href="perfil.php" class="enlace">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Perfil</span>
            </a>
        </nav>
    </aside>
</div>
<script src="botones.js"></script>
<script src="musica.js"></script>
</body>
</html>
