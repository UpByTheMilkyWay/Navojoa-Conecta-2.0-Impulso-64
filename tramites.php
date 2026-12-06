
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tramites</title>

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
            --borde: #DED8C9;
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
            font-family: Arial, Helvetica, sans-serif;
            background: var(--fondo);
            color: var(--texto);
            line-height: 1.6;
            overflow-x: hidden;
            padding-bottom: 90px;
        }

        a {
            text-decoration: none;
        }

        .tramites-encabezado {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            padding: 20px 30px;
            background: var(--principal);
            color: white;
        }

        .tramites-encabezado img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .tramites-encabezado h2 {
            font-size: 22px;
            margin: 0;
        }

        .tramites-encabezado p {
            margin: 0;
            font-size: 12px;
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

        #tramites {
            width: 100%;
            max-width: 100%;
            padding: 30px;
            min-height: calc(100vh - 110px);
            min-width: 0;
        }
        .tramites-titulo {
            padding: 25px;
            margin-bottom: 25px;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 15px;
            box-shadow: var(--sombra);
        }

        .tramites-titulo h1 {
            color: var(--principal);
            font-size: 30px;
            margin-bottom: 5px;
        }

        .tramites-titulo p {
            color: var(--texto-suave);
        }

        .tramites-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            width: 100%;
        }

        .tramite-tarjeta {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            min-width: 0;
            min-height: 230px;
            padding: 25px 20px;

            text-align: center;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: 18px;
            box-shadow: var(--sombra);

            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tramite-tarjeta:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(20, 43, 74, 0.15);
        }

        .tramite-icono {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 100%;
            min-height: 65px;
            padding: 12px;
            margin-bottom: 15px;

            color: var(--principal);
            background: var(--fondo);
            border: 1px solid #DED8C9;
            border-radius: 14px;

            font-size: 20px;
            font-weight: bold;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .tramite-tarjeta p {
            margin-bottom: 18px;
            color: var(--texto-suave);
            font-size: 14px;
        }

        .tramite-enlace {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 44px;
            padding: 10px 20px;

            background: var(--botones);
            border: 1px solid var(--botones);
            border-radius: 12px;

            color: white;
            font-weight: bold;
            text-align: center;

            transition: 0.3s ease;
        }

        .tramite-enlace:hover {
            background: var(--principal);
            border-color: var(--principal);
            transform: translateY(-3px);
        }

        .tramite-enlace:active {
            transform: scale(0.97);
        }
        @media (max-width: 768px) {

            .tramites-encabezado {
                padding: 15px 18px;
                gap: 12px;
            }

            .tramites-encabezado img {
                width: 58px;
                height: 58px;
            }

            .tramites-encabezado h2 {
                font-size: 19px;
            }

            .tramites-encabezado p {
                font-size: 12px;
            }

            #tramites {
                padding: 24px;
            }

            .tramites-titulo {
                padding: 20px;
            }

            .tramites-titulo h1 {
                font-size: 26px;
            }

            .tramites-grid {
                gap: 15px;
            }

            .tramite-tarjeta {
                min-height: 210px;
                padding: 18px 12px;
            }

            .tramite-icono {
                font-size: 17px;
            }
        }

        @media (max-width: 480px) {

            body {
                padding-bottom: 80px;
            }

            #tramites {
                padding: 14px;
            }

            .tramites-titulo {
                padding: 18px;
            }

            .tramites-titulo h1 {
                font-size: 24px;
            }

            .tramites-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .tramite-tarjeta {
                min-height: 205px;
                padding: 14px 8px;
            }

            .tramite-icono {
                min-height: 55px;
                padding: 7px;
                font-size: 15px;
            }

            .tramite-tarjeta p {
                font-size: 12px;
            }

            .tramite-enlace {
                width: 100%;
                padding: 9px 5px;
                font-size: 12px;
            }

        }
        @media (max-width: 350px) {

            .tramites-grid {
                grid-template-columns: 1fr;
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
            #tramites {
                padding: 10px;
            }
        }


            .tramite-tarjeta {
                position: relative;
            }

            .tramite-imagen {
                position: absolute;
                top: -15px;
                left: -12px;

                width: 62px;
                height: 52px;

                display: flex;
                align-items: center;
                justify-content: center;

                padding: 5px;
                background: rgba(255, 255, 255, 0.95);
                border: 1px solid rgba(222, 216, 201, 0.8);
                border-radius: 12px;

                box-shadow: 0 3px 10px rgba(20, 43, 74, 0.12);
                z-index: 2;
            }

            .tramite-imagen img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            @media (max-width: 480px) {
                .tramite-imagen {
                    width: 48px;
                    height: 43px;
                    top: -12px;
                    left: -7px;
                }
            }
            .tramite-enlace{
                font-family:cursive
            }

