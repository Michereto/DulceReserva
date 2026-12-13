// Fecha actual

const fechaActual = new Date();

const anioActual = fechaActual.getFullYear();
const mesActual = fechaActual.getMonth();
const diaActual = fechaActual.getDate();


// Mes y año que muestra el calendario

let anioVisible = anioActual;
let mesVisible = mesActual;

// Fecha seleccionada por el usuario

let fechaSeleccionada = "";


// Nombres de los meses

const meses = [
    "Enero",
    "Febrero",
    "Marzo",
    "Abril",
    "Mayo",
    "Junio",
    "Julio",
    "Agosto",
    "Septiembre",
    "Octubre",
    "Noviembre",
    "Diciembre"
];


// Obtener el primer día de la semana del mes

function obtenerPrimerDia(anio, mes) {
    const fecha = new Date(anio, mes, 1);
    let diaSemana = fecha.getDay();

    if (diaSemana === 0) {
        diaSemana = 7;
    }

    return diaSemana - 1;
}

// Obtener el número de días del mes

function obtenerDiasMes(anio, mes) {
    const fecha = new Date(anio, mes + 1, 0);

    return fecha.getDate();
}

// Generar el calendario

function generarCalendario() {

    const titulo = document.getElementById("tituloCalendario");
    const cuerpo = document.getElementById("diasCalendario");

    titulo.textContent = meses[mesVisible] + " " + anioVisible;

    cuerpo.innerHTML = "";

    const primerDia = obtenerPrimerDia(anioVisible, mesVisible);
    const totalDias = obtenerDiasMes(anioVisible, mesVisible);

    let dia = 1;

    while (dia <= totalDias) {

        const fila = document.createElement("tr");

        for (let columna = 0; columna < 7; columna++) {

            const celda = document.createElement("td");

            if ((dia === 1 && columna < primerDia) || dia > totalDias) {

                celda.textContent = "";

            } else {

                const estado = obtenerEstadoDia(anioVisible, mesVisible, dia);

                celda.classList.add(estado);

                // Guardar la fecha y el estado de cada celda

                celda.dataset.fecha = formatearFecha(anioVisible, mesVisible, dia);
                celda.dataset.estado = estado;

                let simbolo = "";

                switch (estado) {

                    case "disponible":
                        simbolo = "✓";
                        break;

                    case "limitado":
                        simbolo = "!";
                        break;

                    case "completo":
                        simbolo = "×";
                        break;

                    case "no-disponible":
                        simbolo = "—";
                        break;
                }

                celda.textContent = dia + " " + simbolo;

                // Destacar el día seleccionado

                if (celda.dataset.fecha === fechaSeleccionada) {

                    celda.classList.add("dia-seleccionado");
                }

                if (dia === diaActual &&
                    mesVisible === mesActual &&
                    anioVisible === anioActual) {

                    celda.classList.add("dia-actual");
                }

                dia++;
            }

            fila.appendChild(celda);
        }

        cuerpo.appendChild(fila);
    }
}

// Controles de navegación

const selectorMes = document.getElementById("selectorMes");
const selectorAnio = document.getElementById("selectorAnio");


// Rellenar el selector de meses

for (let i = 0; i < meses.length; i++) {

    const opcion = document.createElement("option");

    opcion.value = i;
    opcion.textContent = meses[i];

    selectorMes.appendChild(opcion);
}


// Rellenar el selector de años

for (let anio = anioActual - 1; anio <= anioActual + 5; anio++) {

    const opcion = document.createElement("option");

    opcion.value = anio;
    opcion.textContent = anio;

    selectorAnio.appendChild(opcion);
}

// Mostrar el mes y año actuales en los selectores

selectorMes.value = mesVisible;
selectorAnio.value = anioVisible;

// Cambiar el mes desde el desplegable

selectorMes.addEventListener("change", function () {

    mesVisible = Number(selectorMes.value);

    generarCalendario();
});


// Cambiar el año desde el desplegable

selectorAnio.addEventListener("change", function () {

    anioVisible = Number(selectorAnio.value);

    generarCalendario();
});

// Botones de navegación

const botonAnterior = document.getElementById("mesAnterior");
const botonSiguiente = document.getElementById("mesSiguiente");


// Retroceder un mes

botonAnterior.addEventListener("click", function () {

    if (mesVisible === 0 && anioVisible === anioActual - 1) {
        return;
    }

    mesVisible--;

    if (mesVisible < 0) {

        mesVisible = 11;
        anioVisible--;
    }

    actualizarCalendario();
});


// Avanzar un mes

botonSiguiente.addEventListener("click", function () {

    if (mesVisible === 11 && anioVisible === anioActual + 5) {
        return;
    }

    mesVisible++;

    if (mesVisible > 11) {

        mesVisible = 0;
        anioVisible++;
    }

    actualizarCalendario();
});


// Sincronizar los desplegables y el calendario

function actualizarCalendario() {

    selectorMes.value = mesVisible;
    selectorAnio.value = anioVisible;

    generarCalendario();
}

// Convertir una fecha al formato AAAA-MM-DD

function formatearFecha(anio, mes, dia) {

    const mesTexto = String(mes + 1).padStart(2, "0");
    const diaTexto = String(dia).padStart(2, "0");

    return anio + "-" + mesTexto + "-" + diaTexto;
}

