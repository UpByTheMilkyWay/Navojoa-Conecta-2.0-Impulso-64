
<?php
session_start();



$archivoVisitas = __DIR__ . '/datos/contador_visitas.json';

$totalVisitas = 0;

if (file_exists($archivoVisitas)) {

    $datosVisitas = json_decode(
        file_get_contents($archivoVisitas),
        true
    );

    if (is_array($datosVisitas)) {
        $totalVisitas = (int)($datosVisitas['visitas'] ?? 0);
    }
}

$carpetaSubidas = __DIR__ . DIRECTORY_SEPARATOR . "uploads_comunidad";

if (!is_dir($carpetaSubidas)) {
    $creada = mkdir($carpetaSubidas, 0755, true);
} else {
    $creada = true;
}

clearstatcache(true, $carpetaSubidas);

if (!$creada && !is_dir($carpetaSubidas)) {
    die("No se pudo crear la carpeta uploads_comunidad. Revisa los permisos.");
}

$archivoPublicaciones = __DIR__ . "/publicaciones_comunidad.json";
$archivoEncuestas = __DIR__ . "/encuestas_comunidad.json";
$archivoComentarios = __DIR__ . "/comentarios_comunidad.json";

$archivoSugerencias = __DIR__ . "/sugerencias_comunidad.json";
$archivoMeGusta = __DIR__ . "/me_gusta_sugerencias.json";

foreach ([$archivoPublicaciones, $archivoEncuestas, $archivoComentarios] as $archivoInicial) {
    if (!file_exists($archivoInicial)) {
        file_put_contents($archivoInicial, "[]", LOCK_EX);
    }
}

foreach ([
    $archivoPublicaciones,
    $archivoEncuestas,
    $archivoComentarios,
    $archivoSugerencias,
    $archivoMeGusta
] as $archivoInicial) {

    if (!file_exists($archivoInicial)) {
        file_put_contents($archivoInicial, "[]", LOCK_EX);
    }
}

if (!isset($_SESSION["opiniones"])) {
    $_SESSION["opiniones"] = [];
}

function escaparComunidad($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, "UTF-8");
}

function leerDatosComunidad($archivo) {
    if (!file_exists($archivo)) {
        return [];
    }

    $contenido = file_get_contents($archivo);
    $datos = json_decode($contenido, true);

    return is_array($datos) ? $datos : [];
}

