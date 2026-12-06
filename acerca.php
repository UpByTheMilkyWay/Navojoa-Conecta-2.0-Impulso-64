
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>acerca</title>
    <link rel="stylesheet" href="botones.css">
    <link rel="stylesheet" href="controles-musica.css">
    <link rel="stylesheet" href="SilverLining.css">

<style>

        :root {
            --principal: #142B4A;
            --secundario: #E5E5E5;
            --botones: #315B7D;
            --plata: #C0C0C0;
            --plata-clara: #E5E5E5;
            --plata-oscura: #9299A3;
            --blanco: #FFFFFF;
            --fondo-oscuro: #15151F;
            --texto: #333333;
            --texto-suave: #687586;
            --borde: #D0D3D8;
            --sombra: 0 4px 15px rgba(20, 43, 74, 0.10);
            --radio: 16px;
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
            min-height: 100vh;
            background: var(--fondo-oscuro);
            color: var(--texto);
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        .app-frame {
            width: 100%;
            max-width: 560px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 0;
            display: flex;
            flex-direction: column;
            background: var(--fondo-oscuro);
            box-shadow: 0 0 28px rgba(20, 43, 74, 0.08);
        }

        .encabezado-creditos {
            width: 100%;
            min-height: 105px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px 25px;
            background: var(--principal);
            color: var(--blanco);
        }

        .encabezado-creditos img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .encabezado-creditos h1 {
            margin-bottom: 6px;
            color: var(--blanco);
            font-size: 21px;
        }

        .encabezado-creditos p {
            color: var(--blanco);
            font-size: 12px;
            line-height: 1.5;
            font-weight: bold;
        }

        .contenido {
            width: 100%;
            flex: 1;
            padding: 25px 20px;
            background: var(--fondo-oscuro);
        }

        .seccion {
            width: 100%;
            margin-bottom: 25px;
            padding: 25px;
            background: var(--secundario);
            border: 1px solid var(--plata-oscura);
            border-radius: var(--radio);
            box-shadow: var(--sombra);
        }

        .titulo-seccion {
            margin-bottom: 15px;
            color: var(--principal);
            text-align: center;
            font-family: cursive;
            font-size: 23px;
        }

        .descripcion-seccion {
            margin-bottom: 22px;

            color: var(--texto-suave);
            text-align: center;
            line-height: 1.7;
        }

        .presentacion {
            text-align: center;
            background: var(--blanco);
        }

        .presentacion h2 {
            margin-bottom: 15px;

            color: var(--principal);
            font-family: cursive;
            font-size: 28px;
        }

        .presentacion p {
            max-width: 700px;
            margin: auto;

            color: var(--texto);
            line-height: 1.8;
        }

        .docentes-grid {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .docente-tarjeta {
            width: 100%;
            max-width: 390px;

            padding: 25px;

            background: var(--blanco);

            border: 1px solid var(--borde);
            border-radius: var(--radio);

            text-align: center;

            box-shadow: var(--sombra);

            transition: 0.3s ease;
        }

        .docente-tarjeta:hover {
            transform: translateY(-4px);
            border-color: var(--principal);
            box-shadow: 0 7px 18px rgba(20, 43, 74, 0.15);
        }

        .docente-tarjeta h3 {
            margin-bottom: 12px;

            color: var(--principal);
            font-family: cursive;
            font-size: 19px;
        }

        .docente-tarjeta p {
            color: var(--texto-suave);
            line-height: 1.7;
        }

        .equipos-grid {
            display: block;
            width: 100%;
        }

        .equipo-tarjeta {
            width: 100%;
            padding: 20px;

            background: var(--blanco);

            border: 1px solid var(--borde);
            border-radius: var(--radio);

            box-shadow: var(--sombra);
        }
/* LISTA DE ALUMNOS CON ESTILO DE BOTONES */
.equipo-tarjeta ol {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;

    width: 100%;
    padding: 0;
    list-style-position: inside;

    color: white;
    font-family: cursive;
}

.equipo-tarjeta li {
    padding: 10px 12px;

    background: #9299A3;
    color: white;

    border: 1px solid #7D858F;
    border-radius: 8px;

    line-height: 1.5;
    font-size: 13px;

    transition: background 0.3s ease;
}

.equipo-tarjeta li:hover {
    background: #747C87;
}

.equipo-tarjeta li::marker {
    color: white;
    font-weight: bold;
}

        .configuracion-musica {
            margin-bottom: 25px;
            background: var(--secundario);
        }

        .musica-encabezado {
            text-align: center;
            margin-bottom: 25px;
        }

        .musica-encabezado h2 {
            color: var(--principal);
            font-family: cursive;
            margin-bottom: 10px;
            font-size: 23px;
        }

        .musica-encabezado p {
            color: var(--texto-suave);
            line-height: 1.6;
        }

        .configuracion-opcion {
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            padding: 18px;

            background: var(--blanco);

            border: 1px solid var(--borde);
            border-radius: 12px;

            box-shadow: var(--sombra);
        }

        .configuracion-opcion h3 {
            color: var(--principal);
            font-size: 16px;
            margin-bottom: 6px;
        }

        .configuracion-opcion p {
            color: var(--texto-suave);
            font-size: 13px;
            line-height: 1.5;
        }

        .interruptor {
            position: relative;

            width: 55px;
            height: 29px;

            flex-shrink: 0;
        }

        .interruptor input {
            width: 0;
            height: 0;
            opacity: 0;
        }

        .deslizador {
            position: absolute;
            inset: 0;

            background: var(--plata-oscura);

            border: 1px solid var(--principal);
            border-radius: 30px;

            cursor: pointer;
            transition: 0.3s ease;
        }

        .deslizador::before {
            content: "";

            position: absolute;

            width: 21px;
            height: 21px;

            left: 3px;
            bottom: 3px;

            background: var(--blanco);
            border-radius: 50%;

            transition: 0.3s ease;
        }

        .interruptor input:checked + .deslizador {
            background: var(--botones);
        }

        .interruptor input:checked + .deslizador::before {
            transform: translateX(25px);
            background: var(--blanco);
        }

        #reproductor.oculto-creditos {
            display: none !important;
        }

        footer {
            width: 100%;
            min-height: 250px;

            margin-top: 0;
            padding: 35px 15px 160px;

            display: flex;
            align-items: flex-start;
            justify-content: center;

            background: var(--principal);
            border-top: 4px solid var(--plata);

            color: var(--blanco);
            text-align: center;

            font-family: cursive;
            font-size: 14px;
        }

        footer p {
            line-height: 1.8;
        }

        @media (max-width: 900px) {

            .contenido {
                padding: 22px 17px;
            }

            .seccion {
                padding: 22px;
            }

            .encabezado-creditos {
                padding: 16px 20px;
            }
        }

        @media (max-width: 600px) {

            .contenido {
                padding: 14px 10px;
            }

            .seccion {
                padding: 20px 14px;
                margin-bottom: 18px;
            }

            .docente-tarjeta {
                padding: 20px 15px;
            }

            .equipos-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .encabezado-creditos {
                min-height: 80px;
                padding: 12px;
                gap: 12px;
            }

            .encabezado-creditos img {
                width: 52px;
                height: 52px;
            }

            .encabezado-creditos h1 {
                font-size: 17px;
            }

            .encabezado-creditos p {
                font-size: 10px;
            }

            .presentacion h2 {
                font-size: 23px;
            }

            .titulo-seccion {
                font-size: 21px;
            }

            .equipo-tarjeta {
                padding: 18px;
            }

            .configuracion-opcion {
                padding: 14px;
                gap: 10px;
            }

            .configuracion-opcion h3 {
                font-size: 14px;
            }

            .configuracion-opcion p {
                font-size: 11px;
            }

            .musica-encabezado h2 {
                font-size: 21px;
            }

            
            footer {
                min-height: 250px;
                padding: 35px 12px 160px;
            }

        }

        @media (max-width: 360px) {

            .contenido {
                padding: 10px 7px;
            }

            .seccion {
                padding: 16px 11px;
            }

            .encabezado-creditos p {
                font-size: 9px;
            }

            .equipo-tarjeta li {
                font-size: 12px;
            }

            
            footer {
                min-height: 250px;
                padding: 35px 10px 160px;
            }

        }

</style>
</head>
<body>

<div class="app-frame">

    <header class="encabezado-creditos">
        <img src="imagenes/SilverLining.png"
             alt="Logo CBTis No. 64">
        <div>
            <h1>Navojoa Conecta 2.0</h1>
            <p>
                Centro de Bachillerato Tecnológico Industrial
                y de Servicios No. 64
            </p>
        </div>

    </header>

    <main class="contenido">
        <section class="seccion presentacion">
            <h2>Créditos</h2>
            <p></p>
        </section>
        <section class="seccion">
            <h2 class="titulo-seccion">
                Construye Aplicaciones Web
            </h2>
            <p class="descripcion-seccion">
                Docente de Submodulo Encargada de NAVOJOA CONECTA y NAVOJOA CONETA 2.0
            </p>
            <div class="docentes-grid">
                <article class="docente-tarjeta">
                    <h3>Olga Lydia Mendivil</h3>
                    <p>
                    
                    </p>
                </article>
            </div>
        </section>

        <section class="seccion">

            <h2 class="titulo-seccion">
                Implementa Aplicaciones Web
            </h2>

            <p class="descripcion-seccion">
                En Transversalidad con nuestro docente de Submodulo, para la creacion de NAVOJOA CONECTA 2.0
            </p>

            <div class="docentes-grid">
                <article class="docente-tarjeta">
                    <h3>Miguel Ángel Márquez Zazueta</h3>
                    <p>
                    
                    </p>
                </article>
            </div>
        </section>

<section class="seccion">

    <h2 class="titulo-seccion">
        NAVOJOA CONECTA 2.0
    </h2>
    <p class="descripcion-seccion">
        5TO PROGRAMACION
    </p>
    <p class="descripcion-seccion" STYLE="font-size: 12px;">
        2024 -2027
    </p>

    <div class="equipos-grid">
        <article class="equipo-tarjeta">
            <ol type="1">
                <li>Andres Chairez Daniel</li>
                <li>Carrera Molina Alexa Yareli</li>
                <li>Castillo Hernandez Ingrid Montserrat</li>
                <li>Castro Castro Michell Alejandra</li>
                <li>Chairez Huerta Luis Esteban</li>
                <li>Clark Murrieta Jose Emiliano</li>
                <li>Cruz Rodriguez Sofia Paola</li>
                <li>Figueroa Fuentes Caleb Ismael</li>
                <li>Figueroa Rodriguez America Guadalupe</li>
                <li>Flores Borbon Ingrid</li>
                <li>Garcia Bojorquez Alejandro</li>
                <li>Gonzalez Alvarez Michelle</li>
                <li>Hernandez Salazar Priscila Fernanda</li>
                <li>Herrera Salazar Karen Sofia</li>
                <li>Ibarra Camargo Ariana Sofia</li>
                <li>Peinado Ley Gustavo Adolfo</li>
                <li>Ramirez Alcantar Romina</li>
                <li>Ramirez Felix Danna Sofia</li>
                <li>Robles Encinas Danna Fabiola</li>
                <li>Robles Moroyoqui Miriam Johana</li>
                <li>Salas Grijalva Abril</li>
                <li>Sanchez Arguelles Mauricio</li>
                <li>Sanchez Quezada Lorenzo Rodrigo</li>
                <li>Sandoval Avila Naomi Anyeline</li>
                <li>Torres Lopez Miguel Alejandro</li>
                <li>Urbina Mendivil Jesus Hiram</li>
                <li>Valdez Gamez Jesus Efrain</li>
            </ol>

        </article>
    </div>
</section>

       <!-- <section class="seccion configuracion-musica">
            <div class="musica-encabezado">
                <h2>Reproductor de Musica</h2>
                <p>

                </p>
            </div>

            <div class="configuracion-opcion">
                <div>
                    <h3>Reproductor de música</h3>
                    <p></p>
                    <p>
                        Mostrar u ocultar los controles de música.
                    </p>
                </div>
                <label class="interruptor">
                    <input
                        type="checkbox"
                        id="activarMusica"
                        aria-label="Mostrar reproductor de música">
                    <span class="deslizador"></span>
                </label>
            </div>
        </section>
    </main>--->

    <footer>
        <p>Navojoa Conecta 2.0</p>
        
    </footer>

    <!--<div class="reproductor-flotante" id="reproductor">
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

<script src="musica.js"></script>
<script src="botones.js"></script>

<script>

document.addEventListener("DOMContentLoaded", function() {

    const activarMusica = document.getElementById("activarMusica");
    const reproductor = document.getElementById("reproductor");

    function aplicarPreferencia() {

        const ocultar = !activarMusica.checked;

        if (ocultar) {

            reproductor.classList.add("oculto-creditos");

            if (typeof pausarMusica === "function") {
                pausarMusica();
            }

        } else {

            reproductor.classList.remove("oculto-creditos");

        }

        localStorage.setItem(
            "reproductorOculto",
            ocultar ? "true" : "false"
        );

    }


    // Recuperar preferencia guardada

    activarMusica.checked =
        localStorage.getItem("reproductorOculto") !== "true";


    // Aplicar estado inicial

    aplicarPreferencia();


    // Detectar cambios

    activarMusica.addEventListener("change", aplicarPreferencia);

});

</script>

</body>
</html>
