
<?php
session_start();

$carpetaDatos = __DIR__ . '/datos';

if (!is_dir($carpetaDatos)) {
    mkdir($carpetaDatos, 0775, true);
}

$archivoCorreo = $carpetaDatos . '/ultimo_correo.json';
$archivoRegistros = $carpetaDatos . '/registros.json';


$correosGuardados = [];
$ultimoCorreo = '';

if (file_exists($archivoRegistros)) {

    $contenido = file_get_contents($archivoRegistros);
    $datos = json_decode($contenido, true);

    if (is_array($datos)) {

        foreach ($datos as $registro) {

            if (
                isset($registro['correo']) &&
                filter_var($registro['correo'], FILTER_VALIDATE_EMAIL)
            ) {
                $correosGuardados[] = strtolower($registro['correo']);
            }
        }

        $correosGuardados = array_values(
            array_unique($correosGuardados)
        );
    }
}


if (file_exists($archivoCorreo)) {

    $contenido = file_get_contents($archivoCorreo);
    $datosCorreo = json_decode($contenido, true);

    if (
        is_array($datosCorreo) &&
        isset($datosCorreo['correo']) &&
        filter_var($datosCorreo['correo'], FILTER_VALIDATE_EMAIL)
    ) {
        $ultimoCorreo = $datosCorreo['correo'];
    }
}


