<?php
include("conexion.php");

$resultado = mysqli_query(
    $conexion,
    "SELECT id, valor_gas, estado, fecha_hora
     FROM lecturas
     ORDER BY fecha_hora DESC
     LIMIT 10"
);

function clase_estado($estado) {
    $e = strtolower($estado);
    $e = strtr($e, ["á"=>"a","é"=>"e","í"=>"i","ó"=>"o","ú"=>"u"]);
    return $e;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Monitor de Gases</title>
    <link rel="stylesheet" href="estilos.css">
    <meta http-equiv="refresh" content="10">
</head>
<body>

    <main class="contenedor">

        <h1>Monitor IoT de Gases</h1>
        <p class="descripcion">
            Últimas 10 lecturas registradas desde el ESP32.
        </p>

        <table>
            <tr>
                <th>ID</th>
                <th>PPM</th>
                <th>Estado</th>
                <th>Fecha y hora</th>
            </tr>

            <?php if (mysqli_num_rows($resultado) === 0) { ?>
                <tr>
                    <td colspan="4">Aún no hay lecturas registradas.</td>
                </tr>
            <?php } else { ?>
                <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td><?php echo (int) $fila["id"]; ?></td>
                        <td><?php echo htmlspecialchars($fila["valor_gas"]); ?></td>
                        <td class="<?php echo clase_estado($fila["estado"]); ?>">
                            <?php echo htmlspecialchars($fila["estado"]); ?>
                        </td>
                        <td><?php echo htmlspecialchars($fila["fecha_hora"]); ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </table>

        <section class="botones">
            <a href="index.html" class="boton">Volver al inicio</a>
        </section>

    </main>

</body>
</html>
<?php mysqli_close($conexion); ?>
