<?php

$redes = [

    "Facebook" => [
        "icono" => "imagenes/facebook.jpg",
        "url" => "https://www.facebook.com/cbtis64"
    ],

    "Instagram" => [
        "icono" => "imagenes/instagram.jpg",
        "url" => "https://www.instagram.com/lavozdelostoros/"
    ],

    "YouTube" => [
        "icono" => "imagenes/youtube.jpg",
        "url" => "https://www.youtube.com/@Impulso64Tecnolog%C3%ADaalAlcance"
    ],

    "TikTok" => [
        "icono" => "imagenes/tiktok.jpg",
        "url" => "https://www.tiktok.com/@cbtis.64"
    ]

];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perfil - CBTis No. 64</title>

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

            --sombra: 0 4px 12px rgba(20, 43, 74, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--fondo);
            color: var(--texto);
            line-height: 1.6;
            overflow-x: hidden;
            padding-bottom: 90px;
        }

        a {
            text-decoration: none;
        }

        #inicio {
    min-height: 300px;

    background:
        var(--principal)
        url("imagenes/banner.jpeg")
        center/cover no-repeat;

    border-radius: 15px;
}

        .perfil-encabezado {
            display: flex;
            align-items: center;
            gap: 18px;

            width: 100%;
            padding: 20px 30px;

            background: var(--principal);
            color: white;
        }

        .perfil-encabezado img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 10px;                
            flex-shrink: 0;
        }

        .perfil-encabezado h2 {
            color: white;
            font-size: 22px;
        }

        .perfil-encabezado p {
            color: white;
            font-weight: bold;
            font-size: 13px;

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

        #perfil {
            width: 100%;
            max-width: 100%;
            padding: 30px;
            min-height: calc(100vh - 110px);
            min-width: 0;
        }
        .perfil-titulo {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 20px;
            padding: 20px;
            margin-bottom: 25px;

            background: var(--blanco);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            box-shadow: var(--sombra);
        }

        .logo-institucion {
            width: 95px;
            height: 95px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .perfil-titulo-informacion {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .perfil-titulo h2 {
            margin-bottom: 5px;
            color: var(--principal);
            font-size: 25px;
        }


        .perfil-titulo h1 {
            margin-bottom: 5px;
            color: var(--principal);
            font-size: 30px;
        }

        .perfil-titulo p {
            color: var(--texto-suave);
        }

        .perfil-institucion {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0;
            margin-bottom: 25px;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            box-shadow: var(--sombra);
            text-align: center;
            overflow: hidden;
        }

        .perfil-institucion img {
            width: 100%;
            height: 350px;

            margin: 0 0 15px;
            padding: 0;

            object-fit: cover;
            border: none;
            border-radius: 0;
        }

        .perfil-institucion img {
            width: 100%;
            max-width: 100%;
            height: 280px;

            margin-bottom: 20px;
            padding: 0;

            object-fit: contain;

            background: transparent;
            border: none;
            border-radius: 10px;
        }

        .perfil-institucion h2 {
            margin-bottom: 5px;
            color: var(--principal);
            font-size: 25px;
        }

        .perfil-institucion p {
            color: var(--texto-suave);
        }

        .perfil-redes {
            width: 100%;
            min-width: 0;
            padding: 25px;
            margin-bottom: 25px;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            box-shadow: var(--sombra);
        }

        .perfil-redes h2 {
            margin-bottom: 20px;
            color: var(--principal);
            font-size: 22px;
        }

        .perfil-redes p {
            color: var(--texto);
            line-height: 1.8;
        }

        .perfil-red {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 15px;
            margin-top: 12px;
            background: var(--fondo);
            border: 1px solid #DED8C9;
            border-radius: 12px;
            transition: transform 0.3s ease,
            box-shadow 0.3s ease;
        }

        .perfil-red:hover {
            transform: translateY(-3px);
            box-shadow: var(--sombra);
        }

        .perfil-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 12px;

            overflow: hidden;
        }

        .perfil-icono img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            border: none;
            border-radius: 11px;
        }
        .perfil-nombre {
            flex: 1;
            min-width: 0;

            color: var(--principal);
            font-weight: bold;
        }


        .perfil-red a {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 18px;

            background: var(--botones);
            border: 1px solid var(--botones);
            border-radius: 9px;

            color: white;
            text-align: center;
            font-weight: bold;

            transition: 0.3s ease;
            flex-shrink: 0;
        }

        .perfil-red a:hover {
            background: var(--principal);
            border-color: var(--principal);
            transform: translateY(-2px);
        }


        .perfil-red .inhabilitado {
            display: inline-block;

            padding: 9px 14px;

            background: #E1E5E9;
            border: 1px solid var(--borde);
            border-radius: 9px;

            color: var(--texto-suave);
            text-align: center;

            cursor: not-allowed;
            white-space: nowrap;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {

            .perfil-encabezado {
                padding: 15px 18px;
                gap: 12px;
            }

            .perfil-encabezado img {
                width: 58px;
                height: 58px;
            }

            .perfil-encabezado h2 {
                font-size: 19px;
            }

            .perfil-encabezado p {
                font-size: 12px;
            }

            #perfil {
                padding: 24px;
            }

            .perfil-titulo {
                gap: 14px;
                padding: 16px;
            }

            .logo-institucion {
                width: 75px;
                height: 75px;
            }

            .perfil-titulo h2 {
                font-size: 21px;
            }

            .perfil-institucion {
                padding: 25px 15px;
            }

            .perfil-redes {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .perfil-titulo {
                gap: 12px;
                padding: 14px;
            }

            .logo-institucion {
                width: 65px;
                height: 65px;
            }

            .perfil-titulo h2 {
                font-size: 19px;
            }

            body {
                padding-bottom: 80px;
            }

            #perfil {
                padding: 14px;
            }

            .perfil-encabezado {
                padding: 12px;
            }

            .perfil-encabezado img {
                width: 50px;
                height: 50px;
            }

            .perfil-encabezado h2 {
                font-size: 17px;
            }

            .perfil-encabezado p {
                font-size: 11px;
            }

            .perfil-titulo {
                padding: 18px;
            }

            .perfil-titulo h1 {
                font-size: 24px;
            }

            .perfil-institucion img {
                width: 340px;
                height: 120px;
            }

            .perfil-institucion h2 {
                font-size: 21px;
            }

            .perfil-redes {
                padding: 15px;
            }

            .perfil-redes h2 {
                font-size: 19px;
            }

            .perfil-red {
                gap: 9px;
                padding: 10px;
            }

            .perfil-icono {
                width: 38px;
                height: 38px;
            }

            .perfil-icono img {
                width: 100%;
                height: 100%;
            }

            .perfil-nombre {
                font-size: 13px;
            }

            .perfil-red a,
            .perfil-red .inhabilitado {
                padding: 8px 10px;
                font-size: 12px;
            }

        }

        @media (max-width: 350px) {

            .perfil-red {
                flex-wrap: wrap;
            }

            .perfil-nombre {
                min-width: 100px;
            }

            .perfil-red a,
            .perfil-red .inhabilitado {
                margin-left: auto;
            }
        }

        :focus-visible {
            outline: 2px solid var(--botones);
            outline-offset: 3px;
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

        @media (max-width: 360px) {
            #perfil {
                padding: 10px;
            }
        }

    </style>

