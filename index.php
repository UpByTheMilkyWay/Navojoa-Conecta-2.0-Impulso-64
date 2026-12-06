
<?php
session_start();

if (isset($_GET['cerrar'])) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['correo'])) {
    header('Location: login.php');
    exit;
}

$destinos = [


    'acta' => [
        'nombre' => 'Acta de Nacimiento',
        'categoria' => 'Trámite',
        'archivo' => 'apartados/manual_evidencias.html'
    ],

    'curp' => [
        'nombre' => 'CURP',
        'categoria' => 'Trámite',
        'archivo' => 'apartados/curp-cv/curp.php'
    ],

    'gmail' => [
        'nombre' => 'G-mail',
        'categoria' => 'Trámite',
        'archivo' => 'apartados/gmail/correogmail.php'
    ],

    'nss' => [
        'nombre' => 'Número de Seguridad Social',
        'categoria' => 'Trámite',
        'archivo' => 'apartados/nss/index.php'
    ],

    'cfe' => [
        'nombre' => 'Recibo CFE',
        'categoria' => 'Trámite',
        'archivo' => 'apartados/cfe/index.html'
    ],


    'curriculum' => [
        'nombre' => 'Currículum',
        'categoria' => 'Herramienta',
        'archivo' => 'apartados/curp-cv/curriculum.php'
    ],

    'calculadora' => [
        'nombre' => 'Calculadora Energética',
        'categoria' => 'Herramienta',
        'archivo' => 'apartados/calculadora/calculadora.php'
    ],

    'juego' => [
        'nombre' => 'Juego de trámites',
        'categoria' => 'Herramienta',
        'archivo' => 'apartados/Jueguito-Pingo/index.php'
    ]

];