if (isset($_GET['cerrar'])) {

    $_SESSION = [];
    session_destroy();

    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $correo = strtolower(trim($_POST['correo'] ?? ''));

    if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {

 
        $registros = [];

        if (file_exists($archivoRegistros)) {

            $contenido = file_get_contents($archivoRegistros);
            $datos = json_decode($contenido, true);

            if (is_array($datos)) {
                $registros = $datos;
            }
        }


        $encontrado = false;
        $fechaActual = date('Y-m-d H:i:s');

        foreach ($registros as &$registro) {

            if (
                isset($registro['correo']) &&
                strtolower($registro['correo']) === $correo
            ) {

                $registro['fecha'] = $fechaActual;
                $encontrado = true;
                break;
            }
        }

        unset($registro);


        if (!$encontrado) {

            $registros[] = [
                'correo' => $correo,
                'fecha' => $fechaActual
            ];
        }

        $guardado = file_put_contents(
            $archivoRegistros,
            json_encode(
                $registros,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            ),
            LOCK_EX
        );

        if ($guardado === false) {

            $error = 'No se pudo guardar el correo. Inténtalo nuevamente.';

        } else {


            $_SESSION['correo'] = $correo;


            $guardadoUltimo = file_put_contents(
                $archivoCorreo,
                json_encode(
                    ['correo' => $correo],
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                ),
                LOCK_EX
            );

            if ($guardadoUltimo === false) {

                $error = 'No se pudo guardar el último correo.';

            } else {

    // =====================================
    // CONTADOR GENERAL DE VISITAS
    // =====================================

    $archivoVisitas = $carpetaDatos . '/contador_visitas.json';

    // Crear archivo si todavía no existe
    if (!file_exists($archivoVisitas)) {
        file_put_contents(
            $archivoVisitas,
            json_encode(['visitas' => 0]),
            LOCK_EX
        );
    }

    // Abrir archivo para actualizar el contador
    $archivo = fopen($archivoVisitas, 'c+');

    if ($archivo !== false) {

        // Evitar errores si dos personas entran al mismo tiempo
        flock($archivo, LOCK_EX);

        $contenido = stream_get_contents($archivo);
        $datosVisitas = json_decode($contenido, true);

        $totalVisitas = isset($datosVisitas['visitas'])
            ? (int)$datosVisitas['visitas']
            : 0;

        // Sumar una visita
        $totalVisitas++;

        // Guardar solamente el número de visitas
        rewind($archivo);
        ftruncate($archivo, 0);

        fwrite(
            $archivo,
            json_encode(
                ['visitas' => $totalVisitas],
                JSON_PRETTY_PRINT
            )
        );

        fflush($archivo);
        flock($archivo, LOCK_UN);
        fclose($archivo);
    }

    header('Location: index.php');
    exit;
}
        }

    } else {

        $error = 'Ingresa un correo electrónico válido.';
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bienvenido | Navojoa Conecta 2.0</title>

<style>

:root {
    --principal: #142B4A;
    --secundario: #F5EEDC;
    --botones: #315B7D;
    --fondo: #FCFAF5;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    background: var(--fondo);
    font-family: cursive;
    color: var(--principal);
}

.panel-info {
    width: 55%;
    min-height: 100vh;
    color: var(--secundario);
    padding: 65px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    position: relative;
    overflow: hidden;

    background-image: url("imagenes/bannerfinal.png");

background-size: cover;
background-position: center;
background-repeat: no-repeat;
}

.panel-info h1 {
    font-size: clamp(30px, 4vw, 52px);
    margin-bottom: 30px;
    color: black;
}

.panel-info p {
    font-size: clamp(16px, 2vw, 25px);
    line-height: 1.5;
    max-width: 520px;
    color:black;
}

.panel-login {
    width: 45%;
    min-height: 100vh;
    padding: 45px 35px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    text-align: center;
}

.logo {
    width: 220px;
    height: 220px;
    margin-bottom: 20px;

    display: flex;
    justify-content: center;
    align-items: center;
}

.logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.panel-login h2 {
    font-size: clamp(35px, 4vw, 60px);
    margin-bottom: 35px;
}

form {
    width: 100%;
    max-width: 400px;

    display: flex;
    flex-direction: column;
    align-items: center;
}

label {
    display: block;
    width: 100%;
    text-align: center;
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 18px;
    color: #111;
}

input {
    display: block;
    width: 100%;
    padding: 17px 22px;

    border: 1.5px solid var(--principal);
    border-radius: 17px;

    background: transparent;
    font-size: 17px;
    color: var(--principal);

    margin-bottom: 25px;
    text-align: center;
}

input:focus {
    outline: 2px solid var(--botones);
    outline-offset: 3px;
}

button {
    display: block;
    width: 100%;
    padding: 15px;

    border: 0;
    border-radius: 15px;

    background: var(--botones);
    font-family: cursive;
    font-size: 23px;
    font-weight: bold;
    color: white;

    cursor: pointer;
    transition: .3s ease;
}

button:hover {
    background: var(--principal);
    transform: translateY(-3px);
}

.error {
    width: 100%;
    color: #a00;
    text-align: center;
    margin-bottom: 18px;
}

.decoracion {
    font-size: 25px;
    letter-spacing: 5px;
    margin-top: 40px;
    color: #111;
    text-align: center;
}

@media (max-width: 700px) {

    body {
        flex-direction: column;
        min-height: 100vh;
    }

    .panel-info {
        width: 100%;
        min-height: 42vh;
        padding: 35px 25px;

        background-position: center;
        background-size: cover;
    }

    .panel-info h1 {
        font-size: 32px;
        margin-bottom: 15px;
    }

    .panel-info p {
        font-size: 17px;
        max-width: 100%;
        line-height: 1.4;
    }

    .panel-login {
        width: 100%;
        min-height: 58vh;
        padding: 35px 25px;

        justify-content: center;
    }

.logo {
    width: 160px;
    height: 160px;
    margin-bottom: 15px;
}

    .panel-login h2 {
        font-size: 38px;
        margin-bottom: 25px;
    }

    form {
        width: 100%;
        max-width: 380px;
    }

    label {
        font-size: 20px;
        margin-bottom: 15px;
    }

    input {
        padding: 15px;
        font-size: 16px;
    }

    button {
        padding: 13px;
        font-size: 21px;
    }

    .decoracion {
        font-size: 18px;
        letter-spacing: 3px;
        margin-top: 30px;
    }
}

@media (max-width: 380px) {

    .panel-info {
        min-height: 38vh;
        padding: 25px 20px;
    }

    .panel-info h1 {
        font-size: 27px;
    }

    .panel-info p {
        font-size: 15px;
    }

    .panel-login {
        padding: 25px 20px;
    }

    .panel-login h2 {
        font-size: 32px;
    }

    .decoracion {
        font-size: 15px;
        letter-spacing: 2px;
    }
}
/* =========================================
   CONTROLES DE MÚSICA
========================================= */

.controles-musica {
    width: 100%;
    max-width: 280px;
    margin-top: 15px;
    padding: 10px 14px;

    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;

    background: var(--secundario);
    border: none;
    border-radius: 12px;

    box-shadow: 0 4px 12px rgba(20, 43, 74, 0.15);
}

/* =========================================
   BOTONES DEL REPRODUCTOR
========================================= */

.botones-musica {
    width: 100%;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.botones-musica button {
    width: 76px;
    height: 38px;
    padding: 4px 10px;

    background: var(--botones);
    color: white;

    border: none;
    border-radius: 9px;

    font-family: cursive;
    font-size: 22px;

    cursor: pointer;
    transition: .3s ease;
}

.botones-musica button:hover {
    background: var(--principal);
    transform: translateY(-2px);
}

.control-volumen {
    width: 100%;

    display: flex;
    flex-direction: column;
    gap: 4px;
}

.control-volumen label {
    margin: 0;
    font-size: 12px;
    color: var(--principal);
}

#volumenMusica {
    width: 100%;
    height: 18px;
    margin: 0;
    padding: 0;

    border: none;
    background: transparent;

    accent-color: var(--botones);
    cursor: pointer;
}


</style>
</head>

<body>

<section class="panel-info">
    <h1>Navojoa Conecta 2.0</h1>
    <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad.
    </p>
</section>

<section class="panel-login">

    <div class="logo">
    <img src="imagenes/LogoPaec.png" alt="Logo de Navojoa Conecta 2.0">
    </div>

    <h2>Bienvenido</h2>

    <form method="post" action="login.php">

        <label for="correo">
            Correo electrónico:
        </label>


<input
    type="email"
    id="correo"
    name="correo"
    placeholder="Ingresa tu correo"
    value="<?php echo htmlspecialchars($ultimoCorreo, ENT_QUOTES, 'UTF-8'); ?>"
    list="correosGuardados"
    required
    autocomplete="email"
>

<datalist id="correosGuardados">
    <?php foreach ($correosGuardados as $correoGuardado): ?>
        <option value="<?php echo htmlspecialchars($correoGuardado, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endforeach; ?>
</datalist>


        <?php if ($error): ?>
            <p class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <button type="submit">
            Entrar
        </button>

    </form>
<!--
<div class="controles-musica">

    <div class="botones-musica">

        <button id="btnAnterior" type="button" aria-label="Canción anterior">
            ⏮
        </button>

        <button id="btnMusica" type="button" aria-label="Reproducir música">
            ▶
        </button>

        <button id="btnSiguiente" type="button" aria-label="Siguiente canción">
            ⏭
        </button>

    </div>

    <div class="control-volumen">

        <label for="volumenMusica"></label>

        <input
            type="range"
            id="volumenMusica"
            min="0"
            max="1"
            step="0.01"
            value="0.3"
        >

    </div>

</div>
        -->
    <div class="decoracion">
        
    </div>

</section>

<!--<script src="musica.js"></script>-->

</body>
</html>
