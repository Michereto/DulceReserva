# DulceReserva

## Descripción del proyecto
DulceReserva es una aplicación web destinada a gestionar los encargos de una pastelería y mejorar la comunicación entre el personal de tienda y el obrador.

El proyecto surge de una necesidad real: actualmente los encargos se anotan en papel, lo que dificulta su organización, búsqueda y control, especialmente durante campañas de gran volumen de trabajo, como Navidad.

## Objetivo
Desarrollar una aplicación que permita centralizar los encargos en una base de datos, consultar su estado y organizar la producción según las fechas y horas de recogida.

## Usuarios de la aplicación

### Personal de tienda
- Registrar nuevos encargos.
- Consultar y buscar pedidos.
- Modificar o cancelar encargos.
- Gestionar el catálogo de productos y variedades.
- Marcar los encargos como recogidos.

### Personal del obrador
- Consultar los encargos registrados.
- Marcar pedidos como preparados.
- Consultar previsiones de producción por fecha, hora, producto y variedad.
- Consultar la carga de trabajo prevista.

## Funcionalidades previstas
- Inicio de sesión con permisos diferenciados según el usuario.
- Gestión de encargos y datos de clientes.
- Catálogo de productos y variedades activos o inactivos.
- Consulta de disponibilidad antes de registrar un encargo.
- Avisos cuando se superen los límites de capacidad configurados.
- Búsquedas y filtros por fecha, hora, producto y estado.
- Estados de encargos: pendiente, preparado, recogido y cancelado.
- Previsiones diarias y por horas para el obrador.

## Tecnologías previstas
- HTML, CSS y JavaScript.
- Bootstrap 5.
- PHP 8.
- MySQL o MariaDB.
- Apache mediante XAMPP.
- Visual Studio Code.
- Git y GitHub.

## Planificación
- Inicio previsto: 16 de noviembre de 2026.
- Finalización prevista: 16 de mayo de 2027.
- Dedicación estimada: 153 horas.
- Número de tareas planificadas: 24.

## Estado actual del proyecto
**Fase 5B: Calendario de disponibilidad con JavaScript.**

Actualizado el 13/12/2026. Fase 5A entregada. Programación y pruebas funcionales de Fase 5B realizadas; pendientes PDF, vídeo y comprobación del ZIP definitivo.

- Cuatro pantallas responsive: inicio, nuevo encargo, listado y confirmación.
- Calendario dinámico con navegación por meses y años, estados de disponibilidad, selección y hover mediante delegación de eventos.
- Consulta de milhojas individuales con datos ficticios: 100 unidades diarias de lunes a jueves, aviso desde 80 y sin límite establecido de viernes a domingo.
- Totales diarios y por franjas horarias, excluyendo encargos cancelados.
- Sincronización de fecha y calendario únicamente para milhojas individuales.

Los cierres del calendario son simulados. No se valida todavía la cantidad solicitada contra el saldo disponible ni la disponibilidad de otros productos. No hay almacenamiento real, autenticación ni validación de servidor. El formulario es demostrativo y solo debe utilizarse con datos ficticios.

## Cómo probar el prototipo
Abrir index.html directamente en el navegador, conservando las carpetas de recursos locales. Entrar en Nuevo encargo, seleccionar Milhojas individuales y consultar enero o febrero de 2027. No se necesita servidor para esta fase. Los datos de ejemplo tienen fechas fijas.

## Documentación
La documentación del proyecto se encuentra en la carpeta [docs](docs/):

- [Plan de ejecución](docs/plan-ejecucion.md)
- [Cronograma](docs/cronograma.md)
- [Registro de pruebas](docs/registro-pruebas.md)
- [Registro de incidencias](docs/registro-incidencias.md)
- [Registro de cambios](docs/registro-cambios.md)
- [Matriz de requisitos](docs/matriz-requisitos.md)

## Alcance inicial
La primera versión estará orientada a la gestión interna de encargos entre una tienda y su obrador. No incluirá venta online, pagos electrónicos, reparto a domicilio ni gestión de inventario.

## Autor
Miguel Ángel Moya González

Proyecto Intermodular — 2.º Desarrollo de Aplicaciones Web (DAW).
IES Severo Ochoa — Elche.