if (isset($_GET['visita']) && is_string($_GET['visita'])) {

    $id = $_GET['visita'];

    if (isset($destinos[$id])) {

        $destino = $destinos[$id];

        $archivoJson = __DIR__ . '/datos/visitas.json';
        $carpetaDatos = dirname($archivoJson);

        if (!is_dir($carpetaDatos)) {
            mkdir($carpetaDatos, 0775, true);
        }

        $idCorreo = strtolower(trim($_SESSION['correo']));

        $archivo = fopen($archivoJson, 'c+');

        if ($archivo === false) {
            exit('No se pudo abrir el registro de visitas.');
        }

        flock($archivo, LOCK_EX);

        $contenido = stream_get_contents($archivo);
        $datos = [];

        if (trim($contenido) !== '') {

            $datos = json_decode($contenido, true);

            if (!is_array($datos)) {
                flock($archivo, LOCK_UN);
                fclose($archivo);
                exit('El archivo visitas.json contiene datos inválidos. No se modificó.');
            }
        }

        // Estructura nueva
        if (isset($datos['usuarios']) && is_array($datos['usuarios'])) {

            $registro = $datos;

        } else {

            // Migrar automáticamente el registro anterior
            $registro = ['usuarios' => []];

            if (isset($datos['visitas']) && is_array($datos['visitas'])) {

                foreach ($datos['visitas'] as $visitaAnterior) {

                    if (
                        !isset($visitaAnterior['correo']) ||
                        !isset($visitaAnterior['id'])
                    ) {
                        continue;
                    }

                    $correoAnterior = hash(
                        'sha256',
                        strtolower(trim($visitaAnterior['correo']))
                    );

                    $tramiteAnterior = $visitaAnterior['id'];

                    if (!isset($registro['usuarios'][$correoAnterior])) {
                        $registro['usuarios'][$correoAnterior] = [
                            'acta' => 0,
                            'curp' => 0,
                            'gmail' => 0,
                            'nss' => 0,
                            'cfe' => 0,
                            'curriculum' => 0,
                            'calculadora' => 0,
                            'juego' => 0
                        ];
                    }

                    if (isset($registro['usuarios'][$correoAnterior][$tramiteAnterior])) {
                        $registro['usuarios'][$correoAnterior][$tramiteAnterior]++;
                    }
                }
            }
        }

        // Crear los contadores del usuario si todavía no existen
        if (!isset($registro['usuarios'][$idCorreo])) {

            $registro['usuarios'][$idCorreo] = [
                'acta' => 0,
                'curp' => 0,
                'gmail' => 0,
                'nss' => 0,
                'cfe' => 0,
                'curriculum' => 0,
                'calculadora' => 0,
                'juego' => 0
            ];
        }

        // Sumar una visita al trámite seleccionado
        $registro['usuarios'][$idCorreo][$id]++;

        // Guardar sin eliminar los registros anteriores
        $nuevoContenido = json_encode(
            $registro,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        rewind($archivo);
        ftruncate($archivo, 0);

        if (fwrite($archivo, $nuevoContenido) === false) {
            flock($archivo, LOCK_UN);
            fclose($archivo);
            exit('No se pudieron guardar las visitas.');
        }

        fflush($archivo);
        flock($archivo, LOCK_UN);
        fclose($archivo);

        header('Location: ' . $destino['archivo']);
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NAVOJOA CONECTA 2.0</title>
    <link rel="stylesheet" href="busqueda.css">
    <link rel="stylesheet" href="botones.css">
    <link rel="stylesheet" href="controles-musica.css">
<style>

        :root {
            --principal: #142B4A;
            --secundario: #F5EEDC;
            --botones: #315B7D;
            --fondo: #FCFAF5;
            --texto: #333333;
            --texto-suave: #687586;
            --blanco: #FFFFFF;
            --borde: #DCE2E8;
            --sombra: 0 3px 14px rgba(20, 43, 74, 0.08);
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
            font-family: Arial, sans-serif;
            background: var(--fondo);
            color: var(--texto);
            overflow-x: hidden;
            padding-bottom: 90px;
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
        .encabezado-institucional {
            width: 100%;
            min-height: 105px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px 35px;
            background: var(--principal);
            color: var(--blanco);
        }
        .encabezado-institucional img {
            width: 72px;
            height: 72px;

            object-fit: contain;
            border-radius: 10px;
            flex-shrink: 0;
        }
        .encabezado-institucional h2 {
            margin-bottom: 6px;
            font-size: 21px;
        }
        .encabezado-institucional p {
            font-size: 13px;
            line-height: 1.5;
            font-weight: bold;
        }
        .contenido section {
            width: 100%;
            margin-bottom: 28px;
            padding: 30px;
            background: var(--secundario);
            border: 1px solid #DED8C9;
            border-radius: var(--radio);
            box-shadow: var(--sombra);
            scroll-margin-top: 20px;
        }
        .contenido h2 {
            color: var(--principal);
            margin-bottom: 16px;
        }
        .contenido p {
            line-height: 1.7;
        }

        #inicio {
            position: relative;
            min-height: 300px;
            width: 100%;
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 25px;
            background:
                var(--principal)
                url("imagenes/banner.jpeg")
                center / cover no-repeat;

            border-radius: var(--radio);
        }
        .banner-informacion {
            flex: 1;
            min-width: 0;
            padding-top: 10px;
        }
        .banner-informacion h1 {
            max-width: 350px;
            color: var(--blanco);
            font-family: Arial, sans-serif;
            font-size: 15px;
            line-height: 1.4;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.45);
        }
        .banner-logo {
            width: 105px;
            height: 105px;

            flex-shrink: 0;
            object-fit: contain;
        }
        #tramite > h2 {
            font-family: cursive;
            text-align: center;
        }

        #tramite > p {
            max-width: 850px;
            margin: 0 auto;
            text-align: center;
        }
        .formulario-tramites {
            width: 100%;
            max-width: 500px;
            margin: 28px auto 5px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .formulario-tramites label {
            color: var(--principal);
            font-size: 14px;
            font-weight: bold;
        }
        .select-tramites {
            width: 100%;
            min-height: 55px;
            padding: 0 16px;
            background-color: var(--botones);
            color: #FFFFFF;
            border: 2px solid var(--principal);
            border-radius: 12px;
            font-family: Arial, sans-serif;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            outline: none;
            transition: all 0.3s ease;
        }
        .select-tramites:hover {
            background-color: var(--principal);
            border-color: var(--principal);
        }
        .select-tramites:focus {
            border-color: var(--principal);
            box-shadow: 0 0 0 3px rgba(20, 43, 74, 0.18);
        }
        .select-tramites option {
            background-color: var(--botones);
            color: #FFFFFF;
            font-weight: normal;
        }
        .botones {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 20px;
            margin-top: 28px;
        }
        .boton-tramite,
        .boton {
            min-height: 120px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--botones);
            color: var(--blanco);
            border-radius: 14px;
            text-align: center;
            text-decoration: none;
            font: 600 18px cursive;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .boton-tramite:hover,
        .boton:hover {
            background: var(--principal);
            transform: translateY(-4px);
        }
        .boton-tramite.cfe {
            grid-column: span 2;
        }

        #herramientas > h2 {
            font-family: cursive;
            text-align: center;
        }
        .herramientas-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 22px;
            margin-top: 22px;
        }
        .herramienta-tarjeta {
            min-width: 0;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            background: var(--blanco);
            border: 1px solid rgba(20, 43, 74, 0.06);
            border-radius: var(--radio);
            box-shadow: var(--sombra);
        }
        .herramienta-nombre {
            min-height: 115px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--secundario);
            color: var(--principal);
            border-radius: 12px;
            text-align: center;
            font-weight: bold;
        }
        .descripcion {
            text-align: center;
            font-size: 14px;
        }
        .herramienta-enlace {
            display: block;
            margin-top: auto;
            padding: 14px;
            background: var(--botones);
            color: var(--blanco);
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font: bold 15px cursive;
            transition: background 0.3s ease;
        }
        .herramienta-enlace:hover {
            background: var(--principal);
        }

        .juego-tarjeta {
            grid-column: 1 / -1;
            padding: 25px;
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            align-items: center;
            gap: 25px;
            background: var(--blanco);
            border: 1px solid rgba(20, 43, 74, 0.06);
            border-radius: var(--radio);

            box-shadow: var(--sombra);
        }
        .juego-informacion {
            text-align: center;
        }
        .juego-informacion h2 {
            font-family: cursive;
        }
        .juego-boton {
            min-height: 90px;
            margin-top: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--botones);
            color: var(--blanco);
            border-radius: 15px;
            text-decoration: none;
            font: bold 25px cursive;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .juego-boton:hover {
            background: var(--principal);
            transform: translateY(-3px);
        }
        .juego-imagen {
            width: 100%;
            height: 240px;
            overflow: hidden;
            border-radius: 15px;
        }
        .juego-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        footer {
            width: 100%;
            margin-top: auto;
            padding: 25px 30px;
            background: var(--principal);
            color: var(--secundario);
            border-top: 4px solid var(--botones);
            text-align: center;
            font-family: cursive;
        }
        footer ol {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 25px;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            list-style-position: inside;
            font-size: 13px;
            text-align: left;
            background: var(--principal);
        }

        footer li {
            padding: 10px 12px;
            background: rgba(245, 238, 220, 0.08);
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        footer li:hover {
            background: var(--botones);
        }
        footer li::marker {
            color: white;
            font-weight: bold;
        }

        @media (max-width: 900px) {
            .contenido {
                padding: 24px;
            }
            .contenido section {
                padding: 24px;
            }
            .encabezado-institucional {
                padding: 16px 24px;
            }
            .juego-tarjeta {
                grid-template-columns: 1fr 1fr;
            }
            .juego-imagen {
                height: 210px;
            }
        }
        @media (max-width: 600px) {

            .encabezado-institucional {
                min-height: 80px;
                padding: 12px 16px;
                gap: 12px;
            }
            .encabezado-institucional img {
                width: 52px;
                height: 52px;
            }
            .encabezado-institucional h2 {
                font-size: 17px;
            }
            .encabezado-institucional p {
                font-size: 10px;
            }
            .contenido {
                padding: 14px;
            }
            .contenido section {
                padding: 20px 15px;
                margin-bottom: 18px;
            }
            #inicio {
            min-height: 190px;
            padding: 16px;
            gap: 10px;
            }

            .banner-informacion {
                padding-top: 5px;
            }
            .banner-informacion h1 {
                font-size: 17px;
                line-height: 1.4;
            }
            .banner-logo {
                width: 70px;
                height: 70px;
            }
            .botones,
            .herramientas-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }
            .boton-tramite,
            .boton {
                min-height: 85px;
                padding: 14px;
                font-size: 16px;
            }
            .boton-tramite.cfe {
                grid-column: auto;
            }
            .herramienta-tarjeta {
                padding: 15px;
            }
            .herramienta-nombre {
                min-height: 90px;
            }
            .juego-tarjeta {
                grid-column: auto;
                grid-template-columns: 1fr;
                padding: 17px;
                gap: 17px;
            }
            .juego-boton {
                min-height: 75px;
                font-size: 22px;
            }
            .juego-imagen {
                height: 180px;
            }
            footer {
                padding: 20px 12px;
            }
            footer ol {
                grid-template-columns: 1fr;
                padding: 12px;
                gap: 8px;
            }
        }
        @media (max-width: 360px) {
            .encabezado-institucional p {
                font-size: 9px;
            }
            .contenido {
                padding: 10px;
            }
            .contenido section {
                padding: 16px 12px;
            }
        }
        .titulo-carrusel {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .controles-carrusel {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .carrusel-entrevistas {
            width: 100%;
            overflow: hidden;
            padding: 15px 0 25px;
        }
        .lista-entrevistas {
            overscroll-behavior-x: contain;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: stretch;
            gap: 28px;
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 12px 5px 22px;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            cursor: grab;
            scrollbar-width: thin;
            scrollbar-color: var(--botones) var(--secundario);
        }
        .lista-entrevistas:active {
            cursor: grabbing;
        }
        .lista-entrevistas .entrevista-barra {
            flex: 0 0 560px !important;
            width: 560px !important;
            min-width: 560px !important;
            max-width: 560px !important;
            display: flex;
            flex-direction: column;
            padding: 20px;
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 20px;
            box-shadow: var(--sombra);
            scroll-snap-align: start;
        }
        .lista-entrevistas .entrevista-barra video {
            display: block;
            width: 100%;
            height: 340px;
            min-height: 340px;
            object-fit: contain;
            background: #000;
            border-radius: 14px;
            margin-bottom: 18px;
            flex-shrink: 0;
        }
        .lista-entrevistas .entrevista-barra h3 {
            font-size: 20px;
            color: var(--principal);
            margin-bottom: 7px;
        }
        .lista-entrevistas .entrevista-barra p {
            font-size: 15px;
            color: var(--texto-suave);
        }

        .lista-entrevistas::-webkit-scrollbar {
            height: 9px;
        }
        .lista-entrevistas::-webkit-scrollbar-track {
            background: var(--secundario);
            border-radius: 10px;
        }
        .lista-entrevistas::-webkit-scrollbar-thumb {
            background: var(--botones);
            border-radius: 10px;
        }
        @media (max-width: 600px) {

            .lista-entrevistas .entrevista-barra {
                flex: 0 0 85% !important;
                width: 85% !important;
                min-width: 85% !important;
                max-width: 85% !important;
            }

            .lista-entrevistas .entrevista-barra video {
                height: 280px;
                min-height: 280px;
            }
        }
            #tramite {
                position: relative;
            }

            .formulario-tramites {
                position: relative;
            }

            .select-tramites {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                text-align: left;
            }
            .selector-modal-overlay {
                position: absolute;
                inset: 0;
                z-index: 50;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
                background: rgba(20, 43, 74, 0.35);
                backdrop-filter: blur(5px);
            }

            .selector-modal-overlay.activo {
                display: flex;
            }
            .selector-modal {
                position: relative;
                width: min(750px, 95%);
                max-height: none;
                height: auto;
                overflow: visible;
                padding: 35px;
                border-radius: 20px;
                background: rgba(252, 250, 245, 0.96);
                box-shadow: 0 12px 35px rgba(20, 43, 74, 0.20);
            }
            .selector-modal h3 {
                margin: 0 0 25px;
                text-align: center;
                color: #142B4A;
                font-size: 25px;
            }
            .opciones-tramites {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }
            .opciones-tramites a {
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 75px;
                padding: 15px;
                border-radius: 12px;
                background: #F5EEDC;
                color: #142B4A;
                text-align: center;
                text-decoration: none;
                font-weight: 600;
                transition: 0.2s ease;
                font-family:cursive;
            }
            .opciones-tramites a:hover {
                background: #315B7D;
                color: white;
            }
            .cerrar-selector {
                position: absolute;
                top: 12px;
                right: 16px;
                border: none;
                background: transparent;
                color: #142B4A;
                font-size: 28px;
                cursor: pointer;
            }
            @media (max-width: 600px) {
                .selector-modal {
                    width: 95%;
                    padding: 30px 18px;
                }
                .opciones-tramites {
                    grid-template-columns: 1fr;
                }
            }
            .selector-modal h3 {
                margin: 0 30px 20px;
                color: var(--principal);
                text-align: center;
                font-family: cursive;
                font-size: 21px;
            }
            .cerrar-selector {
                position: absolute;
                top: 8px;
                right: 12px;
                width: 32px;
                height: 32px;
                border: 0;
                border-radius: 50%;
                background: var(--principal);
                color: white;
                font-size: 23px;
                cursor: pointer;
            }
            .opciones-tramites {
                display: grid;
                gap: 11px;
            }
            .opciones-tramites a {
                display: block;
                padding: 13px 15px;
                border-radius: 10px;
                background: var(--botones);
                color: white;
                text-align: center;
                text-decoration: none;
                font-weight: bold;
                transition: background .25s ease, transform .25s ease;
            }
            .opciones-tramites a:hover {
                background: var(--principal);
                transform: translateY(-2px);
            }
            #entrevista {
                padding: 15px 25px;
                min-height: auto;
            }
            .video-encabezado {
                display: flex;
                flex-direction: row !important;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                margin-bottom: 25px;
                padding: 0 5px;
            }
            .video-encabezado h2 {
                margin: 0;
                text-align: left;
            }
            .video-toggle {
                display: inline-block;
                margin: 0 0 0 auto;
                padding: 10px 18px;
                flex-shrink: 0;
            }
            .video-toggle:hover {
                background: var(--principal);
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
            #entrevista {
                padding: 14px 15px;
            }
            .video-encabezado {
                gap: 8px;
            }
            .video-encabezado h2 {
                font-size: 19px;
            }
            .video-toggle {
                padding: 9px 12px;
                font-size: 12px;
            }
        }
        .video-encabezado {
            display: flex;
            flex-direction: row !important;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 10px;
        }

        .video-encabezado h2 {
            margin: 0;
            text-align: left;
        }

        .video-toggle {
            display: inline-block;
            margin: 0;
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .selector-modal {
                width: 96%;
                padding: 28px 15px 18px;
            }

            .video-encabezado {
                align-items: flex-start;
                flex-direction: column;
            }

            .video-contenedor video {
                max-height: 300px;
            }
        }

        .selector-modal-overlay {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100vh;
            z-index: 2000;

            display: none;
            align-items: center;
            justify-content: center;

            padding: 20px;

            background: rgba(20, 43, 74, 0.30);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }

        .selector-modal-overlay.activo {
            display: flex;
        }

        .selector-modal {
            position: relative;
            width: min(750px, 95%);
            height: auto;
            max-height: none;
            overflow: visible;
            padding: 35px;
            border-radius: 20px;
            background: rgba(252, 250, 245, 0.65);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);

            border: 1px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 12px 35px rgba(20, 43, 74, 0.20);
        }

        @media (max-width: 600px) {
            .selector-modal {
                width: 96%;
                padding: 28px 15px 18px;
            }
        }

    @media (max-width: 600px) {
        .video-encabezado {
            margin-bottom: 20px;
            padding: 0 2px;
        }

        .video-toggle {
            padding: 9px 13px;
        }
        }
        #entrevista {
            padding: 20px 18px;
            min-height: auto;
        }

        .video-encabezado {
            width: 100%;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;

            gap: 10px;
            margin-bottom: 28px;
            padding: 0;
        }

        .video-encabezado h2 {
            margin: 0 !important;
            text-align: left;
            font-family: cursive;
            color: var(--principal);
        }

        .video-toggle {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;

            margin: 0 0 0 auto !important;
            padding: 11px 20px;

            background: var(--botones) !important;
            color: white !important;

            border: 2px solid var(--principal) !important;
            border-radius: 10px;

            font-family: cursive;
            font-size: 14px;
            font-weight: bold;

            cursor: pointer;
            flex-shrink: 0;

            transition: background 0.3s ease, transform 0.3s ease;
        }

        .video-toggle:hover {
            background: var(--principal) !important;
            transform: translateY(-2px);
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
            #entrevista {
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

        .video-toggle:active,
        .video-toggle[aria-expanded="true"] {
            background: var(--principal) !important;
            color: white !important;
            border-color: var(--principal) !important;
        }

        /* =====================================
   VENTANA VIDEO ACTA DE NACIMIENTO
===================================== */

#modalVideoActa {
    position: fixed;
    inset: 0;
    z-index: 2100;

    display: none;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(20, 43, 74, 0.30);

    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

#modalVideoActa.activo {
    display: flex;
}