/* =====================================
   MODAL VIDEO ACTA DE NACIMIENTO
===================================== */

#modalVideoActa {
    position: fixed;
    inset: 0;

    width: 100vw;
    height: 100vh;
    height: 100dvh;

    z-index: 99999;

    display: none;
    align-items: center;
    justify-content: center;

    padding: 20px;

    /* Fondo transparente con efecto de vidrio */
    background: rgba(20, 43, 74, 0.18);

    backdrop-filter: blur(7px);
    -webkit-backdrop-filter: blur(7px);
}

#modalVideoActa.activo {
    display: flex;
}

.ventana-video-acta {
    position: relative;

    width: min(100%, 1100px);
    height: min(85vh, 750px);

    padding: 35px;

    display: flex;
    flex-direction: column;
    gap: 20px;

    background: rgba(252, 250, 245, 0.72);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 255, 255, 0.65);
    border-radius: 20px;

    box-shadow: 0 15px 45px rgba(20, 43, 74, 0.25);
}

.ventana-video-acta h3 {
    color: var(--principal);
    text-align: center;
    font-family: cursive;
    font-size: 28px;
    margin: 0;
}

#cerrarVideoActa {
    position: absolute;
    top: 12px;
    right: 15px;

    width: 40px;
    height: 40px;

    border: none;
    border-radius: 50%;

    background: var(--principal);
    color: white;

    font-size: 27px;
    cursor: pointer;

    z-index: 2;
}

#cerrarVideoActa:hover {
    background: var(--botones);
}

.video-acta-contenedor {
    flex: 1;
    min-height: 0;
    width: 100%;

    overflow: hidden;
    border-radius: 14px;
    background: #000;
}

.video-acta-contenedor video {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: contain;
    background: #000;
}

@media (max-width: 600px) {
    #modalVideoActa {
        padding: 10px;
    }

    .ventana-video-acta {
        width: 100%;
        height: 75vh;
        padding: 45px 15px 15px;
    }

    .ventana-video-acta h3 {
        font-size: 21px;
    }
}

</style>
</head>

<body>

<div class="app-frame">

    <header class="tramites-encabezado">

        <img src="imagenes/Cbtis64.png"
             alt="Logo del CBTis No. 64">
        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
        </div>
    </header>

    <main id="tramites">
        <section class="tramites-titulo" style="font-family:cursive;">
            <h2 style="font-family:cursive;text-align:center">Trámites</h2>
            <p style="text-align:center;">
              <!--  Aprende a Realizar Tramites en Linea de Forma Segura
            </p>
            <ol type="i" style="color: var(--texto-suave);
                                text-align:left;
                                margin-left:150px;">
                <li>Tutoriales Paso a Paso</li>
                <li>Sitios Oficiales</li>
            </ol>-->
        </section>
        
<section class="tramites-grid"
         aria-label="Trámites disponibles">
    <article class="tramite-tarjeta">
        <div class="tramite-imagen">
            <img src="imagenes/LogoCurp.png" alt="Logo de CURP">
        </div>
        <div class="tramite-icono">
            CURP
        </div>
        <p>
           
        </p>
        <a href="index.php?visita=curp" class="tramite-enlace">
    Consultar trámite
</a>
    </article>

    <article class="tramite-tarjeta">
        <div class="tramite-imagen">
            <img src="imagenes/LogoGmail.png" alt="Logo de CURP">
        </div>
        <div class="tramite-icono">
            G-mail
        </div>
        <p>

        </p>
        <a href="index.php?visita=gmail" class="tramite-enlace">
    Abrir apartado
