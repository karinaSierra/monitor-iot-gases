<?php
include("conexion.php");
require_once("enviar_correo.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$direccion       = trim($_POST["direccion"]       ?? "");
$telefono        = trim($_POST["telefono"]        ?? "");
$correo_familiar = trim($_POST["correo_familiar"] ?? "");
$hab1_nombre     = trim($_POST["hab1_nombre"]     ?? "");
$hab1_apellido   = trim($_POST["hab1_apellido"]   ?? "");
$hab2_nombre     = trim($_POST["hab2_nombre"]     ?? "");
$hab2_apellido   = trim($_POST["hab2_apellido"]   ?? "");
$lectura_co2_raw = $_POST["lectura_co2"]          ?? "";

$errores = [];
if ($direccion === "")     $errores[] = "La dirección del hogar es obligatoria.";
if ($telefono === "")      $errores[] = "El número telefónico es obligatorio.";
if ($correo_familiar === "" || !filter_var($correo_familiar, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo del familiar no es válido.";
}
if ($hab1_nombre === "" || $hab1_apellido === "") $errores[] = "Faltan datos del habitante 1.";
if ($hab2_nombre === "" || $hab2_apellido === "") $errores[] = "Faltan datos del habitante 2.";
if ($lectura_co2_raw === "" || !is_numeric($lectura_co2_raw)) {
    $errores[] = "La lectura del sensor debe ser un número.";
}

$ppm = floatval($lectura_co2_raw);

if ($ppm < 200) {
    $estado = "Seguro";
} elseif ($ppm <= 400) {
    $estado = "Precaución";
} else {
    $estado = "Peligro";
}

$registro_ok   = false;
$mensaje_db    = "";
$correo_info   = null;

if (empty($errores)) {

    $sql_hogar = "INSERT INTO hogares
        (direccion, telefono, correo_familiar, hab1_nombre, hab1_apellido,
         hab2_nombre, hab2_apellido, lectura_co2, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql_hogar);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssssds",
        $direccion, $telefono, $correo_familiar,
        $hab1_nombre, $hab1_apellido,
        $hab2_nombre, $hab2_apellido,
        $ppm, $estado
    );

    if (mysqli_stmt_execute($stmt)) {
        $registro_ok = true;
        mysqli_stmt_close($stmt);

        $sql_lectura = "INSERT INTO lecturas (valor_gas, estado) VALUES (?, ?)";
        $stmt2 = mysqli_prepare($conexion, $sql_lectura);
        mysqli_stmt_bind_param($stmt2, "ds", $ppm, $estado);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        $correo_info = enviar_correo_familiar([
            "correo_familiar" => $correo_familiar,
            "direccion"       => $direccion,
            "telefono"        => $telefono,
            "hab1_nombre"     => $hab1_nombre,
            "hab1_apellido"   => $hab1_apellido,
            "hab2_nombre"     => $hab2_nombre,
            "hab2_apellido"   => $hab2_apellido,
            "ppm"             => $ppm,
            "estado"          => $estado,
        ]);
    } else {
        $mensaje_db = "Error al guardar en la base de datos: " . mysqli_error($conexion);
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conexion);

function clase_estado($estado) {
    return strtolower(strtr($estado, ["á"=>"a","é"=>"e","í"=>"i","ó"=>"o","ú"=>"u"]));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del registro</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <main class="contenedor">

        <h1>4. Procesamiento con PHP</h1>

        <?php if ($registro_ok) { ?>

            <div class="alerta alerta-ok">
                Datos guardados correctamente en MySQL.
            </div>

            <?php if ($correo_info !== null) { ?>
                <?php if ($correo_info["enviado_mail"]) { ?>
                    <div class="alerta alerta-ok">
                        Correo enviado a <?php echo htmlspecialchars($correo_familiar); ?> mediante <code>mail()</code>.
                    </div>
                <?php } else { ?>
                    <div class="alerta alerta-info">
                        <strong>Simulación de correo (XAMPP sin SMTP):</strong>
                        Se ejecutó <code>mail()</code>. En local el mensaje suele no salir del servidor;
                        una copia quedó guardada en
                        <code><?php echo htmlspecialchars($correo_info["archivo_log"]); ?></code>.
                    </div>
                <?php } ?>
            <?php } ?>

            <table>
                <tr><th>Dirección</th>       <td><?php echo htmlspecialchars($direccion); ?></td></tr>
                <tr><th>Teléfono</th>        <td><?php echo htmlspecialchars($telefono); ?></td></tr>
                <tr><th>Correo familiar</th> <td><?php echo htmlspecialchars($correo_familiar); ?></td></tr>
                <tr><th>Habitante 1</th>     <td><?php echo htmlspecialchars("$hab1_nombre $hab1_apellido"); ?></td></tr>
                <tr><th>Habitante 2</th>     <td><?php echo htmlspecialchars("$hab2_nombre $hab2_apellido"); ?></td></tr>
                <tr><th>Lectura CO₂ (ppm)</th><td><?php echo htmlspecialchars($ppm); ?></td></tr>
                <tr>
                    <th>Estado</th>
                    <td class="<?php echo clase_estado($estado); ?>">
                        <?php echo htmlspecialchars($estado); ?>
                    </td>
                </tr>
            </table>

        <?php } else { ?>

            <div class="alerta alerta-error">
                No se pudo completar el registro.
                <ul>
                    <?php foreach ($errores as $e) { ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php } ?>
                    <?php if ($mensaje_db !== "") { ?>
                        <li><?php echo htmlspecialchars($mensaje_db); ?></li>
                    <?php } ?>
                </ul>
            </div>

        <?php } ?>

        <section class="botones">
            <a href="index.html" class="boton">Volver al formulario</a>
            <a href="dashboard.php" class="boton">Ver dashboard</a>
        </section>

    </main>

</body>
</html>