/* CONTENEDOR TRANSPARENTE */

.ventana-video-acta {
    position: relative;

    width: min(750px, 95%);
    height: auto;

    padding: 35px;

    border-radius: 20px;

    background: rgba(252, 250, 245, 0.65);

    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    border: 1px solid rgba(255, 255, 255, 0.55);

    box-shadow: 0 12px 35px rgba(20, 43, 74, 0.20);
}

/* TÍTULO */

.ventana-video-acta h3 {
    margin: 0 35px 25px;

    color: var(--principal);

    text-align: center;

    font-family: cursive;
    font-size: 23px;
}

/* VIDEO */

.video-acta-contenedor {
    width: 100%;
    overflow: hidden;
    border-radius: 14px;
    background: #000;
}

.video-acta-contenedor video {
    display: block;

    width: 100%;
    max-height: 450px;

    object-fit: contain;

    background: #000;
    border-radius: 14px;
}

/* BOTÓN X */

#cerrarVideoActa {
    position: absolute;

    top: 12px;
    right: 14px;

    width: 34px;
    height: 34px;

    border: none;
    border-radius: 50%;

    background: var(--principal);
    color: white;

    font-size: 24px;

    cursor: pointer;
}

/* RESPONSIVE */

@media (max-width: 600px) {

    .ventana-video-acta {
        width: 96%;
        padding: 30px 15px 18px;
    }

    .ventana-video-acta h3 {
        font-size: 19px;
        margin-bottom: 20px;
    }

    .video-acta-contenedor video {
        max-height: 300px;
    }

}
/* CURRÍCULUM OCUPA LAS DOS COLUMNAS */
.herramienta-tarjeta:first-child {
    grid-column: 1 / -1;
}