function guardarDatosComunidad($archivo, $datos) {
    return file_put_contents(
        $archivo,
        json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false;
}

/* =====================================
   GUARDAR NUEVAS SUGERENCIAS
===================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["enviar_sugerencia"])
) {
    $textoSugerencia = trim($_POST["sugerencia"] ?? "");
    $correo = strtolower(trim($_SESSION["correo"] ?? ""));

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["mensaje_comunidad"] = "Debes iniciar sesión para enviar una sugerencia.";

    } elseif ($textoSugerencia === "" || mb_strlen($textoSugerencia) > 500) {
        $_SESSION["mensaje_comunidad"] = "Escribe una sugerencia de máximo 500 caracteres.";

    } else {
        $sugerencias = leerDatosComunidad($archivoSugerencias);

        $sugerencias[] = [
            "id" => bin2hex(random_bytes(8)),
            "correo" => $correo,
            "texto" => $textoSugerencia,
            "fecha" => date("Y-m-d H:i:s")
        ];

        if (guardarDatosComunidad($archivoSugerencias, $sugerencias)) {
            $_SESSION["mensaje_comunidad"] = "Tu sugerencia se publicó correctamente.";
        } else {
            $_SESSION["mensaje_comunidad"] = "No se pudo guardar tu sugerencia.";
        }
    }
    $_SESSION["abrir_modal_sugerencias"] = true;

    header("Location: comunidad.php");
    exit;
}

function alternarMeGustaSugerencia($archivo, $idSugerencia, $identificadorCorreo) {

    $archivoBloqueado = fopen($archivo, "c+");

    if ($archivoBloqueado === false) {
        return false;
    }

    if (!flock($archivoBloqueado, LOCK_EX)) {
        fclose($archivoBloqueado);
        return false;
    }

    rewind($archivoBloqueado);
    $contenido = stream_get_contents($archivoBloqueado);

    $reacciones = json_decode($contenido ?: "[]", true);

    if (!is_array($reacciones)) {
        flock($archivoBloqueado, LOCK_UN);
        fclose($archivoBloqueado);
        return false;
    }

    if (
        !isset($reacciones[$idSugerencia]) ||
        !is_array($reacciones[$idSugerencia])
    ) {
        $reacciones[$idSugerencia] = [];
    }

    $yaReacciono = in_array(
        $identificadorCorreo,
        $reacciones[$idSugerencia],
        true
    );

    if ($yaReacciono) {
        // Si ya había reaccionado, quitar la reacción.
        $reacciones[$idSugerencia] = array_values(
            array_filter(
                $reacciones[$idSugerencia],
                function ($correoGuardado) use ($identificadorCorreo) {
                    return $correoGuardado !== $identificadorCorreo;
                }
            )
        );

        $estado = "quitado";

    } else {
        // Si todavía no había reaccionado, agregarla.
        $reacciones[$idSugerencia][] = $identificadorCorreo;
        $estado = "agregado";
    }

    $nuevoContenido = json_encode(
        $reacciones,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    rewind($archivoBloqueado);
    ftruncate($archivoBloqueado, 0);

    $guardado = fwrite($archivoBloqueado, $nuevoContenido) !== false;

    fflush($archivoBloqueado);
    flock($archivoBloqueado, LOCK_UN);
    fclose($archivoBloqueado);

    return $guardado ? $estado : false;
}


if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["alternar_me_gusta"])
) {
    $idSugerencia = trim($_POST["id_sugerencia"] ?? "");
    $correo = strtolower(trim($_SESSION["correo"] ?? ""));

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["mensaje_comunidad"] = "Debes iniciar sesión para reaccionar.";

    } elseif (!preg_match('/^[a-f0-9]{16}$/', $idSugerencia)) {
        $_SESSION["mensaje_comunidad"] = "La sugerencia seleccionada no es válida.";

    } else {
        $sugerencias = leerDatosComunidad($archivoSugerencias);
        $existeSugerencia = false;

        foreach ($sugerencias as $sugerencia) {
            if (($sugerencia["id"] ?? "") === $idSugerencia) {
                $existeSugerencia = true;
                break;
            }
        }

        if (!$existeSugerencia) {
            $_SESSION["mensaje_comunidad"] = "La sugerencia ya no existe.";

        } else {
$identificadorCorreo = $correo;
            $resultado = alternarMeGustaSugerencia(
                $archivoMeGusta,
                $idSugerencia,
                $identificadorCorreo
            );

            if ($resultado === "agregado") {
                $_SESSION["mensaje_comunidad"] = "Te gusta esta sugerencia.";

            } elseif ($resultado === "quitado") {
                $_SESSION["mensaje_comunidad"] = "Quitaste tu reacción.";

            } else {
                $_SESSION["mensaje_comunidad"] = "No se pudo actualizar tu reacción.";
            }
        }
    }

    header("Location: comunidad.php");
    exit;
}


$publicaciones = leerDatosComunidad($archivoPublicaciones);
$encuestas = leerDatosComunidad($archivoEncuestas);

$sugerencias = leerDatosComunidad($archivoSugerencias);
$reaccionesSugerencias = leerDatosComunidad($archivoMeGusta);


/* =====================================
   LEER COMENTARIOS DESDE JSON
===================================== */

$comentarios = leerDatosComunidad($archivoComentarios);

/* =====================================
   GUARDAR NUEVOS COMENTARIOS EN JSON
===================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["enviar_comentario"])
) {
    $comentario = trim($_POST["comentario"] ?? "");
    $correo = strtolower(trim($_SESSION["correo"] ?? ""));

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $_SESSION["mensaje_comunidad"] = "Debes iniciar sesión para comentar.";

    } elseif ($comentario === "" || mb_strlen($comentario) > 500) {

        $_SESSION["mensaje_comunidad"] = "Escribe un comentario de máximo 500 caracteres.";

    } else {

        $comentarios = leerDatosComunidad($archivoComentarios);

        $nuevoComentario = [
            "id" => bin2hex(random_bytes(8)),
            "correo" => $correo,
            "texto" => $comentario,
            "fecha" => date("Y-m-d H:i:s"),
            "respuestas" => []
        ];

        $comentarios[] = $nuevoComentario;

        if (guardarDatosComunidad($archivoComentarios, $comentarios)) {

            $_SESSION["mensaje_comunidad"] = "Tu comentario se publicó correctamente.";

        } else {

            $_SESSION["mensaje_comunidad"] = "No se pudo guardar el comentario.";
        }
    }

    header("Location: comunidad.php#comentarios");
    exit;
}

/* =====================================
   GUARDAR RESPUESTAS EN JSON
===================================== */

if (
    $_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["responder_comentario"])
) {

    $idComentario = trim($_POST["id_comentario"] ?? "");

    $respuesta = trim($_POST["respuesta_comentario"] ?? "");

    $correo = strtolower(trim($_SESSION["correo"] ?? ""));

    if ($correo === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $_SESSION["mensaje_comunidad"] = "Debes iniciar sesión para responder.";

    } elseif (!preg_match('/^[a-f0-9]{16}$/', $idComentario)) {

        $_SESSION["mensaje_comunidad"] = "El comentario seleccionado no es válido.";

    } elseif ($respuesta === "" || mb_strlen($respuesta) > 500) {

        $_SESSION["mensaje_comunidad"] = "Escribe una respuesta de máximo 500 caracteres.";

    } else {

        $comentarios = leerDatosComunidad($archivoComentarios);

        $encontrado = false;

        foreach ($comentarios as &$comentarioGuardado) {

            if (($comentarioGuardado["id"] ?? "") === $idComentario) {

                $encontrado = true;

                if (!isset($comentarioGuardado["respuestas"]) ||
                    !is_array($comentarioGuardado["respuestas"])) {

                    $comentarioGuardado["respuestas"] = [];
                }

                $comentarioGuardado["respuestas"][] = [
                    "correo" => $correo,
                    "texto" => $respuesta,
                    "fecha" => date("Y-m-d H:i:s")
                ];

                break;
            }
        }

        unset($comentarioGuardado);

        if (!$encontrado) {

            $_SESSION["mensaje_comunidad"] = "El comentario ya no existe.";

        } elseif (guardarDatosComunidad($archivoComentarios, $comentarios)) {

            $_SESSION["mensaje_comunidad"] = "Tu respuesta se publicó correctamente.";

        } else {

            $_SESSION["mensaje_comunidad"] = "No se pudo guardar la respuesta.";
        }
    }

    header("Location: comunidad.php#comentarios");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["subir_archivo"])) {
    $categoria = strtolower(trim((string)($_POST["categoria"] ?? "")));
    $titulo = trim((string)($_POST["titulo_archivo"] ?? ""));
    $descripcion = trim((string)($_POST["descripcion_archivo"] ?? ""));
    $archivoSubido = $_FILES["archivo_comunidad"] ?? null;


    $categoriasPermitidas = ["entrevistas"];

    $extensionesPermitidas = [
        "mp4", "webm", "mov", "m4v",
        "mp3", "wav", "ogg", "m4a",
        "pdf", "doc", "docx", "xls", "xlsx", "csv",
        "ppt", "pptx", "txt",
        "png", "jpg", "jpeg", "gif", "webp"
    ];

    $mensaje = "";

    if (!in_array($categoria, $categoriasPermitidas, true)) {
        $mensaje = "Selecciona una sección válida para publicar el archivo.";
    } elseif ($titulo === "" || mb_strlen($titulo) > 100) {
        $mensaje = "Escribe un título de máximo 100 caracteres.";
    } elseif (mb_strlen($descripcion) > 500) {
        $mensaje = "La descripción no puede superar 500 caracteres.";
    } elseif (
        !$archivoSubido ||
        !isset($archivoSubido["error"]) ||
        $archivoSubido["error"] !== UPLOAD_ERR_OK
    ) {
        $erroresSubida = [
            UPLOAD_ERR_INI_SIZE => "El archivo supera el límite configurado en PHP (upload_max_filesize).",
            UPLOAD_ERR_FORM_SIZE => "El archivo supera el tamaño permitido por el formulario.",
            UPLOAD_ERR_PARTIAL => "El archivo solo se recibió parcialmente. Intenta subirlo de nuevo.",
            UPLOAD_ERR_NO_FILE => "Selecciona un archivo antes de publicar.",
            UPLOAD_ERR_NO_TMP_DIR => "El servidor no tiene una carpeta temporal configurada.",
            UPLOAD_ERR_CANT_WRITE => "El servidor no pudo escribir el archivo.",
            UPLOAD_ERR_EXTENSION => "Una extensión de PHP detuvo la subida."
        ];

        $codigoError = $archivoSubido["error"] ?? UPLOAD_ERR_NO_FILE;
        $mensaje = $erroresSubida[$codigoError] ?? "No se pudo recibir el archivo. Intenta de nuevo.";
    } elseif (!is_uploaded_file($archivoSubido["tmp_name"])) {
        $mensaje = "El archivo recibido no es una subida válida.";
    } elseif ($archivoSubido["size"] <= 0 || $archivoSubido["size"] > 25 * 1024 * 1024) {
        $mensaje = "El archivo debe pesar más de 0 bytes y no superar 25 MB.";
    } else {
        $extension = strtolower(pathinfo((string)$archivoSubido["name"], PATHINFO_EXTENSION));

        if (!in_array($extension, $extensionesPermitidas, true)) {
            $mensaje = "Formato no permitido. Usa imagen, video, audio, PDF o documento compatible.";
        } else {
            if (
                !is_dir($carpetaSubidas) &&
                !mkdir($carpetaSubidas, 0755, true) &&
                !is_dir($carpetaSubidas)
            ) {
                $mensaje = "No se pudo crear la carpeta uploads_comunidad.";
            } else {
                $nombreSeguro = bin2hex(random_bytes(16)) . "." . $extension;
                $rutaDestino = $carpetaSubidas . DIRECTORY_SEPARATOR . $nombreSeguro;

                if (move_uploaded_file($archivoSubido["tmp_name"], $rutaDestino)) {
                    $nuevaPublicacion = [
                        "id" => bin2hex(random_bytes(8)),
                        "categoria" => $categoria,
                        "titulo" => $titulo,
                        "descripcion" => $descripcion,
                        "archivo" => "uploads_comunidad/" . $nombreSeguro,
                        "nombre_original" => basename((string)$archivoSubido["name"]),
                        "fecha" => date("Y-m-d H:i:s")
                    ];

                    $publicaciones[] = $nuevaPublicacion;

                    if (guardarDatosComunidad($archivoPublicaciones, $publicaciones)) {
                        $_SESSION["mensaje_comunidad"] = "El archivo se publicó correctamente.";
                        header("Location: comunidad.php#" . $categoria);
                        exit;
                    }

                    array_pop($publicaciones);
                    @unlink($rutaDestino);

                    $mensaje = "El archivo se subió, pero no se pudo guardar en publicaciones_comunidad.json. Revisa los permisos del archivo.";
                } else {
                    $mensaje = "No se pudo guardar el archivo. Revisa los permisos de uploads_comunidad.";
                }
            }
        }
    }

    $_SESSION["mensaje_comunidad"] = $mensaje;

    $destino = in_array($categoria, $categoriasPermitidas, true)
        ? $categoria
        : "entrevistas";

    header("Location: comunidad.php#" . $destino);
    exit;
}

