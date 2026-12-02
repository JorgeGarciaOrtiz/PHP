<?php

// Incluimos la cabecera y la plantilla de la aplicación
include_once(dirname(__FILE__) . "/../../cabecera.php");

$titulo = "Pruebas BD";

mysqli_report(MYSQLI_REPORT_OFF);

// ==========================================================
// CONTROLADOR
// ==========================================================

$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);

if (!$bd) {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("utf8");

$id = intval($_GET["id"] ?? -1);
if ($id == -1) {
    paginaError("No se ha indicado la persona");
    exit;
}

$sentencia = "select * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);

if (!$consulta) {
    paginaError("Se ha producido un error en base de datos");
    exit;
}

$fila = $consulta->fetch_assoc();

if (!$fila) {
    paginaError("No se encuentra la persona");
    exit;
}


// ==========================================================
// PLANTILLA
// ==========================================================

// Cabecera de la página
inicioCabecera($titulo);
cabecera();
finCabecera();

// Cuerpo de la página
inicioCuerpo($titulo);
cuerpo($fila);
finCuerpo();

// ==========================================================
// VISTA
// ==========================================================

function cabecera() {}

function cuerpo(array $fila)
{
?>
    <br><br>
    Persona <br>
    Nombre: <?= htmlspecialchars($fila["nombre"]) ?>
<?php
}