</style>
</head>

<body>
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

<div class="app-frame">

    <header class="encabezado-institucional">
        <img src="imagenes/Cbtis64.png" alt="Logo CBTis No. 64">
        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
            <p></p>
        </div>
    </header>

    <main class="contenido">

        <section id="inicio">
            
    <img src="imagenes/LogoRedLipStick.png"alt="Logo DGETI"class="banner-logo">

    <div class="banner-informacion">
        <h1>Centro de Bachillerato Tecnológico Industrial y de Servicios No. 64</h1>
    </div>


</section>

        <section id="tramite">
            <h2 style="font-family:cursive;text-align:center">Trámites</h2>
           <!-- <p>Apendre a realizaer tramites en linea de manera segura sin el riesgo de revelar informacion sencicble</p>
-->

<div class="formulario-tramites">

    <button type="button"
            class="select-tramites"
            id="abrirSelectorTramite"
            aria-expanded="false"
            aria-controls="panelSelectorTramite"
            style="font-family:cursive;">

        Seleccionar trámite
        <span aria-hidden="true">⌄</span>

    </button>

    <div class="selector-modal-overlay"
         id="modalSelectorTramite"
         aria-hidden="true">

        <div class="selector-modal"
             id="panelSelectorTramite"
             role="dialog"
             aria-modal="true"
             aria-labelledby="tituloSelectorTramite">

            <button type="button"
                    class="cerrar-selector"
                    id="cerrarSelectorTramite"
                    aria-label="Cerrar">
                ×
            </button>
