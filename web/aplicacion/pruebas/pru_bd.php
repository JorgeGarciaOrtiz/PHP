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

$consulta = mysqli_query($bd, "SELECT * from personas");

$filas = [];
while ($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href=\"abrir.php?id={$fila["id_persona"]}\">" .
        "<img src=\"/imagenes/24x24/ver.png\" alt=\"ver\"></a>";

    $filas[] = $fila;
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
cuerpo($filas);
finCuerpo();

// ==========================================================
// VISTA
// ==========================================================

function cabecera() {}

function cuerpo(array $f)
{
?>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($f as $fila) {
                echo "<tr>";
                echo "<td>{$fila["nombre"]}</td>";
                echo "<td>{$fila["enlace"]}</td>";
                echo "</tr>" . PHP_EOL;
            }
            ?>
        </tbody>
    </table>
<?php
}
