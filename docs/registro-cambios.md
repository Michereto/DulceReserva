# Registro de cambios - DulceReserva

Este documento se utilizará para registrar y controlar las modificaciones que puedan surgir durante el desarrollo de DulceReserva.

El objetivo es valorar los cambios antes de realizarlos, comprobar cómo afectan a la planificación y mantener actualizada la documentación del proyecto.

## 1. Procedimiento de gestión de cambios

Cuando se proponga una modificación, se seguirán estos pasos:

1. Identificar el cambio solicitado y explicar su motivo.
2. Comprobar qué funcionalidades, tareas o requisitos se verían afectados.
3. Valorar el tiempo adicional, los recursos necesarios y las posibles consecuencias para el calendario.
4. Decidir si el cambio se aprueba, se aplaza o se rechaza.
5. Registrar la decisión y su justificación.
6. Si se aprueba, actualizar las tareas de GitHub Projects y la documentación correspondiente.
7. Comprobar posteriormente que el cambio funciona correctamente.

## 2. Plantilla de solicitud de cambio

- **Identificador:** C__
- **Fecha de solicitud:**
- **Responsable:**
- **Descripción del cambio:**
- **Motivo de la solicitud:**
- **Requisitos afectados:**
- **Tareas afectadas:**
- **Impacto en el tiempo:**
- **Impacto en recursos o costes:**
- **Impacto en el alcance del proyecto:**
- **Decisión:** Aprobado / Aplazado / Rechazado / Pendiente
- **Justificación de la decisión:**
- **Documentación que debe actualizarse:**
- **Fecha de aplicación (si procede):**
- **Comprobación posterior:**

## 3. Registro de cambios

| ID | Fecha | Cambio propuesto | Impacto | Decisión | Responsable | Documentación afectada |
|---|---|---|---|---|---|---|
| C01 | 10/12/2026 | Gestionar una única tienda y su obrador | Alcance | Aprobado | Miguel Angel Moya Gonzalez | Requisitos y diseño |
| C02 | 10/12/2026 | Sustituir el menú lateral por un menú superior responsive | Diseño | Aprobado | Miguel Angel Moya Gonzalez | Prototipo y diseño |
| C03 | 10/12/2026 | Limitar los roscones a 200 unidades diarias durante su temporada | Funcional | Aprobado | Miguel Angel Moya Gonzalez | Requisitos y pruebas |
| C04 | 10/12/2026 | Establecer límites diarios para las milhojas individuales | Funcional | Aprobado | Miguel Angel Moya Gonzalez | Requisitos y pruebas |
| C05 | 10/12/2026 | Incorporar tartas de milhojas según el número de personas | Funcional | Aprobado | Miguel Angel Moya Gonzalez | Requisitos y pruebas |

### 3.1. C01 - Gestión de una única tienda

- **Identificador:** C01
- **Fecha de solicitud:** 10/12/2026
- **Responsable:** Miguel Angel Moya Gonzalez.
- **Descripción del cambio:** Gestionar una única tienda y su obrador.
- **Motivo de la solicitud:** Simplificar el desarrollo de la primera versión.
- **Requisitos afectados:** Gestión de tiendas, encargos y filtros.
- **Tareas afectadas:** Diseño, desarrollo y base de datos.
- **Impacto en el tiempo:** Reduce la complejidad del desarrollo.
- **Impacto en recursos o costes:** No se prevén costes adicionales.
- **Impacto en el alcance del proyecto:** Se reduce el alcance inicial.
- **Decisión:** Aprobado.
- **Justificación de la decisión:** Se prioriza el funcionamiento correcto de una tienda antes de ampliar la aplicación.
- **Documentación que debe actualizarse:** Requisitos, diseño y planificación.
- **Fecha de aplicación:** Pendiente de completar.
- **Comprobación posterior:** Pendiente.

### 3.2. C02 - Menú de navegación superior

- **Identificador:** C02
- **Fecha de solicitud:** 10/12/2026
- **Responsable:** Miguel Angel Moya Gonzalez.
- **Descripción del cambio:** Sustituir el menú lateral del prototipo por un menú superior responsive.
- **Motivo de la solicitud:** Adaptar el diseño a los requisitos de la Fase 5A.
- **Requisitos afectados:** Navegación y diseño de interfaces.
- **Tareas afectadas:** Maquetación de las cuatro pantallas.
- **Impacto en el tiempo:** Requiere adaptar la estructura HTML prevista.
- **Impacto en recursos o costes:** Sin costes adicionales.
- **Impacto en el alcance del proyecto:** No modifica las funcionalidades principales.
- **Decisión:** Aprobado.
- **Justificación de la decisión:** Facilita la navegación y la adaptación a diferentes tamaños de pantalla mediante Bootstrap.
- **Documentación que debe actualizarse:** Diseño y prototipo.
- **Fecha de aplicación:** 10/12/2026 en index.html, 12/12/2026 en reserva.html y encargos.html y 13/12/2026 en confirmacion.html.
- **Comprobación posterior:** Se ha comprobado el funcionamiento del menú superior en las cuatro pantallas (index.html, reserva.html, encargos.html y confirmacion.html), así como su adaptación a escritorio, tableta y móvil. El menú hamburguesa funciona correctamente. Cambio aplicado y verificado el 13/12/2026. Las comprobaciones finales se recogen en registro-pruebas.md.