// Calcular las unidades encargadas en una fecha

function obtenerUnidadesEncargadas(fecha) {

    let total = 0;

    for (const encargo of encargos) {

        if (encargo.fecha === fecha &&
            encargo.producto === recurso.nombre &&
            encargo.estado !== "cancelado") {

            total = total + encargo.cantidad;
        }
    }

    return total;
}

// Determinar el estado de disponibilidad de un día

function obtenerEstadoDia(anio, mes, dia) {

    const fecha = new Date(anio, mes, dia);
    const hoy = new Date();

    hoy.setHours(0, 0, 0, 0);

    const diaSemana = fecha.getDay();
    const fechaTexto = formatearFecha(anio, mes, dia);

    // Fechas pasadas
    if (fecha < hoy) {
        return "no-disponible";
    }

    // Primer lunes de cada mes
    if (diaSemana === diaCierreMensual && dia <= 7) {
        return "no-disponible";
    }

    // Festivos bloqueados
    if (fechasBloqueadas.includes(fechaTexto)) {
        return "no-disponible";
    }

    // Días con límite de producción
    if (diasConLimite.includes(diaSemana)) {

        const unidades = obtenerUnidadesEncargadas(fechaTexto);

        if (unidades >= recurso.limiteDiario) {
            return "completo";
        }

        if (unidades >= recurso.avisoDisponibilidad) {
            return "limitado";
        }
    }

    return "disponible";
}

// Mostrar la disponibilidad del día seleccionado

function mostrarDetalleDisponibilidad(fecha) {

    const detalle = document.getElementById("detalleDisponibilidad");

    const partes = fecha.split("-");

    const diaSemana = new Date(
        Number(partes[0]),
        Number(partes[1]) - 1,
        Number(partes[2])
    ).getDay();

    const unidades = obtenerUnidadesEncargadas(fecha);

    let disponibles = "Sin límite establecido";

    if (diasConLimite.includes(diaSemana)) {

        disponibles = recurso.limiteDiario - unidades;
    }

    detalle.innerHTML = `
        <h3>Disponibilidad del ${partes[2]}/${partes[1]}/${partes[0]}</h3>
        <p>Unidades encargadas: <strong>${unidades}</strong></p>
        <p>Unidades disponibles: <strong>${disponibles}</strong></p>
        <h4>Encargos existentes</h4>
    `;

    // Mostrar las unidades encargadas por franja horaria

    const tablaFranjas = document.createElement("table");

    tablaFranjas.className = "table table-bordered table-sm";

    tablaFranjas.innerHTML = `
        <thead>
            <tr>
                <th>Franja horaria</th>
                <th>Unidades</th>
            </tr>
        </thead>
    `;

    const cuerpoFranjas = document.createElement("tbody");

    for (const franja of franjasHorarias) {

        const horas = franja.split("-");

        let totalFranja = 0;

        for (const encargo of encargos) {

            if (encargo.fecha === fecha &&
                encargo.producto === recurso.nombre &&
                encargo.estado !== "cancelado" &&
                encargo.hora >= horas[0] &&
                (encargo.hora < horas[1] ||
                (horas[1] === recurso.horaCierre &&
                encargo.hora === horas[1]))) {

                totalFranja += encargo.cantidad;
            }
        }

        const fila = document.createElement("tr");

        fila.innerHTML = `
            <td>${franja}</td>
            <td>${totalFranja}</td>
        `;

        cuerpoFranjas.appendChild(fila);
    }

    tablaFranjas.appendChild(cuerpoFranjas);

    detalle.appendChild(tablaFranjas);

    const lista = document.createElement("ul");

    let hayEncargos = false;

    for (const encargo of encargos) {

        if (encargo.fecha === fecha &&
            encargo.producto === recurso.nombre &&
            encargo.estado !== "cancelado") {

            const elemento = document.createElement("li");

            elemento.textContent = encargo.hora + " - " +
                encargo.nombre_cliente + " - " +
                encargo.cantidad + " unidades";

            lista.appendChild(elemento);

            hayEncargos = true;
        }
    }

    if (hayEncargos) {

        detalle.appendChild(lista);

    } else {

        const mensaje = document.createElement("p");

        mensaje.textContent = "No hay encargos para este día.";

        detalle.appendChild(mensaje);
    }
}

// Obtener el motivo por el que una fecha no está disponible

function obtenerMotivoBloqueo(fecha) {

    const partes = fecha.split("-");

    const dia = Number(partes[2]);

    const fechaConsultada = new Date(
        Number(partes[0]),
        Number(partes[1]) - 1,
        dia
    );

    const hoy = new Date();

    hoy.setHours(0, 0, 0, 0);

    if (fechaConsultada < hoy) {

        return "No se pueden realizar encargos en fechas pasadas.";
    }

    if (fechaConsultada.getDay() === diaCierreMensual && dia <= 7) {

        return "Cerrado por descanso mensual (simulado).";
    }

    if (fechasBloqueadas.includes(fecha)) {

        return "Cerrado por festivo (simulado).";
    }

    return "Esta fecha no está disponible.";
}

// Mostrar el calendario al cargar la página

generarCalendario();