function mostrarArchivosComunidad($publicaciones, $categoria) {
    $hayArchivos = false;

    if (!is_array($publicaciones)) {
        $publicaciones = [];
    }

    foreach (array_reverse($publicaciones) as $publicacion) {
        if (
            !is_array($publicacion) ||
            ($publicacion["categoria"] ?? "") !== $categoria
        ) {
            continue;
        }

        $rutaOriginal = str_replace(
            "\\",
            "/",
            (string)($publicacion["archivo"] ?? "")
        );

        if (
            $rutaOriginal === "" ||
            strpos($rutaOriginal, "uploads_comunidad/") !== 0 ||
            strpos($rutaOriginal, "..") !== false
        ) {
            continue;
        }

        $rutaDisco = __DIR__ . DIRECTORY_SEPARATOR .
            str_replace("/", DIRECTORY_SEPARATOR, $rutaOriginal);

        $rutaWeb = implode(
            "/",
            array_map("rawurlencode", explode("/", $rutaOriginal))
        );

        $hayArchivos = true;
        $tituloPlano = (string)($publicacion["titulo"] ?? "Publicación");
        $titulo = escaparComunidad($tituloPlano);
        $descripcion = escaparComunidad($publicacion["descripcion"] ?? "");
        $ruta = escaparComunidad($rutaWeb);
        $nombre = escaparComunidad(
            $publicacion["nombre_original"] ?? basename($rutaOriginal)
        );
        $fecha = escaparComunidad($publicacion["fecha"] ?? "");
        $extension = strtolower(pathinfo($rutaOriginal, PATHINFO_EXTENSION));

        echo '<article class="publicacion-comunidad">';
        echo '<h3>' . $titulo . '</h3>';

        if ($descripcion !== "") {
            echo '<p class="descripcion-publicacion">' .
                nl2br($descripcion) . '</p>';
        }

        if (!is_file($rutaDisco)) {
            echo '<p class="sin-opiniones">....</p>';
        } elseif (in_array($extension, ["mp4", "webm", "mov", "m4v"], true)) {
            $mimeVideo = [
                "mp4" => "video/mp4",
                "webm" => "video/webm",
                "mov" => "video/quicktime",
                "m4v" => "video/x-m4v"
            ][$extension];

            echo '<video controls preload="metadata" class="archivo-video">';
            echo '<source src="' . $ruta . '" type="' . $mimeVideo . '">';
            echo 'Tu navegador no puede reproducir este video.';
            echo '</video>';
        } elseif (in_array($extension, ["mp3", "wav", "ogg", "m4a"], true)) {
            $mimeAudio = [
                "mp3" => "audio/mpeg",
                "wav" => "audio/wav",
                "ogg" => "audio/ogg",
                "m4a" => "audio/mp4"
            ][$extension];

            echo '<audio controls preload="metadata" class="archivo-audio">';
            echo '<source src="' . $ruta . '" type="' . $mimeAudio . '">';
            echo 'Tu navegador no puede reproducir este audio.';
            echo '</audio>';
        } elseif (in_array($extension, ["png", "jpg", "jpeg", "gif", "webp"], true)) {
            echo '<a href="' . $ruta . '" target="_blank" rel="noopener noreferrer">';
            echo '<img class="archivo-imagen" src="' . $ruta .
                '" alt="Imagen publicada: ' . $titulo . '">';
            echo '</a>';
        } elseif ($extension === "pdf") {
            echo '<iframe src="' . $ruta . '" title="Documento PDF: ' .
                $titulo . '" loading="lazy" style="display:block;width:100%;height:420px;border:1px solid var(--borde);border-radius:8px;margin:12px 0"></iframe>';
        }

        if (is_file($rutaDisco)) {
            echo '<p class="enlace-archivo"><a href="' . $ruta .
                '" target="_blank" rel="noopener noreferrer">Abrir o descargar: ' .
                $nombre . '</a></p>';
        }

        echo '<small class="fecha-publicacion">Publicado: ' . $fecha . '</small>';
        echo '</article>';
    }

    if (!$hayArchivos) {
        echo '<p class="sin-opiniones">Todavía no hay publicaciones en esta sección</p>';
    }
}

/* =====================================
   MOSTRAR COMENTARIOS Y RESPUESTAS
===================================== */

function mostrarComentariosComunidad($comentarios) {

    if (empty($comentarios)) {
        echo '<p class="sin-opiniones">Todavía no hay comentarios. ¡Sé el primero en participar!</p>';
        return;
    }

    foreach (array_reverse($comentarios) as $comentario) {

        $idOriginal = (string)($comentario["id"] ?? "");
        $id = escaparComunidad($idOriginal);

        $correo = escaparComunidad($comentario["correo"] ?? "");
        $texto = escaparComunidad($comentario["texto"] ?? "");
        $fecha = escaparComunidad($comentario["fecha"] ?? "");

        $respuestas = is_array($comentario["respuestas"] ?? null)
            ? $comentario["respuestas"]
            : [];

        $cantidad = count($respuestas);

        echo '<article class="publicacion-comunidad comentario-publicacion">';

        echo '<strong class="correo-comentario">' . $correo . '</strong>';

        echo '<p class="texto-comentario">' . nl2br($texto) . '</p>';

        echo '<small class="fecha-publicacion">' . $fecha . '</small>';

        /* BOTÓN RESPONDER */
        echo '<button type="button" class="boton-publicar boton-responder" ';
        echo 'onclick="abrirFormularioRespuestaComentario(\'' . $id . '\')">';
        echo 'Responder';
        echo '</button>';

        /* FORMULARIO OCULTO */
        echo '<form id="formulario-respuesta-comentario-' . $id . '" ';
        echo 'class="formulario-respuesta-comentario" ';
        echo 'method="POST" action="comunidad.php#comentarios" hidden>';

        echo '<input type="hidden" name="id_comentario" value="' . $id . '">';

        echo '<label for="respuesta-comentario-' . $id . '">Escribe tu respuesta</label>';

        echo '<textarea id="respuesta-comentario-' . $id . '" ';
        echo 'name="respuesta_comentario" maxlength="500" rows="3" ';
        echo 'placeholder="Escribe tu respuesta..." required></textarea>';

        echo '<button type="submit" name="responder_comentario" ';
        echo 'class="boton-publicar">Enviar respuesta</button>';

        echo '</form>';

        if ($cantidad > 0) {

            echo '<button type="button" ';
            echo 'class="boton-publicar boton-ver-respuestas" ';
            echo 'aria-expanded="false" ';
            echo 'onclick="alternarRespuestasComentario(\'' . $id . '\', this)">';
            echo 'Respuestas (' . $cantidad . ')';
            echo '</button>';

            echo '<div id="respuestas-comentario-' . $id . '" ';
            echo 'class="respuestas-comentario" hidden>';

            echo '<img src="imagenes/StarLight.png" alt="" class="imagen-starlight">';

            foreach ($respuestas as $respuesta) {

                $correoRespuesta = escaparComunidad($respuesta["correo"] ?? "");
                $textoRespuesta = escaparComunidad($respuesta["texto"] ?? "");
                $fechaRespuesta = escaparComunidad($respuesta["fecha"] ?? "");

                echo '<div class="respuesta-encuesta">';

                echo '<strong class="correo-comentario">' . $correoRespuesta . '</strong>';

                echo '<p>' . nl2br($textoRespuesta) . '</p>';

                echo '<small>' . $fechaRespuesta . '</small>';

                echo '</div>';
            }

            echo '</div>';
        }

        echo '</article>';
    }
}

