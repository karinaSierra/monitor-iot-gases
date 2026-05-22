<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ppm = isset($_POST["ppm"]) ? floatval($_POST["ppm"]) : 0;

    if ($ppm < 200) {
        $estado = "Seguro";
    } elseif ($ppm >= 200 && $ppm <= 400) {
        $estado = "Precaución";
    } else {
        $estado = "Peligro";
    }

    $sql = "INSERT INTO lecturas (valor_gas, estado) VALUES (?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ds", $ppm, $estado);

    if (mysqli_stmt_execute($stmt)) {
        echo "Dato guardado correctamente: $ppm ppm - $estado";
    } else {
        echo "Error al guardar dato";
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Método no permitido";
}

mysqli_close($conexion);
?>