</head>

<body>

<div class="app-frame">

    <header class="perfil-encabezado">

        <img src="imagenes/Cbtis64.png"
             alt="Logo del CBTis No. 64">

        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
        </div>

    </header>

    <main id="perfil">

<section class="perfil-titulo">

    <img
        src="imagenes/LogoSilverLining.png"
        alt="Logo del CBTis No. 64"
        class="logo-institucion"
    >

    <div class="perfil-titulo-informacion">
        <h2>CBTis No. 64</h2>
        <p>Centro de Bachillerato Tecnológico Industrial y de Servicios No. 64</p>
    </div>

</section>

        <section id="inicio">
        </section>
<br>
        <!-- INFORMACIÓN INSTITUCIONAL 
        <section class="perfil-institucion">

            <img src="imagenes/banner.jpeg"
                 alt="Escudo del CBTis No. 64">

           <h2>CBTis No. 64</h2>

            <p>Aplicación Web Progresiva Comunitaria</p> -->

        </section>


        <!-- REDES SOCIALES -->
        <section class="perfil-redes">

            <h2>Redes sociales oficiales</h2>

            <?php foreach ($redes as $nombre => $datos): ?>

                <div class="perfil-red">

                    <span class="perfil-icono">
                        <img 
                            src="<?= htmlspecialchars($datos["icono"], ENT_QUOTES, "UTF-8") ?>"
                            alt="Logo de <?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>"
                        >
                    </span>

                    <span class="perfil-nombre">
                        <?= htmlspecialchars(
                            $nombre,
                            ENT_QUOTES,
                            "UTF-8"
                        ) ?>
                    </span>

                    <?php if (!empty($datos["url"])): ?>

                        <a
                            href="<?= htmlspecialchars(
                                $datos["url"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            target="_blank"
                            rel="noopener noreferrer">

                            Ver

                        </a>

                    <?php else: ?>

                        <span class="inhabilitado"
                              aria-disabled="true">

                            Inhabilitado

                        </span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </section>


        <!-- ACERCA DEL PROYECTO 
        <section class="perfil-redes">

            <h2>Acerca del proyecto</h2>

            <p>
                NAVOJOA CONECTA 2.0 es una propuesta de aplicación
                web comunitaria para facilitar el acceso a
                herramientas, trámites e información, y fomentar
                la participación de la comunidad escolar.
            </p> -->

        </section>

    </main>
<br><br><br><br>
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
            <a href="perfil.php" class="enlace activo">
                <span class="icono"></span>
                <span class="texto">Perfil</span>
            </a>
        </nav>
    </aside>
</div>
<script src="botones.js"></script>
<script src="musica.js"></script>
</body>
</html>