**Evidencias:**

**Vista de escritorio:**

![Menú en escritorio](evidencias/F5A-inicio-escritorio.PNG)

**Vista responsive:**

![Menú responsive](evidencias/F5A-inicio-responsive-01.PNG)

**Vista de escritorio del formulario:**

![Menú en reserva.html](evidencias/F5A-reserva-escritorio-01.PNG)

**Vista responsive del formulario:**

![Menú responsive en reserva.html](evidencias/F5A-reserva-responsive-01.PNG)

**Vista de escritorio del listado:**

![Menú en encargos.html](evidencias/F5A-encargos-escritorio-01.PNG)

**Vista responsive del listado:**

![Menú responsive en encargos.html](evidencias/F5A-encargos-responsive-01.PNG)


### 3.3. C03 - Disponibilidad de roscones

- **Identificador:** C03
- **Fecha de solicitud:** 10/12/2026
- **Responsable:** Miguel Angel Moya Gonzalez.
- **Descripción del cambio:** Establecer un máximo de 200 roscones diarios entre el 29 de diciembre y el 6 de enero, ambos incluidos. El límite será común para todas sus variedades.
- **Motivo de la solicitud:** Organizar la producción durante la campaña de Reyes.
- **Requisitos afectados:** Disponibilidad y gestión de encargos.
- **Tareas afectadas:** Calendario, catálogo y validación de cantidades.
- **Impacto en el tiempo:** Requiere implementar y comprobar las restricciones de fechas y cantidades.
- **Impacto en recursos o costes:** No se prevén costes adicionales.
- **Impacto en el alcance del proyecto:** Se incorporan reglas de disponibilidad.
- **Decisión:** Aprobado.
- **Justificación de la decisión:** Evitar aceptar más encargos de los previstos para la producción diaria.
- **Documentación que debe actualizarse:** Requisitos y registro de pruebas.
- **Fecha de aplicación:** Pendiente.
- **Comprobación posterior:** Pendiente de implementación.

### 3.4. C04 - Disponibilidad de milhojas individuales

- **Identificador:** C04
- **Fecha de solicitud:** 10/12/2026
- **Responsable:** Miguel Angel Moya Gonzalez.
- **Descripción del cambio:** Establecer un límite de 100 milhojas individuales al día de lunes a jueves. Los viernes, sábados y domingos no tendrán límite establecido.
- **Motivo de la solicitud:** Adaptar los encargos a la organización habitual del obrador.
- **Requisitos afectados:** Disponibilidad y gestión de encargos.
- **Tareas afectadas:** Calendario y validación de cantidades.
- **Impacto en el tiempo:** Requiere desarrollar y comprobar los límites según el día de la semana.
- **Impacto en recursos o costes:** No se prevén costes adicionales.
- **Impacto en el alcance del proyecto:** Se incorporan reglas de disponibilidad según el día.
- **Decisión:** Aprobado.
- **Justificación de la decisión:** Durante el fin de semana el obrador se prepara para una mayor producción.
- **Documentación que debe actualizarse:** Requisitos y registro de pruebas.
- **Fecha de aplicación:** 13/12/2026, parcial (calendario JavaScript).
- **Comprobación posterior:** F5B-P01, F5B-P04 y F5B-P11 superadas con datos ficticios. Pendiente validación de cantidad y servidor.

### 3.5. C05 - Tartas de milhojas