</a>
    </article>

    <article class="tramite-tarjeta">
        <div class="tramite-imagen">
            <img src="imagenes/LogoNSS.png" alt="Logo de CURP">
        </div>
        <div class="tramite-icono">
            Número de Seguridad Social
        </div>
        <p>

        </p>
        <a href="index.php?visita=nss" class="tramite-enlace">
    Consultar trámite
</a>
    </article>

    <!--<article class="tramite-tarjeta">
        <div class="tramite-imagen">
            <img src="imagenes/cfe.png" alt="Logo de CURP">
        </div>
        <div class="tramite-icono">
            Comisión Federal de Electricidad
        </div>
        <p>

        </p>
        <a href="index.php?visita=cfe" target="_blank" rel="noopener noreferrer" class="tramite-enlace">
            Consultar servicio
        </a>
    </article>-->
    <article class="tramite-tarjeta">

    <div class="tramite-imagen">
        <img src="imagenes/LogoActa.png" alt="Logo de CURP">
    </div>
    <div class="tramite-icono">
        Acta de Nacimiento
    </div>
    <p>

   </p>
<a href="#" id="abrirVideoActa" class="tramite-enlace">
    Consultar trámite
</a>
    <!--<article class="tramite-tarjeta">

        <div class="tramite-icono">
            Acta de Nacimiento
        </div>
        <p>
            Consulta y descarga tu acta de nacimiento en línea.
        </p>
        <a href="index.php?visita=acta"
           target="_blank"
           rel="noopener noreferrer"
           class="tramite-enlace">
            Consultare trámite
        </a>
    </article>
</section>

<br>
<article class="tramite-tarjeta">

    <div class="tramite-imagen">
        <img src="imagenes/LogoActa.png" alt="Logo de CURP">
    </div>
    <div class="tramite-icono">
        Acta de Nacimiento
    </div>
    <p>

   </p>
    <a href="index.php?visita=acta" target="_blank" rel="noopener noreferrer" class="tramite-enlace">
            Consultar trámite
        </a>
</article>

 VENTANA DE VIDEO ACTA DE NACIMIENTO -->
</div>
<div class="selector-modal-overlay"
     id="modalVideoActa"
     aria-hidden="true">

    <div class="selector-modal ventana-video-acta"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tituloVideoActa">

        <button type="button"
                class="cerrar-selector"
                id="cerrarVideoActa"
                aria-label="Cerrar video">
            ×
        </button>

        <h3 id="tituloVideoActa">
            Acta de Nacimiento
        </h3>

        <div class="video-acta-contenedor">

            <video id="videoActa" controls preload="metadata">
                <source src="tutoriales/actastuto.mp4" type="video/mp4">
                Tu navegador no puede reproducir este video.
            </video>

        </div>

    </div>
</div>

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
            <a href="tramites.php" class="enlace activo">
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
<script src="botones.js"></script>
<script src="musica.js"></script>
<script>

const abrirVideoActa = document.getElementById("abrirVideoActa");
const modalVideoActa = document.getElementById("modalVideoActa");
const cerrarVideoActa = document.getElementById("cerrarVideoActa");
const videoActa = document.getElementById("videoActa");

// Abrir video
abrirVideoActa.addEventListener("click", function(event) {
    event.preventDefault();

    modalVideoActa.classList.add("activo");
    modalVideoActa.setAttribute("aria-hidden", "false");

    document.body.style.overflow = "hidden";

    videoActa.currentTime = 0;
    videoActa.play().catch(() => {});
});

// Cerrar video
function ocultarVideoActa() {
    modalVideoActa.classList.remove("activo");
    modalVideoActa.setAttribute("aria-hidden", "true");

    videoActa.pause();
    videoActa.currentTime = 0;

    document.body.style.overflow = "";
}

// Botón X
cerrarVideoActa.addEventListener("click", ocultarVideoActa);

// Tecla Escape
document.addEventListener("keydown", function(event) {
    if (
        event.key === "Escape" &&
        modalVideoActa.classList.contains("activo")
    ) {
        ocultarVideoActa();
    }
});

</script>
</body>
</html>