<br><br>
            <!--<h3 id="tituloSelectorTramite">
                Selecciona un trámite
            </h3>-->

            <div class="opciones-tramites" sytle="font-family:cursive;">

                <a href="#" id="abrirVideoActa">
                    Acta de Nacimiento
                </a>

                <a href="index.php?visita=curp">
                    CURP
                </a>

                <a href="index.php?visita=gmail">
                    G-mail
                </a>

                <a href="index.php?visita=nss">
                    Número de Seguridad Social
                </a>

            </div>
        </div>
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

</div>
</section>

<section id="entrevista">
    <div class="video-encabezado">
        <h2 style="font-family:cursive;">Comunidad</h2>

        <button type="button" class="video-toggle" id="toggleVideo"
        aria-expanded="false" aria-controls="contenidoVideo" style="font-family:cursive;">
            Ver video
        </button>
    </div>

    <div class="video-contenedor" id="contenidoVideo" hidden>
        <video controls preload="metadata"><source 
        src="videos/entrevista1.mp4"type="video/mp4">
            Tu navegador no puede reproducir este video.
        </video>
    </div>
</section>
<!-- <section id="tramite">

    <video controls width="100%">
    <source src="videos/entrevista1.mp4" type="video/mp4">
    </video>

    </section> -->
        <!--
    <section id="tramite">



    <div class="titulo-carrusel">
    <div>
        <h3></h3>
        <span></span>
    </div>
    <div class="controles-carrusel">
    </div>
    </div>

    <div class="carrusel-entrevistas">

    <div class="lista-entrevistas" id="listaEntrevistas">

       <article class="entrevista-barra">

            <video controls preload="metadata">
                <source src="videos/entrevista1.mp4" type="video/mp4">
            </video>

            <h3></h3>
            <p></p>

        </article>

        <article class="entrevista-barra">

            <video controls preload="metadata">
                <source src="videos/entrevista.mp4" type="video/mp4">
            </video>

            <h3></h3>
            <p></p>

        </article>

        <article class="entrevista-barra">

            <video controls preload="metadata">
                <source src="videos/entrevista3.mp4" type="video/mp4">
            </video>

            <h3></h3>
            <p></p>

        </article>

    </div>

    </div>

