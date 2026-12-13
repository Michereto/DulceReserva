// Elementos del calendario y del formulario

const tablaCalendario = document.getElementById("diasCalendario");
const mensajeCalendario = document.getElementById("mensajeCalendario");
const campoFecha = document.getElementById("fecha");


// Selección de días mediante delegación de eventos

tablaCalendario.addEventListener("click", function (evento) {

    const celda = evento.target.closest("td");

    // Ignorar las celdas vacías
    if (!celda || !celda.dataset.fecha) {
        return;
    }

    const fecha = celda.dataset.fecha;
    const estado = celda.dataset.estado;

    // Impedir la selección de días completos
    if (estado === "completo") {

        mensajeCalendario.textContent =
            "No se admiten más encargos para este día.";

        return;
    }

    // Impedir la selección de días no disponibles
    if (estado === "no-disponible") {

        mensajeCalendario.textContent = obtenerMotivoBloqueo(fecha);

        return;
    }

    // Guardar la fecha seleccionada
    fechaSeleccionada = fecha;

    // Rellenar la fecha del formulario
    campoFecha.value = fechaSeleccionada;

    // Limpiar los avisos anteriores
    mensajeCalendario.textContent = "";

    // Actualizar el calendario
    generarCalendario();

    // Mostrar los encargos y las unidades disponibles

    mostrarDetalleDisponibilidad(fechaSeleccionada);

    // Mostrar la fecha seleccionada en la consola
    const partes = fechaSeleccionada.split("-");

    console.log("Día seleccionado: " + partes[2] +
        " de " + meses[Number(partes[1]) - 1].toLowerCase() +
        " de " + partes[0]);
});

// Controlar los cambios manuales de la fecha de recogida

campoFecha.addEventListener("change", function () {

    // Aplicar la disponibilidad solo a las milhojas

    if (campoProducto.value !== "milhojas") {
        return;
    }

    const fecha = campoFecha.value;

    if (fecha === "") {

        fechaSeleccionada = "";

        mensajeCalendario.textContent = "";

        document.getElementById("detalleDisponibilidad").innerHTML = "";

        generarCalendario();

        return;
    }

    const partes = fecha.split("-");

    const anio = Number(partes[0]);
    const mes = Number(partes[1]) - 1;
    const dia = Number(partes[2]);

    const estado = obtenerEstadoDia(anio, mes, dia);

    if (estado === "completo") {

        mensajeCalendario.textContent =
            "No se admiten más encargos para este día.";

        campoFecha.value = fechaSeleccionada;

        return;
    }

    if (estado === "no-disponible") {

        mensajeCalendario.textContent = obtenerMotivoBloqueo(fecha);

        campoFecha.value = fechaSeleccionada;

        return;
    }

    if (anio < anioActual - 1 || anio > anioActual + 5) {

        mensajeCalendario.textContent =
            "La fecha está fuera del intervalo del calendario.";

        campoFecha.value = fechaSeleccionada;

        return;
    }

    fechaSeleccionada = fecha;

    anioVisible = anio;
    mesVisible = mes;

    mensajeCalendario.textContent = "";

    actualizarCalendario();

    mostrarDetalleDisponibilidad(fechaSeleccionada);
});

// Destacar los días reservables al pasar el ratón

tablaCalendario.addEventListener("mouseover", function (evento) {

    const celda = evento.target.closest("td");

    if (!celda || !celda.dataset.fecha) {
        return;
    }

    const estado = celda.dataset.estado;

    if ((estado === "disponible" || estado === "limitado") &&
        !celda.classList.contains("dia-seleccionado")) {

        celda.classList.add("dia-hover");
    }
});


// Eliminar el efecto al retirar el ratón

tablaCalendario.addEventListener("mouseout", function (evento) {

    const celda = evento.target.closest("td");

    if (!celda) {
        return;
    }

    celda.classList.remove("dia-hover");
});

// Mostrar el calendario según el producto seleccionado

const campoProducto = document.getElementById("producto");
const calendarioProducto = document.getElementById("calendario");
const avisoProducto = document.getElementById("avisoProducto");
const textoAvisoProducto = document.getElementById("textoAvisoProducto");

function actualizarProducto() {

    if (campoProducto.value === "milhojas") {

        calendarioProducto.classList.remove("d-none");
        avisoProducto.classList.add("d-none");

    } else {

        calendarioProducto.classList.add("d-none");
        avisoProducto.classList.remove("d-none");

        if (campoProducto.value === "") {

            textoAvisoProducto.textContent =
                "Selecciona milhojas individuales para consultar su disponibilidad.";

        } else {

            textoAvisoProducto.textContent =
                "La disponibilidad de este producto se incorporará en una fase posterior.";
        }
    }
}

// Limpiar la selección cuando cambia el producto

campoProducto.addEventListener("change", function () {

    fechaSeleccionada = "";
    campoFecha.value = "";
    mensajeCalendario.textContent = "";

    document.getElementById("detalleDisponibilidad").innerHTML = "";

    generarCalendario();

    actualizarProducto();
});

// Comprobar el producto al cargar la página

actualizarProducto();