function mostrarSugerenciasComunidad($sugerencias, $reacciones, $correoActual) {

    if (empty($sugerencias)) {
        echo '<p class="sin-opiniones">';
        echo 'Todavía no hay sugerencias. ¡Comparte la primera!';
        echo '</p>';
        return;
    }

$identificadorActual = strtolower(trim($correoActual));

    foreach (array_reverse($sugerencias) as $sugerencia) {

        $idOriginal = (string)($sugerencia["id"] ?? "");
        $id = escaparComunidad($idOriginal);

        $correo = escaparComunidad($sugerencia["correo"] ?? "");
        $texto = escaparComunidad($sugerencia["texto"] ?? "");
        $fecha = escaparComunidad($sugerencia["fecha"] ?? "");

        $usuariosQueReaccionaron = $reacciones[$idOriginal] ?? [];

        if (!is_array($usuariosQueReaccionaron)) {
            $usuariosQueReaccionaron = [];
        }

        $cantidadMeGusta = count($usuariosQueReaccionaron);

        $yaReacciono = in_array(
            $identificadorActual,
            $usuariosQueReaccionaron,
            true
        );

        echo '<article class="publicacion-comunidad sugerencia-publicacion">';

        echo '<strong class="correo-comentario">' . $correo . '</strong>';

        echo '<p class="texto-comentario">' . nl2br($texto) . '</p>';

        echo '<small class="fecha-publicacion">' . $fecha . '</small>';

        echo '<form method="POST" action="comunidad.php" class="formulario-me-gusta">';

        echo '<input type="hidden" name="id_sugerencia" value="' . $id . '">';

        echo '<button type="submit" name="alternar_me_gusta" ';
        echo 'class="boton-me-gusta' . ($yaReacciono ? ' reaccion-activa' : '') . '" ';
        echo 'aria-label="' . ($yaReacciono ? 'Quitar me gusta' : 'Dar me gusta') . '">';

        echo '<span class="estrella-me-gusta">★</span>';
        echo '<span class="contador-me-gusta">' . $cantidadMeGusta . '</span>';

        echo '</button>';
        echo '</form>';

        echo '</article>';
    }
}

$conteos = [
    "entrevistas" => 0,
    "comentarios" => count($comentarios)
];

foreach ($publicaciones as $publicacion) {
    $categoriaPublicacion = $publicacion["categoria"] ?? "";

    if (isset($conteos[$categoriaPublicacion])) {
        $conteos[$categoriaPublicacion]++;
    }
}

$secciones = [
    [
        "categoria" => "comentarios",
        "titulo" => "Comentarios de la comunidad",
        "cantidad" => $conteos["comentarios"] . " comentarios",
        "icono" => "▤",
        "descripcion" => "Comparte tus ideas y responde a los demás integrantes.",
        "boton" => "Ver comentarios",
        "enlace" => "#comentarios"
    ]
];
$mensajeComunidad = $_SESSION["mensaje_comunidad"] ?? "";
unset($_SESSION["mensaje_comunidad"]);

