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

$datos = [
    "nombre" => "",
    "domicilio" => "",
    "edad" => 0
];

$errores = [];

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

$datos = $fila;

// verifico el formulario
if (isset($_POST["mod"])) {
    $nombre = "";

    if (isset($_POST["nombre"])) {
        $nombre = mb_trim($_POST["nombre"]);
    }

    // verifico que el nombre es correcto
    if (!$nombre || !validaCadena($nombre, 10, $nombre)) {
        $nombre = mb_substr($nombre, 0, 10);
        $errores["nombre"] = "El nombre no puede estar vacio ni tener 10 caracteres como maximo";
    }

    $datos["nombre"] = $nombre;

    // Si no hay errores
    if (!$errores) {

        // se almacena en la base de datos
        $sentencia = "update personas set " .
            "   nombre='$nombre'" .
            "   where id_persona=$id";

        $res = $bd->execute_query($sentencia);

        if (!$res) {
            // se ha producido un error
            $errores["general"] = "se ha producido un error en el almacenamiento";
        } else {
            header("location: pru_bd_abrir.php?id=$id");
            exit;
        }
    }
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
cuerpo($datos);
finCuerpo();

// ==========================================================
// VISTA
// ==========================================================

function cabecera() {}

function cuerpo(array $datos)
{
?>
    <br><br>
    MODIFICAR PERSONA<br>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $datos["id_persona"] ?>">
        nombre: <input type="text" name="nombre" value="<?= $datos["nombre"] ?>">
        <input type="submit" name="mod">
    </form>
<?php
}
