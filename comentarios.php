
<?php
require_once __DIR__ . "/conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["eliminar_comentario"])) {

    $id = filter_input(INPUT_POST, "eliminar_comentario", FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $eliminar = $conexion->prepare(
            "DELETE FROM comentarios WHERE id = ?"
        );

        $eliminar->execute([$id]);
    }

    header("Location: comentarios.php");
    exit;
}

try {
    $consulta = $conexion->query(
        "SELECT id, nombre, comentario, fecha
         FROM comentarios
         ORDER BY id DESC"
    );

    $comentarios = $consulta->fetchAll();

} catch (PDOException $e) {
    die("No se pudieron cargar los comentarios.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comentarios guardados</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #FCFAF5;
    color: #333;
    padding: 25px;
}

h1 {
    color: #142B4A;
}

.comentario {
    background: white;
    padding: 18px;
    margin: 15px 0;
    border: 1px solid #DCE2E8;
    border-radius: 12px;
}

.respuesta {
    background: #F5EEDC;
    padding: 12px;
    margin: 10px 0 0 20px;
    border-radius: 8px;
}

small {
    color: #687586;
}
.btn-eliminar {
    background: #B83232;
    color: white;
    border: none;
    padding: 9px 15px;
    border-radius: 7px;
    cursor: pointer;
    margin: 10px 0;
    font-weight: bold;
    transition: background 0.3s;
}

.btn-eliminar:hover {
    background: #8F2020;
}
</style>
</head>
<body>

<h1>Comentarios de la comunidad</h1>

<?php if (empty($comentarios)) { ?>

    <p>No hay comentarios registrados.</p>

<?php } ?>

<?php foreach ($comentarios as $comentario) { ?>

    <div class="comentario">

        <strong>ID: <?= htmlspecialchars($comentario["id"]) ?></strong>

        <form method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este comentario y todas sus respuestas?');">
    <input
        type="hidden"
        name="eliminar_comentario"
        value="<?= htmlspecialchars($comentario["id"]) ?>"
    >

    <button type="submit" class="btn-eliminar">
        Eliminar comentario
    </button>
</form>

        <p>
            <?= htmlspecialchars($comentario["nombre"]) ?>
        </p>

        <p>
            <?= nl2br(htmlspecialchars($comentario["comentario"])) ?>
        </p>

        <small><?= htmlspecialchars($comentario["fecha"]) ?></small>

        <?php
        $respuestas = $conexion->prepare(
            "SELECT correo, texto, fecha
             FROM respuestas_comentarios
             WHERE comentario_id = ?
             ORDER BY id ASC"
        );

        $respuestas->execute([$comentario["id"]]);
        ?>

        <?php foreach ($respuestas->fetchAll() as $respuesta) { ?>

            <div class="respuesta">

                <strong>
                    <?= htmlspecialchars($respuesta["correo"]) ?>
                </strong>

                <p>
                    <?= nl2br(htmlspecialchars($respuesta["texto"])) ?>
                </p>

                <small>
                    <?= htmlspecialchars($respuesta["fecha"]) ?>
                </small>

            </div>

        <?php } ?>

    </div>

<?php } ?>

</body>
</html>