</section> -->
<section id="herramientas">
    <h2 style="font-family:cursive">Herramientas</h2>

    <div class="herramientas-grid">

        <article class="herramienta-tarjeta">

           <div class="herramienta-nombre">
                <p class="descripcion" style="font-family:cursive;">
                Organiza tu información personal, académica
                y laboral para preparar tu currículum.
            </p>
            </div>


            <a href="index.php?visita=curriculum"
               class="herramienta-enlace">
                Crear curriculum
            </a>

        </article>

       <!-- <article class="herramienta-tarjeta">

            <div class="herramienta-nombre">
                 <p class="descripcion" style="font-family:cursive;">
                Calcula el consumo eléctrico de tus aparatos
                y conoce su gasto de energía.
            </p>
            </div>
            <a href="index.php?visita=calculadora"
               class="herramienta-enlace">
                Abrir calculadora
            </a>
        </article>-->
        <article class="juego-tarjeta">
            <div class="juego-informacion">
                <h2 style="font-family:cursive">Conoce sobre trámites</h2>
                <a href="index.php?visita=juego"
                   class="juego-boton">
                    Ingresar
                </a>
            </div>
            <div class="juego-imagen">
                <img src="imagenes/juego.jpeg"
                     alt="Imagen decorativa del juego">
            </div>
        </article>
    </div>