- **Identificador:** C05
- **Fecha de solicitud:** 10/12/2026
- **Responsable:** Miguel Angel Moya Gonzalez.
- **Descripción del cambio:** Incorporar tartas de milhojas para 8, 10, 12, 15 y 20 personas, sin descontar sus raciones del límite de milhojas individuales.
- **Motivo de la solicitud:** Representar los formatos de venta habituales de la pastelería.
- **Requisitos afectados:** Catálogo y formulario de encargos.
- **Tareas afectadas:** Diseño del formulario, catálogo y gestión de productos.
- **Impacto en el tiempo:** Requiere incorporar las opciones de tamaño al formulario.
- **Impacto en recursos o costes:** No se prevén costes adicionales.
- **Impacto en el alcance del proyecto:** Se amplían las opciones de encargo del producto.
- **Decisión:** Aprobado.
- **Justificación de la decisión:** Las tartas se encargan con menor frecuencia y no necesitan compartir el límite de las milhojas individuales.
- **Documentación que debe actualizarse:** Requisitos, catálogo y pruebas.
- **Fecha de aplicación:** 12/12/2026. Implementación parcial en reserva.html y representación visual en encargos.html.
- **Comprobación posterior:** Se han incorporado al formulario las opciones de tartas de milhojas para 8, 10, 12, 15 y 20 personas. En encargos.html se muestran ejemplos ficticios de tartas para 10 y 15 personas. Queda pendiente relacionar dinámicamente los productos con sus formatos y comprobar las reglas de disponibilidad.


**Evidencia:**

[Formulario de nuevos encargos](evidencias/F5A-reserva-escritorio-02.PNG)

[Listado de encargos de ejemplo](evidencias/F5A-encargos-escritorio-02.PNG)


## 4. Ejemplo de utilización (simulado)

**Identificador:** C-EJ01

**Fecha:** Ejemplo sin fecha real

**Responsable:** Responsable del proyecto

**Descripción del cambio:** Incorporar el envío de un correo electrónico cuando un encargo cambie al estado preparado.

**Motivo:** Facilitar la comunicación con el cliente y evitar llamadas innecesarias.

**Requisitos afectados:** Gestión de estados y notificaciones.

**Tareas afectadas:** Desarrollo de estados, integración y pruebas.

**Impacto en el tiempo:** Sería necesario añadir horas para configurar el envío de correos y comprobar su funcionamiento.

**Impacto en recursos o costes:** Podría requerirse un servicio de correo electrónico y su configuración.

**Impacto en el alcance:** Se añadiría una funcionalidad que no está incluida en la primera versión de DulceReserva.

**Decisión del ejemplo:** Aplazado para una posible versión futura.

**Justificación:** Se priorizan las funcionalidades principales de registro, consulta y gestión de encargos para cumplir la planificación inicial.

**Documentación afectada:** Requisitos y planificación, únicamente si el cambio llegara a aprobarse.

**Comprobación posterior:** No procede mientras el cambio esté aplazado.

Este caso es únicamente un ejemplo de cómo se utilizará el procedimiento. No corresponde a una solicitud real ni a una funcionalidad implementada.

## 5. Seguimiento y actualización

El registro se revisará cuando aparezcan propuestas de modificación y durante las revisiones periódicas del proyecto.

Los cambios aprobados se reflejarán en GitHub Projects y, cuando sea necesario, en los documentos de planificación, requisitos y pruebas.

El historial de GitHub permitirá consultar las actualizaciones realizadas en este archivo.


## 6. Estado actual

**Última actualización:** 13/12/2026.

A fecha de 13/12/2026 se han registrado cinco cambios reales durante la Fase 5, relacionados con el alcance, el diseño y las reglas de disponibilidad de DulceReserva.

Todos los cambios han sido aprobados por el responsable del proyecto.

El cambio C02 se ha aplicado y verificado en las cuatro pantallas. Se ha comprobado su adaptación responsive y el funcionamiento del menú desplegable. Se considera completado en la Fase 5A.

El cambio C05 se ha aplicado parcialmente mediante la incorporación de los formatos de tartas de milhojas al formulario de nuevos encargos y su representación mediante datos ficticios en el listado.

La corrección INC-08 permite introducir fechas para tartas sin aplicar el límite de milhojas individuales (C05); sigue pendiente su validación definitiva.

Los cambios C01 y C03 permanecen pendientes de implementación completa. C04 se ha aplicado parcialmente en Fase 5B: límite diario de 100 de lunes a jueves, aviso desde 80 y sin límite establecido de viernes a domingo. El calendario se activa solo para milhojas individuales; se ha corregido el bloqueo indebido de otros productos. Los cierres de prueba son simulados y no modifican las reglas reales del negocio. La validación definitiva queda pendiente.

No se han registrado nuevas solicitudes de cambio durante las sesiones del 12/12/2026 y el cierre de la Fase 5A del 13/12/2026. Los ajustes de los enlaces a redes sociales y el ejemplo de estilo directo y externo corresponden al cumplimiento del enunciado, no a cambios de alcance.

Las correcciones visuales de los botones y del resaltado de las filas en dispositivos táctiles se han documentado como incidencias INC-06 e INC-07 en registro-incidencias.md.

Las comprobaciones y sus evidencias quedan registradas en la documentación correspondiente.
