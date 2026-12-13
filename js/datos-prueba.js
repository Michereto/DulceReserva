// Recurso utilizado en el calendario

const recurso = {
    nombre: "Milhojas individuales",
    limiteDiario: 100,
    avisoDisponibilidad: 80,
    horaApertura: "07:30",
    horaCierre: "21:00"
};


// Franjas horarias de recogida

const franjasHorarias = [
    "07:30-11:00",
    "11:00-14:00",
    "14:00-17:00",
    "17:00-21:00"
];


// Días de la semana con límite de producción

const diasConLimite = [1, 2, 3, 4];


// Día de cierre mensual simulado

const diaCierreMensual = 1;

// Encargos ficticios de milhojas individuales

const encargos = [
    {
        id: 1,
        nombre_cliente: "Ana López",
        producto: "Milhojas individuales",
        cantidad: 45,
        fecha: "2027-01-12",
        hora: "10:00",
        estado: "pendiente"
    },
    {
        id: 2,
        nombre_cliente: "Carlos Ruiz",
        producto: "Milhojas individuales",
        cantidad: 50,
        fecha: "2027-01-13",
        hora: "09:30",
        estado: "pendiente"
    },
    {
        id: 3,
        nombre_cliente: "Laura García",
        producto: "Milhojas individuales",
        cantidad: 35,
        fecha: "2027-01-13",
        hora: "17:00",
        estado: "pendiente"
    },
    {
        id: 4,
        nombre_cliente: "Pedro Martín",
        producto: "Milhojas individuales",
        cantidad: 60,
        fecha: "2027-01-14",
        hora: "11:30",
        estado: "pendiente"
    },
    {
        id: 5,
        nombre_cliente: "María Sánchez",
        producto: "Milhojas individuales",
        cantidad: 40,
        fecha: "2027-01-14",
        hora: "18:00",
        estado: "pendiente"
    },
    {
        id: 6,
        nombre_cliente: "David Pérez",
        producto: "Milhojas individuales",
        cantidad: 150,
        fecha: "2027-01-15",
        hora: "12:00",
        estado: "pendiente"
    },
    {
        id: 7,
        nombre_cliente: "Lucía Gómez",
        producto: "Milhojas individuales",
        cantidad: 90,
        fecha: "2027-02-09",
        hora: "10:30",
        estado: "pendiente"
    },
    {
        id: 8,
        nombre_cliente: "Pablo Torres",
        producto: "Milhojas individuales",
        cantidad: 100,
        fecha: "2027-02-10",
        hora: "16:00",
        estado: "pendiente"
    },
    {
        id: 9,
        nombre_cliente: "Elena Martínez",
        producto: "Milhojas individuales",
        cantidad: 100,
        fecha: "2027-02-11",
        hora: "12:00",
        estado: "cancelado"
    }
];


// Festivos bloqueados de forma simulada

const fechasBloqueadas = [
    "2027-01-06"
];