</section>
    </main>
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


<!--    <div class="imagen-barra-contenedor">
        <img src="imagenes/StarLight.png"
             alt="Luz de Estrellas"
             class="imagen-barra">
    </div>-->

        <nav class="menu">
            <a href="#inicio" class="enlace activo">
                <span class="icono">⌂</span>
                <span class="texto">Inicio</span>
            </a>
            <a href="#tramite" class="enlace">
                <span class="icono"></span>
                <span class="texto">Trámites</span>
            </a>
            <a href="comunidad.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Comunidad</span>
            </a>
            <a href="#herramientas" class="enlace">
                <span class="icono"></span>
                <span class="texto">Herramientas</span>
            </a>
            <a href="perfil.php" class="enlace">
                <span class="icono"></span>
                <span class="texto">Perfil</span>
            </a>
        </nav>
    </aside>
<footer>
<!--<h2 style="text-align:center;">Integrantes</h2>-->
    <ol type="I" style="font-family:cursive; color: white;
                        background:#142B4A; text-align:center;
                        font-size:12px; list-style-position: inside;">
        <li>Figueroa Fuentes Caleb Ismael</li>
        <li>Figueroa Rodriguez America Guadalupe</li>
        <li>Flores Borbon Ingrid</li>
        <li>Herrera Salazar Karen Sofia</li>
        <li>Ibarra Camargo Ariana Sofia</li>
        <li>Peinado Ley Gustavo Adolfo</li>
        <li>Ramirez Alcanzar Romina</li>
        <li>Urbina Mendivil Jesus Hiram</li>
    </ol>
</footer>
</div>
<script src="botones.js"></script>
<!--<script src="musica.js"></script>-->

<script>
    const abrirSelector = document.getElementById("abrirSelectorTramite");
    const cerrarSelector = document.getElementById("cerrarSelectorTramite");
    const modalSelector = document.getElementById("modalSelectorTramite");

    function mostrarSelectorTramite() {
        modalSelector.classList.add("activo");
        modalSelector.setAttribute("aria-hidden", "false");
        abrirSelector.setAttribute("aria-expanded", "true");
    }

    function ocultarSelectorTramite() {
        modalSelector.classList.remove("activo");
        modalSelector.setAttribute("aria-hidden", "true");
        abrirSelector.setAttribute("aria-expanded", "false");
    }

    // Abrir ventana
    abrirSelector.addEventListener("click", mostrarSelectorTramite);

    // Cerrar con la X
    cerrarSelector.addEventListener("click", ocultarSelectorTramite);

    // Cerrar al hacer clic fuera de la ventana
    modalSelector.addEventListener("click", function(event) {
        if (event.target === modalSelector) {
            ocultarSelectorTramite();
        }
    });

    // Cerrar al interactuar con otra parte de la página
    document.addEventListener("click", function(event) {
        if (
            modalSelector.classList.contains("activo") &&
            !modalSelector.contains(event.target) &&
            !abrirSelector.contains(event.target)
        ) {
            ocultarSelectorTramite();
        }
    });

    document.addEventListener("keydown", function(event) {
        if (
            event.key === "Escape" &&
            modalSelector.classList.contains("activo")
        ) {
            ocultarSelectorTramite();
        }
    });

    const toggleVideo = document.getElementById("toggleVideo");
    const contenidoVideo = document.getElementById("contenidoVideo");

    toggleVideo.addEventListener("click", function() {

        const estaVisible = !contenidoVideo.hidden;

        contenidoVideo.hidden = estaVisible;

        toggleVideo.textContent = estaVisible
            ? "Ver video"
            : "Ocultar video";

        toggleVideo.setAttribute(
            "aria-expanded",
            String(!estaVisible)
        );

    });

    // =====================================