$abrirModalSugerencias = !empty($_SESSION["abrir_modal_sugerencias"]);
unset($_SESSION["abrir_modal_sugerencias"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comunidad | Navojoa Conecta 2.0</title>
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
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 20px;
}

body {
    background: var(--fondo);
    color: var(--texto);
    line-height: 1.6;
    padding-bottom: 100px;
    overflow-x: hidden;
}

button, input, textarea, select {
    font-family: Arial, sans-serif;
    font-size: inherit;
}

a {
    text-decoration: none;
}


.app-frame {
    width: 100%;
    max-width: 560px;
    min-height: 100vh;
    margin: 0 auto;
    background: var(--fondo);
    box-shadow: 0 0 28px rgba(20, 43, 74, 0.08);
    overflow: hidden;
}

.contenido {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    padding: 25px;
    min-height: 100vh;
    min-width: 0;
    overflow-wrap: anywhere;
}
.contenido img,
.contenido video,
.contenido iframe {
    max-width: 100%;
}

.comunidad-encabezado {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 20px;
    margin-bottom: 25px;
    background: var(--principal);
    border: 1px solid var(--borde);
    border-radius: 18px;
    box-shadow: var(--sombra);
}

.comunidad-encabezado img {
    width: 75px;
    height: 75px;
    object-fit: contain;
    border-radius: 14px;
}

.comunidad-encabezado h2,
.comunidad-encabezado p {
    color: var(--blanco);
}

.comunidad-encabezado p {
    margin-top: 3px;
    font-weight: bold;
    font-size: 13px;
}


.comunidad-titulo {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    padding: 20px;
    background: var(--blanco);
    border: 1px solid var(--borde);
    border-radius: 18px;
}

.logo-somos-toros {
    width: 95px;
    height: 95px;
    flex-shrink: 0;
    object-fit: contain;
}

.comunidad-titulo-informacion {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.comunidad-titulo h1 {
    color: var(--principal);
    font-size: 30px;
    margin-bottom: 5px;
}

.comunidad-titulo p {
    color: var(--texto-suave);
}

.comunidad-tarjetas {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 25px;
    width: 100%;
}

.comunidad-tarjeta {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    width: 100%;
    padding: 22px;
    background: var(--secundario);
    border: 1px solid #DED8C9;
    border-radius: 18px;
    box-shadow: var(--sombra);
}

.comunidad-icono {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    background: var(--blanco);
    border: 1px solid var(--borde);
    border-radius: 16px;
    color: var(--principal);
    font-size: 27px;
}

.comunidad-informacion {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    flex: 1;
    min-width: 0;
}

.comunidad-cantidad {
    color: var(--botones);
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 5px;
}

.comunidad-informacion h2 {
    color: var(--principal);
    font-size: 19px;
    margin-bottom: 8px;
}

.comunidad-informacion p {
    margin-bottom: 15px;
}

.comunidad-acciones {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: auto;
}

.comunidad-tarjeta a,
.boton-subir,
.boton-publicar,
.formulario-comentario button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 10px 18px;
    background: var(--botones);
    color: var(--blanco);
    border: 1px solid var(--botones);
    border-radius: 12px;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: .25s ease;
}

.comunidad-tarjeta a:hover,
.boton-subir:hover,
.boton-publicar:hover,
.formulario-comentario button:hover {
    background: var(--principal);
    border-color: var(--principal);
    transform: translateY(-3px);
    box-shadow: 0 5px 12px rgba(20, 43, 74, .15);
}


.comunidad-destino,
.opinion-seccion {
    width: 100%;
    padding: 25px;
    margin-bottom: 22px;
    background: var(--secundario);
    border: 1px solid var(--borde);
    border-radius: 18px;
    box-shadow: var(--sombra);
    scroll-margin-top: 20px;
}

.comunidad-destino h2,
.opinion-seccion h2 {
    color: var(--principal);
    margin-bottom: 12px;
}

.comunidad-destino > p {
    margin-bottom: 15px;
}


.formulario-archivo,
.formulario-pregunta {
    margin: 18px 0 20px;
    padding: 20px;
    background: var(--fondo);
    border: 1px solid var(--borde);
    border-radius: 16px;
}

.formulario-archivo[hidden],
.formulario-pregunta[hidden] {
    display: none !important;
}

.formulario-archivo label,
.formulario-pregunta label,
.formulario-respuesta label,
.formulario-comentario label {
    display: block;
    margin: 12px 0 6px;
    color: var(--principal);
    font-weight: bold;
}

.formulario-archivo input[type="text"],
.formulario-pregunta input[type="text"],
.formulario-archivo textarea,
.formulario-pregunta textarea,
.formulario-respuesta textarea,
.formulario-comentario textarea {
    display: block;
    width: 100%;
    max-width: 100%;
    padding: 12px 14px;
    border: 1px solid var(--borde);
    border-radius: 12px;
    background: var(--blanco);
    color: var(--texto);
    outline: none;
}

.formulario-archivo input[type="text"]:focus,
.formulario-pregunta input[type="text"]:focus,
.formulario-archivo textarea:focus,
.formulario-pregunta textarea:focus,
.formulario-respuesta textarea:focus,
.formulario-comentario textarea:focus {
    border-color: var(--botones);
    box-shadow: 0 0 0 3px rgba(49, 91, 125, .12);
}

.formulario-archivo input[type="file"] {
    display: block;
    max-width: 100%;
    margin: 8px 0 15px;
}

.formulario-archivo textarea,
.formulario-pregunta textarea,
.formulario-respuesta textarea,
.formulario-comentario textarea {
    resize: vertical;
}

.aviso-archivo {
    margin: 8px 0 12px;
    color: var(--texto-suave);
    font-size: 13px;
}

.mensaje-publicacion {
    padding: 14px 16px;
    margin-bottom: 18px;
    border-radius: 14px;
    background: var(--secundario);
    color: var(--principal);
    overflow-wrap: anywhere;
}


.lista-opiniones {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 18px;
    width: 100%;
    min-width: 0;
}

.publicacion-comunidad {
    width: 100%;
    min-width: 0;
    padding: 20px;
    background: var(--blanco);
    border: 1px solid var(--borde);
    border-radius: 16px;
    box-shadow: var(--sombra);
    overflow-wrap: anywhere;
}

.publicacion-comunidad h3 {
    color: var(--principal);
    margin-bottom: 8px;
}

.descripcion-publicacion {
    margin: 8px 0;
}

.archivo-video {
    display: block;
    width: 100%;
    max-width: 720px;
    max-height: 420px;
    margin: 12px auto;
    background: #000;
    border-radius: 14px;
}

.archivo-audio {
    display: block;
    width: 100%;
    max-width: 600px;
    margin: 12px 0;
}

.archivo-imagen {
    display: block;
    max-width: 100%;
    max-height: 400px;
    margin: 12px 0;
    border-radius: 14px;
}

.enlace-archivo {
    margin-top: 10px;
}

.enlace-archivo a {
    color: var(--botones);
    text-decoration: underline;
    overflow-wrap: anywhere;
}

.fecha-publicacion {
    display: block;
    margin-top: 10px;
    color: var(--texto-suave);
    font-size: 12px;
}


.sin-opiniones,
.sin-respuestas {
    padding: 14px;
    background: var(--fondo);
    color: var(--texto-suave);
    border: 1px solid var(--borde);
    border-radius: 14px;
}

.respuestas-encuesta {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid var(--borde);
}

.respuestas-encuesta h4 {
    color: var(--principal);
    margin-bottom: 10px;
}

.respuesta-encuesta {
    margin: 8px 0;
    padding: 14px;
    background: var(--fondo);
    border: 1px solid var(--borde);
    border-radius: 12px;
}

.respuesta-encuesta small {
    display: block;
    margin-top: 6px;
    color: var(--texto-suave);
    font-size: 12px;
}

.formulario-respuesta {
    margin-top: 12px;
}

.formulario-respuesta textarea {
    margin-bottom: 10px;
}

.formulario-comentario textarea {
    min-height: 120px;
    margin-bottom: 15px;
}

.comunidad-ayuda {
    position: fixed;
    right: 20px;
    bottom: 95px;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--botones);
    color: var(--blanco);
    border: none;
    border-radius: 50%;
    font-size: 23px;
    cursor: pointer;
    box-shadow: var(--sombra);
    z-index: 200;
    transition: .25s ease;
}

.comunidad-ayuda:hover {
    background: var(--principal);
    transform: translateY(-4px);
}

button:focus-visible,
a:focus-visible,
input:focus-visible,
textarea:focus-visible {
    outline: 2px solid var(--botones);
    outline-offset: 3px;
}

@media (max-width: 768px) {
    .contenido {
        padding: 16px;
        padding-bottom: 35px;
    }

    .comunidad-encabezado {
        gap: 12px;
        padding: 15px;
    }

    .comunidad-encabezado img {
        width: 60px;
        height: 60px;
    }

    .comunidad-titulo {
        padding: 16px;
    }

    .comunidad-titulo h1 {
        font-size: 25px;
    }

    .comunidad-tarjeta {
        padding: 17px;
        gap: 12px;
    }

    .comunidad-destino,
    .opinion-seccion {
        padding: 18px;
    }
    .comunidad-titulo {
    gap: 14px;
    padding: 16px;
    }

    .logo-somos-toros {
        width: 75px;
        height: 75px;
    }

    .comunidad-titulo h1 {
        font-size: 25px;
    }

    }

