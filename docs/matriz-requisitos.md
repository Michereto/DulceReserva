
# Matriz de requisitos - DulceReserva

Este documento recoge los requisitos principales de DulceReserva y los criterios que se utilizarán para comprobar su cumplimiento.

La matriz relaciona cada requisito con sus criterios de aceptación, las pruebas previstas o realizadas y las evidencias que deberán conservarse durante el desarrollo.

Los requisitos se verificarán progresivamente conforme avance la implementación de la aplicación.

## 1. Matriz de requisitos y criterios de aceptación

| ID | Requisito | Criterio de aceptación | Comprobación prevista o realizada | Evidencia | Estado |
|---|---|---|---|---|---|
| R01 | Inicio de sesión | Los usuarios acceden con credenciales válidas y se identifica correctamente su rol | Probar accesos correctos e incorrectos | Captura del acceso y registro de prueba | Pendiente |
| R02 | Permisos de usuarios | Tienda puede gestionar encargos; obrador puede consultar y marcar como preparado, pero no modificar los datos del encargo | Intentar modificar un encargo desde el rol de obrador (P04) | Prueba de permisos y captura del resultado | Pendiente |
| R03 | Registro de encargos | Los datos obligatorios del cliente y del pedido se guardan correctamente | Crear un encargo y consultar sus datos (P01). Navegación del formulario y confirmación estática comprobadas mediante F5A-P13, F5A-P56, F5A-P60 y F5A-P64 | [Formulario de nuevos encargos](evidencias/F5A-reserva-escritorio-01.PNG) | Parcialmente verificado |
| R04 | Validación de formularios | No se permiten encargos sin los campos obligatorios o con datos inválidos | Enviar formularios incompletos o incorrectos (P02). Validaciones HTML comprobadas mediante F5A-P08 a F5A-P12 y F5A-P54 | [Campos obligatorios](evidencias/F5A-reserva-validacion-01.PNG) y [cantidad mínima](evidencias/F5A-reserva-validacion-02.PNG) | Parcialmente verificado |
| R05 | Disponibilidad y capacidad | Se consultan los productos activos y se avisa cuando se supera la capacidad configurada | F5B-P01, P04, P11: capacidad simulada de milhojas; P03 general pendiente | [Evidencia F5B](evidencias/F5B-bloqueo-01.png) | Parcialmente verificado |
| R06 | Gestión de encargos | Tienda puede buscar, modificar y cancelar encargos | Realizar cada operación y comprobar los cambios. Interfaz de gestión comprobada mediante F5A-P29, F5A-P30, F5A-P33 y F5A-P40 | [Filtros de encargos](evidencias/F5A-encargos-escritorio-01.PNG) y [listado de encargos](evidencias/F5A-encargos-escritorio-02.PNG) | Parcialmente verificado |
| R07 | Estados de encargos | Se gestionan correctamente los estados pendiente, preparado, recogido y cancelado según los permisos | Cambiar estados desde los perfiles autorizados. Representación visual comprobada mediante F5A-P23, F5A-P33 y F5A-P40 | [Estados de encargos](evidencias/F5A-encargos-escritorio-02.PNG) | Parcialmente verificado |
| R08 | Previsión diaria | Se muestran las cantidades de producción previstas para una fecha | F5B-P05 y P06: totales diarios ficticios; P05 general pendiente | [Evidencia F5B](evidencias/F5B-disponibilidad-01.png) | Parcialmente verificado |
| R09 | Previsión por horas | Se pueden consultar encargos y cantidades por franja horaria | F5B-P06: cantidades por franja con datos ficticios | [Evidencia F5B](evidencias/F5B-disponibilidad-01.png) | Parcialmente verificado |
| R10 | Encargos cancelados | Los encargos cancelados permanecen registrados, pero no cuentan para producción | F5B-P07: exclusión de cancelados; P05 general pendiente | [Evidencia F5B](evidencias/F5B-disponibilidad-01.png) | Parcialmente verificado |
| R11 | Consulta por tienda | El obrador puede filtrar los encargos según su tienda de origen | Consultar encargos de diferentes tiendas en una futura ampliación | Registro de cambios C01 | Aplazado |
| R12 | Adaptación de interfaz | Las funciones principales pueden utilizarse en ordenador, tableta y móvil | Comprobar las pantallas en diferentes tamaños. Pruebas F5A-P05, F5A-P06, F5A-P15 a F5A-P21, F5A-P35 a F5A-P43, F5A-P45 a F5A-P47, F5A-P55, F5A-P61, F5A-P62 y F5A-P65 | [Inicio responsive](evidencias/F5A-inicio-responsive-01.PNG), [formulario responsive](evidencias/F5A-reserva-responsive-01.PNG) y [listado responsive](evidencias/F5A-encargos-responsive-03.PNG) | Parcialmente verificado |

## 2. Estados de cumplimiento

Cada requisito podrá encontrarse en uno de los siguientes estados:

- **Pendiente:** todavía no se ha realizado la comprobación del requisito.
- **Parcialmente verificado:** se han comprobado algunos aspectos del requisito, pero todavía falta completar su implementación o realizar otras pruebas.
- **Cumplido:** se ha comprobado completamente y el resultado coincide con el criterio de aceptación.
- **Necesita corrección:** la comprobación ha detectado un problema que debe solucionarse.
- **Aplazado:** el requisito queda fuera del alcance de la versión actual debido a un cambio aprobado.

## 3. Procedimiento de verificación

Para comprobar el cumplimiento de un requisito se seguirán estos pasos:

1. Identificar el requisito que se va a verificar.
2. Preparar los datos necesarios para la comprobación.
3. Ejecutar la prueba o acción prevista.
4. Comparar el resultado obtenido con el criterio de aceptación.
5. Registrar el resultado y conservar las evidencias.
6. Actualizar el estado del requisito en esta matriz.
7. Si existe un problema, registrar una incidencia en registro-incidencias.md y, cuando corresponda, en GitHub Issues.
8. Repetir la comprobación después de aplicar la corrección.

## 4. Relación con el registro de pruebas

Las pruebas funcionales P01 a P05 y las pruebas de la Fase 5A están descritas en el archivo [registro-pruebas.md](registro-pruebas.md).

Los requisitos que no tengan asignada una prueba con identificador específico se comprobarán mediante las acciones indicadas en esta matriz.

Durante el desarrollo se añadirán nuevos casos al registro de pruebas cuando sea necesario.

### 4.1. Comprobaciones realizadas durante la Fase 5A

| Requisito | Pruebas relacionadas | Resultado | Comprobaciones pendientes |
|---|---|---|---|
| R03 | F5A-P13, F5A-P56, F5A-P60 y F5A-P64 | El formulario permite continuar a la página de confirmación y visualizar un resumen ficticio | Guardar y consultar los encargos mediante la base de datos |
| R04 | F5A-P08 a F5A-P12 y F5A-P54 | Las validaciones básicas de HTML5 funcionan correctamente y se mantienen después de modificar los estilos | Validar productos, variedades, fechas, disponibilidad y datos en el servidor |
| R06 | F5A-P29, F5A-P30, F5A-P33 y F5A-P40 | Se ha comprobado la interfaz de gestión, el restablecimiento de filtros, la navegación al formulario y la presentación de los botones de gestión | Implementar y comprobar la búsqueda, consulta, modificación y cancelación de encargos reales |
| R07 | F5A-P23, F5A-P33 y F5A-P40 | Los cuatro estados se distinguen mediante textos y colores. Los botones de edición de encargos recogidos y cancelados aparecen deshabilitados | Implementar los cambios de estado y comprobar los permisos correspondientes |
| R12 | F5A-P05, F5A-P06, F5A-P15 a F5A-P21, F5A-P35 a F5A-P43, F5A-P45 a F5A-P47, F5A-P55, F5A-P61, F5A-P62 y F5A-P65 | Las cuatro pantallas se adaptan a los tamaños comprobados, incluida la revisión conjunta a 768 px. La tabla permite desplazarse horizontalmente sin afectar al ancho general de la página | Comprobar la adaptación de las funcionalidades reales cuando se implementen |

Las comprobaciones realizadas durante esta fase corresponden a la interfaz de usuario.

El listado de encargos utiliza datos ficticios. Los filtros de búsqueda, los botones de gestión y la paginación son elementos demostrativos y todavía no realizan operaciones sobre encargos reales.

No se consideran verificaciones completas de las funcionalidades que requieren JavaScript, PHP o una base de datos.

### 4.2. Relación con los cambios aprobados

| Cambio | Requisitos afectados | Situación actual |
|---|---|---|
| C01 - Gestión de una única tienda | R11 | Se aplaza la gestión de varias tiendas para una futura ampliación |
| C02 - Menú superior responsive | R12 | Aplicado y comprobado en las cuatro pantallas |
| C03 - Disponibilidad de roscones | R03, R04 y R05 | Pendiente de implementar las restricciones de fechas y cantidades |
| C04 - Disponibilidad de milhojas individuales | R03, R04 y R05 | Límites diarios simulados en Fase 5B; pendiente validación real |
| C05 - Tartas de milhojas | R03 y R04 | Formatos incorporados al formulario y representados mediante datos ficticios en el listado. Pendiente de validación dinámica y almacenamiento |

La información detallada de los cambios se encuentra en el archivo [registro-cambios.md](registro-cambios.md).

### 4.3. Comprobaciones de Fase 5B

| Requisito | Pruebas | Resultado y límite |
|---|---|---|
| R04 | F5B-P04, F5B-P08, F5B-P11 | Validación de fechas para milhojas; pendiente servidor |
| R05 | F5B-P01, F5B-P04, F5B-P11 | Capacidad diaria simulada; pendiente cantidad solicitada y otros productos |
| R08 | F5B-P05, F5B-P06 | Totales diarios ficticios; pendiente datos reales |
| R09 | F5B-P06 | Previsión por franjas; pendiente integración con obrador |
| R10 | F5B-P07 | Exclusión de cancelados ficticios; pendiente cancelación real |
| R12 | F5B-P12 | Calendario comprobado a 1440, 768 y 375 px |

