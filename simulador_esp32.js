(function () {
    const slider = document.getElementById("sim-slider");
    const ppmInput = document.getElementById("sim-ppm");
    const adcDisplay = document.getElementById("sim-adc");
    const ppmDisplay = document.getElementById("sim-ppm-display");
    const estadoDisplay = document.getElementById("sim-estado");
    const logBox = document.getElementById("sim-log");
    const estadoWifi = document.getElementById("sim-wifi");
    const btnEnviar = document.getElementById("sim-enviar");
    const btnAuto = document.getElementById("sim-auto");
    const intervaloSelect = document.getElementById("sim-intervalo");

    const URL_SERVIDOR = "recibir_datos.php";
    let autoTimer = null;

    function adcDesdePpm(ppm) {
        return Math.round((ppm / 1000) * 4095);
    }

    function ppmDesdeAdc(adc) {
        return Math.round((adc / 4095) * 1000);
    }

    function clasificar(ppm) {
        if (ppm < 200) return { texto: "Seguro", clase: "seguro" };
        if (ppm <= 400) return { texto: "Precaución", clase: "precaucion" };
        return { texto: "Peligro", clase: "peligro" };
    }

    function actualizarVista(ppm) {
        const adc = adcDesdePpm(ppm);
        const est = clasificar(ppm);

        slider.value = adc;
        ppmInput.value = ppm;
        adcDisplay.textContent = adc;
        ppmDisplay.textContent = ppm;
        ppmDisplay.className = "sim-valor " + est.clase;
        estadoDisplay.textContent = est.texto;
        estadoDisplay.className = "sim-badge " + est.clase;
    }

    function agregarLog(mensaje, tipo) {
        const hora = new Date().toLocaleTimeString("es-CO");
        const linea = document.createElement("p");
        linea.className = "sim-log-linea " + (tipo || "");
        linea.textContent = "[" + hora + "] " + mensaje;
        logBox.prepend(linea);
        while (logBox.children.length > 20) {
            logBox.removeChild(logBox.lastChild);
        }
    }

    function enviarLectura(ppm) {
        estadoWifi.textContent = "Enviando…";
        estadoWifi.className = "sim-wifi sim-wifi-enviando";

        const datos = new URLSearchParams();
        datos.append("ppm", ppm);

        return fetch(URL_SERVIDOR, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: datos.toString()
        })
            .then(function (res) { return res.text(); })
            .then(function (texto) {
                estadoWifi.textContent = "Conectado (simulado)";
                estadoWifi.className = "sim-wifi sim-wifi-ok";
                agregarLog("POST ppm=" + ppm + " → " + texto, "ok");
            })
            .catch(function () {
                estadoWifi.textContent = "Error de conexión";
                estadoWifi.className = "sim-wifi sim-wifi-error";
                agregarLog("No se pudo contactar a " + URL_SERVIDOR, "error");
            });
    }

    slider.addEventListener("input", function () {
        actualizarVista(ppmDesdeAdc(parseInt(slider.value, 10)));
    });

    ppmInput.addEventListener("input", function () {
        let ppm = parseInt(ppmInput.value, 10);
        if (isNaN(ppm)) ppm = 0;
        if (ppm > 1000) ppm = 1000;
        actualizarVista(ppm);
    });

    btnEnviar.addEventListener("click", function () {
        const ppm = parseInt(ppmInput.value, 10) || 0;
        enviarLectura(ppm);
    });

    btnAuto.addEventListener("click", function () {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
            btnAuto.textContent = "Iniciar envío automático";
            btnAuto.classList.remove("activo");
            agregarLog("Envío automático detenido.", "");
            return;
        }

        const seg = parseInt(intervaloSelect.value, 10) * 1000;
        btnAuto.textContent = "Detener envío automático";
        btnAuto.classList.add("activo");
        agregarLog("Envío automático cada " + (seg / 1000) + " s (como ESP32).", "");

        autoTimer = setInterval(function () {
            const ppm = Math.floor(Math.random() * 1001);
            actualizarVista(ppm);
            enviarLectura(ppm);
        }, seg);

        const ppmInicial = parseInt(ppmInput.value, 10) || 150;
        enviarLectura(ppmInicial);
    });

    document.getElementById("sim-aleatorio").addEventListener("click", function () {
        const ppm = Math.floor(Math.random() * 1001);
        actualizarVista(ppm);
        agregarLog("Lectura aleatoria generada: " + ppm + " ppm", "");
    });

    actualizarVista(150);
    agregarLog("Simulador ESP32 listo. Sin hardware físico.", "");
})();