@media (max-width: 420px) {
    .comunidad-tarjeta {
        flex-direction: column;
    }

    .comunidad-acciones {
        width: 100%;
    }

    .comunidad-acciones a,
    .comunidad-acciones button {
        flex: 1 1 auto;
    }

    .publicacion-comunidad {
        padding: 12px;
    }

    .archivo-video {
        max-height: 260px;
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
    flex: 0 0 420px !important;

    width: 420px !important;
    min-width: 420px !important;
    max-width: 420px !important;
}

    .lista-entrevistas .entrevista-barra video {
    width: 100%;
    height: 340px;
    min-height: 340px;

    object-fit: contain;
    background: #000;
}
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
.correo-comentario {
    display: block;
    margin-bottom: 8px;
    color: var(--botones);
    font-size: 13px;
    overflow-wrap: anywhere;
}

.encuesta-publicacion .boton-responder,
.encuesta-publicacion .boton-ver-respuestas {

    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    width: auto !important;
    min-width: 0 !important;
    min-height: 30px !important;
    padding: 5px 10px !important;
    margin: 14px 10px 8px 0 !important;
    font-size: 12px !important;
    line-height: 1.3;
    border-radius: 8px !important;
}

.respuestas-encuesta {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--borde);
}

.respuestas-encuesta[hidden],
.formulario-respuesta[hidden] {
    display: none !important;
}


.formulario-respuesta[hidden] {
    display: none !important;
}

.formulario-respuesta {
    padding: 15px;
    margin-top: 10px;
    background: var(--fondo);
    border: 1px solid var(--borde);
    border-radius: 12px;
}

.formulario-respuesta textarea {
    margin-bottom: 10px;
}

.comentario-publicacion {
    margin-bottom: 15px;
}

.texto-comentario {
    margin: 10px 0;
    overflow-wrap: anywhere;
}

.boton-responder,
.boton-ver-respuestas {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;

    width: auto !important;
    min-width: 0 !important;
    min-height: 32px !important;

    padding: 6px 12px !important;
    margin: 12px 8px 8px 0 !important;

    font-size: 12px !important;
    border-radius: 8px !important;
}

.formulario-respuesta-comentario {
    margin-top: 12px;
    padding: 15px;

    background: var(--fondo);
    border: 1px solid var(--borde);
    border-radius: 12px;
}

.formulario-respuesta-comentario[hidden],
.respuestas-comentario[hidden] {
    display: none !important;
}

.formulario-respuesta-comentario textarea {
    display: block;
    width: 100%;
    margin: 8px 0 12px;
    padding: 12px;

    border: 1px solid var(--borde);
    border-radius: 10px;
    background: var(--blanco);
    resize: vertical;
}

.respuestas-comentario {
    margin-top: 12px;
    padding: 12px;

    border-top: 1px solid var(--borde);
}

.respuesta-encuesta {
    margin: 10px 0;
    padding: 14px;

    background: var(--fondo);
    border: 1px solid var(--borde);
    border-radius: 12px;
}

.respuestas-comentario {
    position: relative;
    margin-top: 25px;
    padding: 25px 12px 12px;
    border: 1px solid var(--borde);
    border-radius: 12px;
    background: var(--fondo);
}

.imagen-starlight {
    position: absolute;
    top: -48px;
    right: 5px;
    width: 100px;
    height: 100px;
    object-fit: contain;
    transform: rotate(12deg);
    z-index: 2;
    pointer-events: none;
}
.contador-visitas {
    display: flex;
    align-items: center;
    gap: 16px;
    width: 100%;
    padding: 12px 20px;
    margin: 20px 0;
    background: var(--secundario);
    border: 1px solid #DED8C9;
    border-radius: 18px;
    box-shadow: var(--sombra);
}

.contador-numero {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 60px;
    height: 55px;
    padding: 5px 10px;
    background: var(--blanco);
    border: 1px solid var(--borde);
    border-radius: 12px;
    color: var(--principal);
    font-size: 25px;
    font-weight: bold;
    font-family: cursive;
}

.contador-informacion {
    display: flex;
    flex-direction: column;
}

.contador-etiqueta {
    color: var(--principal);
    font-size: 18px;
    font-weight: bold;
    font-family: cursive;
    letter-spacing: 1px;
}

.contador-informacion p {
    color: var(--texto-suave);
    font-size: 14px;
}

@media (max-width: 420px) {
    .contador-visitas {
        padding: 10px 14px;
        gap: 12px;
    }

    .contador-numero {
        min-width: 50px;
        height: 48px;
        font-size: 22px;
    }

    .contador-etiqueta {
        font-size: 16px;
    }

    .contador-informacion p {
        font-size: 12px;
    }
}

/* =====================================
   CONTADOR Y ACCESO A SUGERENCIAS
===================================== */

.panel-comunidad-superior {
    display: flex;
    align-items: stretch;
    justify-content: center;
    gap: 12px;
    width: 100%;
    margin: 20px 0;
}

/* CONTADOR COMPACTO */

.contador-visitas {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    width: auto;
    max-width: 100%;
    flex: 0 1 auto;

    padding: 9px 14px;
    margin: 0;

    background: var(--secundario);
    border: 1px solid #DED8C9;
    border-radius: 14px;
    box-shadow: var(--sombra);
}

.contador-numero {
    display: flex;
    align-items: center;
    justify-content: center;

    min-width: 45px;
    height: 42px;
    padding: 4px 8px;

    background: var(--blanco);
    border: 1px solid var(--borde);
    border-radius: 10px;

    color: var(--principal);
    font-size: 20px;
    font-weight: bold;
    font-family: cursive;
}

.contador-informacion {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.contador-etiqueta {
    color: var(--principal);
    font-size: 15px;
    font-weight: bold;
    font-family: cursive;
    letter-spacing: .5px;
}

.contador-informacion p {
    color: var(--texto-suave);
    font-size: 10px;
    line-height: 1.3;
}

/* CONTENEDOR DEL BOTÓN */

.acceso-sugerencias {
    display: flex;
    align-items: center;
    justify-content: center;

    padding: 9px 12px;

    background: var(--secundario);
    border: 1px solid #DED8C9;
    border-radius: 14px;
    box-shadow: var(--sombra);
}

.boton-abrir-sugerencias {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-height: 42px;
    padding: 9px 13px;

    background: var(--botones);
    color: var(--blanco);

    border: 1px solid var(--principal);
    border-radius: 10px;

    font-family: cursive;
    font-size: 13px;
    font-weight: bold;

    cursor: pointer;
    transition: .25s ease;
}

.boton-abrir-sugerencias:hover {
    background: var(--principal);
    transform: translateY(-2px);
}

.icono-sugerencias {
    font-size: 19px;
}
.sugerencias-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;

    display: none;
    align-items: center;
    justify-content: center;

    padding: 20px;

    background: rgba(20, 43, 74, 0.35);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);

    overscroll-behavior: contain;
    touch-action: none;
}

.sugerencias-overlay.activo {
    display: flex;
}


.sugerencias-modal {
    position: relative;
    width: min(750px, 95%);
    max-height: none;
    overflow: visible;
    padding: 0;
    background: transparent;
    box-shadow: none;
}

/* Área que contiene y desplaza las sugerencias */
.sugerencias-contenido {
    width: 100%;
    max-height: 85vh;
    overflow-y: auto;
    overflow-x: hidden;

    padding: 35px;

    border-radius: 20px;
    background: rgba(252, 250, 245, 0.96);
    box-shadow: 0 12px 35px rgba(20, 43, 74, 0.20);

    overscroll-behavior: contain;
    touch-action: pan-y;
}
.cerrar-sugerencias {
    position: fixed;
    top: 25px;
    right: 25px;
    z-index: 100001;

    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 2px solid var(--fondo);
    border-radius: 50%;

    background: var(--principal);
    color: white;

    font-size: 25px;
    line-height: 1;
    cursor: pointer;

    transition: background 0.2s ease;
}