// VIDEO ACTA DE NACIMIENTO
// =====================================

const abrirVideoActa = document.getElementById("abrirVideoActa");

const modalVideoActa = document.getElementById("modalVideoActa");

const cerrarVideoActa = document.getElementById("cerrarVideoActa");

const videoActa = document.getElementById("videoActa");


// ABRIR VIDEO

abrirVideoActa.addEventListener("click", function(event) {

    event.preventDefault();

    // Ocultar el selector de trámites
    ocultarSelectorTramite();

    // Abrir la ventana del video
    modalVideoActa.classList.add("activo");

    modalVideoActa.setAttribute("aria-hidden", "false");

    // Reproducir el video
    videoActa.currentTime = 0;

    videoActa.play().catch(function() {});

});


// CERRAR VIDEO

function cerrarModalVideoActa() {

    modalVideoActa.classList.remove("activo");

    modalVideoActa.setAttribute("aria-hidden", "true");

    // Detener y reiniciar video
    videoActa.pause();

    videoActa.currentTime = 0;

    // Regresar al selector de trámites
    mostrarSelectorTramite();

}


// BOTÓN X

cerrarVideoActa.addEventListener("click", cerrarModalVideoActa);


// TECLA ESCAPE

document.addEventListener("keydown", function(event) {

    if (
        event.key === "Escape" &&
        modalVideoActa.classList.contains("activo")
    ) {

        cerrarModalVideoActa();

    }

});
</script>
<!--<script>

    const carruselEntrevistas = document.getElementById("listaEntrevistas");

    if (carruselEntrevistas) {

        let presionando = false;
        let posicionInicial = 0;
        let desplazamientoInicial = 0;

        carruselEntrevistas.addEventListener("mousedown", function(e) {

            // Permitir utilizar los controles del video
            if (e.target.closest("video, button, a")) return;

            presionando = true;
            posicionInicial = e.pageX;
            desplazamientoInicial = carruselEntrevistas.scrollLeft;

            carruselEntrevistas.style.scrollBehavior = "auto";
        });

        window.addEventListener("mouseup", function() {

            presionando = false;
            carruselEntrevistas.style.scrollBehavior = "smooth";

        });

        window.addEventListener("mousemove", function(e) {

            if (!presionando) return;

            e.preventDefault();

            const movimiento = e.pageX - posicionInicial;

            carruselEntrevistas.scrollLeft =
                desplazamientoInicial - movimiento;

        });

        carruselEntrevistas.addEventListener("mouseleave", function() {

            presionando = false;
            carruselEntrevistas.style.scrollBehavior = "smooth";

        });
    }

    const seccionCarrusel = document.querySelector(".carrusel-entrevistas");
    const listaCarrusel = document.getElementById("listaEntrevistas");

    if (seccionCarrusel && listaCarrusel) {

        seccionCarrusel.addEventListener("wheel", function(e) {

            const maximo =
                listaCarrusel.scrollWidth - listaCarrusel.clientWidth;

            const posicion = listaCarrusel.scrollLeft;

            const movimiento = Math.abs(e.deltaX) > Math.abs(e.deltaY)
                ? e.deltaX
                : e.deltaY;

            const puedeAvanzar = movimiento > 0 &&
                posicion < maximo - 2;

            const puedeRetroceder = movimiento < 0 &&
                posicion > 2;

            if (puedeAvanzar || puedeRetroceder) {

                e.preventDefault();

                listaCarrusel.scrollLeft += movimiento;

            }

        }, { passive: false });

    }
</script>-->
</body>
</html>
