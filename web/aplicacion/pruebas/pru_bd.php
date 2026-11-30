<?php

// Incluimos la cabecera y la plantilla de la aplicación
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

// ==========================================================
// CONTROLADOR
// ==========================================================

$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = ("localhost:3307");
$basedatos = getenv("MYSQL_PASSWORD");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $servidor);

if ($bd->connect_errno) 
{
    paginaError("No se ha podido conectar a la base de datos");
    exit;
}
$bd->set_charset("urf8");

$consulta = mysqli_query($bd, "SELECT * from personas");

$fila = mysqli_fetch_assoc($consulta);

// ==========================================================
// PLANTILLA
// ==========================================================

// Cabecera de la página
inicioCabecera($titulo);
cabecera();
finCabecera();

// Cuerpo de la página
inicioCuerpo($titulo);
cuerpo();
finCuerpo();

// ==========================================================
// VISTA
// ==========================================================

function cabecera() {}

function cuerpo() {}