.cerrar-sugerencias:hover {
    background: var(--botones);
}


.sugerencias-modal h2 {
    margin: 0 35px 5px;
    color: var(--principal);
    text-align: center;
    font-family: cursive;
}
.descripcion-sugerencias {
    margin-bottom: 15px;
    color: var(--texto-suave);
    text-align: center;
    font-size: 13px;
}

.cerrar-sugerencias:hover {
    background: var(--botones);
}

.formulario-sugerencia {
    padding: 16px;

    background: rgba(245, 238, 220, .75);

    border: 1px solid #DED8C9;
    border-radius: 14px;
}

.formulario-sugerencia label {
    display: block;
    margin-bottom: 8px;

    color: var(--principal);
    font-weight: bold;
}

.formulario-sugerencia textarea {
    display: block;
    width: 100%;
    min-height: 85px;

    padding: 11px;

    background: var(--blanco);
    color: var(--texto);

    border: 1px solid var(--borde);
    border-radius: 10px;

    resize: vertical;
}

.formulario-sugerencia textarea:focus {
    outline: none;
    border-color: var(--botones);
    box-shadow: 0 0 0 3px rgba(49, 91, 125, .12);
}

.formulario-sugerencia button {
    margin-top: 12px;
}

.separador-sugerencias {
    width: 100%;
    height: 1px;
    margin: 20px 0;

    background: rgba(20, 43, 74, .18);
}

.subtitulo-sugerencias {
    margin-bottom: 10px;
    color: var(--principal);
    font-family: cursive;
}

.lista-sugerencias {
    min-height: 40px;
    max-height: 220px;
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 3px 7px 8px 3px;
}

.sugerencia-publicacion {
    margin-bottom: 11px;
    padding: 15px;
    background: var(--secundario);
    color: var(--principal);
    border: 1px solid #DED8C9;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(20, 43, 74, 0.08);
}

.formulario-me-gusta {
    display: flex;
    justify-content: flex-start;
    margin-top: 10px;
}

.boton-me-gusta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    min-width: 55px;
    min-height: 30px;

    padding: 4px 10px;

    background: var(--secundario);
    color: var(--principal);

    border: 1px solid #DED8C9;
    border-radius: 20px;

    cursor: pointer;
    transition: .2s ease;
}

.boton-me-gusta:hover {
    background: #E9DFC7;
    transform: translateY(-2px);
}

.estrella-me-gusta {
    color: #9B59D0;
    font-size: 18px;
    line-height: 1;
    transition: .2s ease;
}

.contador-me-gusta {
    font-size: 12px;
    font-weight: bold;
}

.boton-me-gusta.reaccion-activa {
    background: var(--botones);
    border-color: var(--principal);
    color: white;
}
.boton-me-gusta.reaccion-activa .estrella-me-gusta {
    color: #C084FC;
}

@media (max-width: 600px) {

    .panel-comunidad-superior {
        gap: 8px;
    }

    .contador-visitas {
        gap: 8px;
        padding: 8px 9px;
    }

    .contador-numero {
        min-width: 38px;
        height: 38px;
        font-size: 17px;
    }

    .contador-etiqueta {
        font-size: 13px;
    }

    .contador-informacion p {
        font-size: 9px;
    }

    .acceso-sugerencias {
        padding: 7px;
    }

    .boton-abrir-sugerencias {
        padding: 8px 10px;
        font-size: 11px;
    }

    .sugerencias-modal {
        width: 96%;
        max-height: 88vh;
        padding: 25px 15px 18px;
    }

    .lista-sugerencias {
        max-height: 250px;
    }
}

@media (max-width: 360px) {

    .panel-comunidad-superior {
        gap: 6px;
    }

    .contador-visitas {
        padding: 7px;
    }

    .contador-informacion p {
        max-width: 105px;
    }

    .boton-abrir-sugerencias {
        gap: 4px;
        padding: 7px;
    }
}
body.modal-sugerencias-abierto {
    overflow: hidden;
    height: 100vh;
    overscroll-behavior: none;
}

</style>
</head>
<body>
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
            <a href="comunidad.php" class="enlace activo">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Comunidad</span>
            </a>
            <a href="herramientas.php" class="enlace">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Herramientas</span>
            </a>
            <a href="perfil.php" class="enlace">
                <span class="icono"></span>
                <span class="texto" style="font-family:cursive;">Perfil</span>
            </a>
        </nav>
    </aside>

    <div class="app-frame">


<main class="contenido">
    <header class="comunidad-encabezado">
        <img src="imagenes/Cbtis64.png" alt="Escudo del CBTis No. 64">
        <div>
            <h2>Navojoa Conecta 2.0</h2>
            <p>Impulso 64, Tecnología y Servicio al Alcance de la Comunidad</p>
        </div>
    </header>

<section class="comunidad-titulo">
    <img src="imagenes/logosilverlining.png"alt="Logo Somos Toros"class="logo-somos-toros">
    <div class="comunidad-titulo-informacion">
        <h1>Somos Toros</h1>
        <p>Comparte y escucha nuestros proyectos grupales para la comunidad</p>
    </div>

</section>

    <?php if ($mensajeComunidad !== "") { ?>
        <p class="mensaje-publicacion">
            <?php echo escaparComunidad($mensajeComunidad); ?>
        </p>
    <?php } ?>

    <!--<section class="comunidad-tarjetas" aria-label="Opciones de comunidad">
        <?php foreach ($secciones as $seccion) { ?>
            <article class="comunidad-tarjeta">

                conos Visuales microfono y entrevistas
            
                <div class="comunidad-icono">
                    <?php echo escaparComunidad($seccion["icono"]); ?>
                </div>
                

                <div class="comunidad-informacion">
                    <span class="comunidad-cantidad">
                        <?php echo escaparComunidad($seccion["cantidad"]); ?>
                    </span>

                    <h2><?php echo escaparComunidad($seccion["titulo"]); ?></h2>
                    <p><?php echo escaparComunidad($seccion["descripcion"]); ?></p>

                    <div class="comunidad-acciones">
                        <a href="<?php echo escaparComunidad($seccion["enlace"]); ?>">
                            <?php echo escaparComunidad($seccion["boton"]); ?>
                        </a>

                        <?php if ($seccion["categoria"] === "comentarios") { ?>
                            <button class="boton-subir" type="button"
                                onclick="document.getElementById('comentario').scrollIntoView({behavior:'smooth', block:'center'}); document.getElementById('comentario').focus();">
                                Escribir comentario
                            </button>
                        <?php } else { ?>
                            
                        <?php } ?>
                    </div>
                </div>
            </article>
        <?php } ?>
    </section>-->


