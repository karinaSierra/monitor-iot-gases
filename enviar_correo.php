<?php

function enviar_correo_familiar(array $datos): array
{
    $para    = $datos["correo_familiar"];
    $asunto  = "Monitor de Gases - Registro del hogar";

    $mensaje  = "Estimado familiar,\n\n";
    $mensaje .= "Se registró información en el sistema IoT de monitoreo de gases:\n\n";
    $mensaje .= "Dirección: {$datos['direccion']}\n";
    $mensaje .= "Teléfono de contacto: {$datos['telefono']}\n";
    $mensaje .= "Habitante 1: {$datos['hab1_nombre']} {$datos['hab1_apellido']}\n";
    $mensaje .= "Habitante 2: {$datos['hab2_nombre']} {$datos['hab2_apellido']}\n";
    $mensaje .= "Lectura CO2: {$datos['ppm']} ppm\n";
    $mensaje .= "Estado: {$datos['estado']}\n";
    $mensaje .= "Fecha: " . date("Y-m-d H:i:s") . "\n\n";

    if ($datos["estado"] === "Peligro") {
        $mensaje .= "ATENCION: Nivel peligroso detectado. Verifique la zona de inmediato.\n\n";
    }

    $mensaje .= "Sistema Monitor de Gases IoT\n";

    $cabeceras  = "From: Monitor Gases <sistema@monitor-gases.local>\r\n";
    $cabeceras .= "Reply-To: sistema@monitor-gases.local\r\n";
    $cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $enviado_mail = @mail($para, $asunto, $mensaje, $cabeceras);

    $log_dir = __DIR__ . DIRECTORY_SEPARATOR . "logs";
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $archivo_log = $log_dir . DIRECTORY_SEPARATOR . "correos_" . date("Y-m-d") . ".txt";
    $registro_log  = str_repeat("-", 50) . "\n";
    $registro_log .= "Fecha: " . date("Y-m-d H:i:s") . "\n";
    $registro_log .= "Para: {$para}\n";
    $registro_log .= "Asunto: {$asunto}\n\n";
    $registro_log .= $mensaje . "\n";
    $registro_log .= "Resultado mail(): " . ($enviado_mail ? "enviado" : "no entregado (simulado en archivo)") . "\n\n";

    file_put_contents($archivo_log, $registro_log, FILE_APPEND | LOCK_EX);

    return [
        "enviado_mail" => $enviado_mail,
        "archivo_log"  => "logs/correos_" . date("Y-m-d") . ".txt",
    ];
}