## 5. Registro de evidencias

Las evidencias podrán incluir:

- Capturas de pantalla de las funcionalidades.
- Resultados de los casos de prueba.
- Referencias a incidencias de GitHub Issues.
- Referencias a commits relacionados con la implementación.
- Comprobaciones de los datos guardados en la base de datos.

Cuando corresponda, las capturas se guardarán en docs/evidencias/ y se identificarán mediante el requisito, la pantalla o la prueba relacionada.

Se utilizarán datos ficticios para evitar publicar información personal de clientes reales.

### 5.1. Evidencias disponibles de la Fase 5A

**Página de inicio:**

- [Vista de escritorio](evidencias/F5A-inicio-escritorio.PNG)
- [Vista responsive](evidencias/F5A-inicio-responsive-01.PNG)

**Formulario de nuevos encargos:**

- [Vista de escritorio - Parte superior](evidencias/F5A-reserva-escritorio-01.PNG)
- [Vista de escritorio - Parte inferior](evidencias/F5A-reserva-escritorio-02.PNG)
- [Vista responsive - Parte superior](evidencias/F5A-reserva-responsive-01.PNG)
- [Vista responsive - Parte inferior](evidencias/F5A-reserva-responsive-02.PNG)
- [Validación de campos obligatorios](evidencias/F5A-reserva-validacion-01.PNG)
- [Validación de cantidad mínima](evidencias/F5A-reserva-validacion-02.PNG)

**Listado de encargos:**

- [Vista de escritorio - Título y filtros](evidencias/F5A-encargos-escritorio-01.PNG)
- [Vista de escritorio - Tabla y paginación](evidencias/F5A-encargos-escritorio-02.PNG)
- [Vista responsive - Menú y filtros](evidencias/F5A-encargos-responsive-01.PNG)
- [Vista responsive - Tabla y paginación](evidencias/F5A-encargos-responsive-02.PNG)
- [Vista responsive - Estados y acciones](evidencias/F5A-encargos-responsive-03.PNG)

**Pantalla de confirmación:**

- Resultados F5A-P56 a F5A-P63 del registro de pruebas. Las rutas de las capturas se incorporarán cuando se confirme su almacenamiento en docs/evidencias/.

## 6. Seguimiento y actualización

La matriz se actualizará progresivamente conforme se implementen y comprueben las funcionalidades.

Si un requisito necesita corrección, permanecerá en ese estado hasta que se solucione el problema y se repita la comprobación.

Los requisitos parcialmente verificados no se considerarán cumplidos hasta completar todas las comprobaciones necesarias.

Los requisitos aplazados se conservarán en la matriz para mantener un registro de las decisiones tomadas durante el desarrollo.

La información recogida permitirá conocer qué funcionalidades están verificadas y cuáles siguen pendientes antes de finalizar DulceReserva.

## 7. Estado actual

**Última actualización:** 13/12/2026.

| Estado | Número de requisitos |
|---|---|
| Pendiente | 2 |
| Parcialmente verificado | 9 |
| Cumplido | 0 |
| Necesita corrección | 0 |
| Aplazado | 1 |
| Total | 12 |

Durante la Fase 5A se han desarrollado las pantallas index.html, reserva.html, encargos.html y confirmacion.html.

Se han realizado las siguientes comprobaciones:

- Página de inicio: 7 pruebas superadas.
- Formulario de nuevos encargos: 15 pruebas superadas.
- Listado de encargos: 22 pruebas superadas.
- Comprobaciones posteriores a la corrección del resaltado táctil: 3 pruebas superadas.
- Pruebas de regresión de index.html y reserva.html: 8 pruebas superadas.

- Pantalla de confirmación: 8 pruebas superadas.
- Navegación conjunta y revisión final: 6 pruebas superadas.

En total, se han registrado 69 comprobaciones finales superadas.

Durante el desarrollo de encargos.html se detectaron dos incidencias visuales, INC-06 e INC-07, que fueron corregidas y comprobadas correctamente.

Los requisitos R03, R04, R05, R06, R07, R08, R09, R10 y R12 se encuentran parcialmente verificados.

El requisito R11 queda aplazado debido al cambio de alcance aprobado en C01.

Las pruebas funcionales generales P01 a P05 permanecen pendientes de ejecución completa.

La maquetación y las comprobaciones de interfaz de la Fase 5A han finalizado. R12 permanece parcialmente verificado porque todavía deben comprobarse las funcionalidades reales en los distintos dispositivos. El ZIP de Fase 5A fue comprobado y entregado; queda pendiente el ZIP de Fase 5B.

Los resultados y las evidencias se incorporarán progresivamente durante las siguientes fases del proyecto.