<div class="panel-comunidad-superior">

    <!-- CONTADOR DE VISITAS -->
    <section class="contador-visitas">

        <div class="contador-numero">
            <?php echo number_format($totalVisitas); ?>
        </div>

        <div class="contador-informacion">
            <span class="contador-etiqueta">Visitas</span>
            <p>Personas que han visitado la comunidad</p>
        </div>

    </section>
    <div class="acceso-sugerencias">

        <button
            type="button"
            class="boton-abrir-sugerencias"
            id="abrirSugerencias"
            aria-expanded="false"
            aria-controls="modalSugerencias">

            <span class="icono-sugerencias"></span>
            <span>Sugerencias</span>

        </button>

    </div>

</div>

<div
    class="sugerencias-overlay"
    id="modalSugerencias"
    aria-hidden="true">

    <button
        type="button"
        class="cerrar-sugerencias"
        id="cerrarSugerencias"
        aria-label="Cerrar">

        ×
    </button>

    <section
        class="sugerencias-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="tituloSugerencias">

        <div class="sugerencias-contenido">

        <h2 id="tituloSugerencias">Sugerencias</h2>

        <p class="descripcion-sugerencias">
            Comparte tus ideas para mejorar Navojoa Conecta 2.0.
        </p>

        <form
            class="formulario-sugerencia"
            method="POST"
            action="comunidad.php">

            <label for="sugerencia">
                Escribe tu sugerencia
            </label>

            <textarea
                name="sugerencia"
                id="sugerencia"
                rows="3"
                maxlength="500"
                placeholder="¿Qué te gustaría mejorar o agregar?"
                required></textarea>

            <button
                type="submit"
                name="enviar_sugerencia"
                class="boton-publicar">

                Publicar sugerencia

            </button>

        </form>

        <div class="separador-sugerencias"></div>

        <h3 class="subtitulo-sugerencias">
            Ideas de la comunidad
        </h3>

        <div class="lista-opiniones lista-sugerencias">

            <?php
            mostrarSugerenciasComunidad(
                $sugerencias,
                $reaccionesSugerencias,
                $_SESSION["correo"] ?? ""
            );
            ?>

        </div>
    </div>
    </section>
</div>

<div class="titulo-carrusel">
   <!--- <div>
        <h3>Conoce nuestras entrevistas</h3>
        <span>Historias y experiencias de nuestra comunidad</span>
    </div>-->

    <div class="controles-carrusel">
       <!--<button type="button" onclick="moverEntrevistas(-1)">&#10094;</button>
        <button type="button" onclick="moverEntrevistas(1)">&#10095;</button>-->
    </div>
</div>

<div class="carrusel-entrevistas">

    <div class="lista-entrevistas" id="listaEntrevistas">
<!--
        <article class="entrevista-barra">
            <video controls preload="metadata">
                <source src="videos/entrevista2.mp4" type="video/mp4">
            </video>
            <h3>Prueba</h3>
            <p>prueba</p>
        </article> -->

        <article class="entrevista-barra">
            <video controls preload="metadata">
                <source src="videos/entrevista1.mp4" type="video/mp4">
            </video>
            <h3></h3>
            <p></p>
        </article>

      <!--  <article class="entrevista-barra">
            <video controls preload="metadata">
                <source src="videos/entrevista3.mp4" type="video/mp4">
            </video>
            <h3>...</h3>
            <p>...</p>
        </article>

        <article class="entrevista-barra">
            <video controls preload="metadata">
                <source src="videos/entrevista4.mp4" type="video/mp4">
            </video>
            <h3>...</h3>
            <p>...</p>
        </article>

        <article class="entrevista-barra">
            <video controls preload="metadata">
                <source src="videos/entrevista5.mp4" type="video/mp4">
            </video>
            <h3>...</h3>
            <p>...</p>
        </article>-->

    </div>
</div>

<section class="opinion-seccion" id="comentarios">

    <h2></h2>
    <span class="comunidad-cantidad">
                        <?php echo escaparComunidad($seccion["cantidad"]); ?>
                    </span>
    <form class="formulario-comentario"
          method="POST"
          action="comunidad.php#comentarios">

        <label for="comentario">
        </label>
        <textarea
            name="comentario"
            id="comentario"
            rows="4"
            maxlength="500"
            placeholder="Escribe tu comentario aquí..."
            required></textarea>

        <button type="submit" name="enviar_comentario">
            Comentar
        </button>
    </form>
    <div class="lista-opiniones">

        <?php mostrarComentariosComunidad($comentarios); ?>
    </div>
</section>
<script>

const carruselEntrevistas = document.getElementById("listaEntrevistas");

if (carruselEntrevistas) {

    let presionando = false;
    let posicionInicial = 0;
    let desplazamientoInicial = 0;

    carruselEntrevistas.addEventListener("mousedown", function(e) {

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

function abrirSubida(categoria) {
    const formulario = document.getElementById("formulario-" + categoria);

    if (!formulario) {
        alert("No se encontró el formulario de " + categoria + ".");
        return;
    }

    formulario.hidden = !formulario.hidden;

    if (!formulario.hidden) {
        formulario.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    }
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

function abrirFormularioRespuestaComentario(id) {

    const formulario = document.getElementById(
        "formulario-respuesta-comentario-" + id
    );

    if (!formulario) return;

    formulario.hidden = !formulario.hidden;

    if (!formulario.hidden) {

        const campo = formulario.querySelector("textarea");

        if (campo) {
            campo.focus();
        }
    }
}


function alternarRespuestasComentario(id, boton) {

    const respuestas = document.getElementById(
        "respuestas-comentario-" + id
    );

    if (!respuestas) return;

    respuestas.hidden = !respuestas.hidden;

    const abiertas = !respuestas.hidden;

    boton.textContent = abiertas
        ? "Ocultar"
        : "Respuestas (" + respuestas.children.length + ")";

    boton.setAttribute("aria-expanded", abiertas);
}

const modalSugerencias = document.getElementById("modalSugerencias");
const abrirSugerencias = document.getElementById("abrirSugerencias");
const cerrarSugerencias = document.getElementById("cerrarSugerencias");

function mostrarSugerencias() {

    modalSugerencias.classList.add("activo");

    modalSugerencias.setAttribute("aria-hidden", "false");

    abrirSugerencias.setAttribute("aria-expanded", "true");

    document.body.classList.add("modal-sugerencias-abierto");

    const campo = document.getElementById("sugerencia");

    if (campo) {
        campo.focus();
    }
}

function ocultarSugerencias() {

    modalSugerencias.classList.remove("activo");

    modalSugerencias.setAttribute("aria-hidden", "true");

    abrirSugerencias.setAttribute("aria-expanded", "false");

    document.body.classList.remove("modal-sugerencias-abierto");
}

abrirSugerencias.addEventListener("click", mostrarSugerencias);

cerrarSugerencias.addEventListener("click", ocultarSugerencias);

<?php if ($abrirModalSugerencias): ?>
    mostrarSugerencias();
<?php endif; ?>


modalSugerencias.addEventListener("click", function(event) {

    if (event.target === modalSugerencias) {
        ocultarSugerencias();
    }

});

// Cerrar con Escape.
document.addEventListener("keydown", function(event) {

    if (
        event.key === "Escape" &&
        modalSugerencias.classList.contains("activo")
    ) {
        ocultarSugerencias();
    }

});

</script>
<script src="botones.js"></script>
<script src="musica.js"></script>
</body>
</html>
