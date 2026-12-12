
# Matriz de requisitos - DulceReserva

Este documento recoge los requisitos principales de DulceReserva y los criterios que se utilizarán para comprobar su cumplimiento.

La matriz relaciona cada requisito con sus criterios de aceptación, las pruebas previstas o realizadas y las evidencias que deberán conservarse durante el desarrollo.

Los requisitos se verificarán progresivamente conforme avance la implementación de la aplicación.

## 1. Matriz de requisitos y criterios de aceptación

| ID | Requisito | Criterio de aceptación | Comprobación prevista o realizada | Evidencia | Estado |
|---|---|---|---|---|---|
| R01 | Inicio de sesión | Los usuarios acceden con credenciales válidas y se identifica correctamente su rol | Probar accesos correctos e incorrectos | Captura del acceso y registro de prueba | Pendiente |
| R02 | Permisos de usuarios | Tienda puede gestionar encargos; obrador puede consultar y marcar como preparado, pero no modificar los datos del encargo | Intentar modificar un encargo desde el rol de obrador (P04) | Prueba de permisos y captura del resultado | Pendiente |
| R03 | Registro de encargos | Los datos obligatorios del cliente y del pedido se guardan correctamente | Crear un encargo y consultar sus datos (P01). Navegación del formulario comprobada mediante F5A-P13 | [Formulario de nuevos encargos](evidencias/F5A-reserva-escritorio-01.PNG) | Parcialmente verificado |
| R04 | Validación de formularios | No se permiten encargos sin los campos obligatorios o con datos inválidos | Enviar formularios incompletos o incorrectos (P02). Validaciones HTML comprobadas mediante F5A-P08 a F5A-P12 | [Campos obligatorios](evidencias/F5A-reserva-validacion-01.PNG) y [cantidad mínima](evidencias/F5A-reserva-validacion-02.PNG) | Parcialmente verificado |
| R05 | Disponibilidad y capacidad | Se consultan los productos activos y se avisa cuando se supera la capacidad configurada | Registrar un encargo en una franja con sobrecarga (P03) y comprobar las reglas aprobadas en C03 y C04 | Captura del aviso y registro de prueba | Pendiente |
| R06 | Gestión de encargos | Tienda puede buscar, modificar y cancelar encargos | Realizar cada operación y comprobar los cambios | Capturas y registros de pruebas | Pendiente |
| R07 | Estados de encargos | Se gestionan correctamente los estados pendiente, preparado, recogido y cancelado según los permisos | Cambiar estados desde los perfiles autorizados | Captura del estado actualizado | Pendiente |
| R08 | Previsión diaria | Se muestran las cantidades de producción previstas para una fecha | Registrar varios encargos y consultar los totales (P05) | Captura del listado y comparación de cantidades | Pendiente |
| R09 | Previsión por horas | Se pueden consultar encargos y cantidades por franja horaria | Filtrar los encargos por fecha y hora | Captura de los resultados filtrados | Pendiente |
| R10 | Encargos cancelados | Los encargos cancelados permanecen registrados, pero no cuentan para producción | Cancelar un encargo y consultar la previsión (P05) | Registro de prueba y captura de los totales | Pendiente |
| R11 | Consulta por tienda | El obrador puede filtrar los encargos según su tienda de origen | Consultar encargos de diferentes tiendas en una futura ampliación | Registro de cambios C01 | Aplazado |
| R12 | Adaptación de interfaz | Las funciones principales pueden utilizarse en ordenador, tableta y móvil | Comprobar las pantallas en diferentes tamaños. Pruebas F5A-P05, F5A-P06 y F5A-P15 a F5A-P21 | [Inicio responsive](evidencias/F5A-inicio-responsive-01.PNG) y [formulario responsive](evidencias/F5A-reserva-responsive-01.PNG) | Parcialmente verificado |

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
| R03 | F5A-P13 | El formulario permite continuar a la página de confirmación | Guardar y consultar los encargos mediante la base de datos |
| R04 | F5A-P08 a F5A-P12 | Las validaciones básicas de HTML5 funcionan correctamente | Validar productos, variedades, fechas, disponibilidad y datos en el servidor |
| R12 | F5A-P05, F5A-P06 y F5A-P15 a F5A-P21 | Las páginas de inicio y nuevo encargo se adaptan correctamente a los tamaños comprobados | Comprobar las pantallas restantes y realizar una revisión responsive conjunta |

Las comprobaciones realizadas durante esta fase corresponden a la interfaz de usuario.

No se consideran verificaciones completas de las funcionalidades que requieren JavaScript, PHP o una base de datos.

### 4.2. Relación con los cambios aprobados

| Cambio | Requisitos afectados | Situación actual |
|---|---|---|
| C01 - Gestión de una única tienda | R11 | Se aplaza la gestión de varias tiendas para una futura ampliación |
| C02 - Menú superior responsive | R12 | Aplicado y comprobado en index.html y reserva.html |
| C03 - Disponibilidad de roscones | R03, R04 y R05 | Pendiente de implementar las restricciones de fechas y cantidades |
| C04 - Disponibilidad de milhojas individuales | R03, R04 y R05 | Pendiente de implementar los límites diarios |
| C05 - Tartas de milhojas | R03 y R04 | Formatos incorporados al formulario. Pendiente de validación dinámica y almacenamiento |

La información detallada de los cambios se encuentra en el archivo [registro-cambios.md](registro-cambios.md).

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

## 6. Seguimiento y actualización

La matriz se actualizará progresivamente conforme se implementen y comprueben las funcionalidades.

Si un requisito necesita corrección, permanecerá en ese estado hasta que se solucione el problema y se repita la comprobación.

Los requisitos parcialmente verificados no se considerarán cumplidos hasta completar todas las comprobaciones necesarias.

Los requisitos aplazados se conservarán en la matriz para mantener un registro de las decisiones tomadas durante el desarrollo.

La información recogida permitirá conocer qué funcionalidades están verificadas y cuáles siguen pendientes antes de finalizar DulceReserva.

## 7. Estado actual

**Última actualización:** 12/12/2026.

| Estado | Número de requisitos |
|---|---|
| Pendiente | 8 |
| Parcialmente verificado | 3 |
| Cumplido | 0 |
| Necesita corrección | 0 |
| Aplazado | 1 |
| Total | 12 |

Durante la Fase 5A se han desarrollado las pantallas index.html y reserva.html.

Se han realizado 22 pruebas de interfaz, navegación, validación HTML, adaptación responsive y funcionamiento offline. Todas ellas se han superado correctamente.

Los requisitos R03, R04 y R12 se encuentran parcialmente verificados.

El requisito R11 queda aplazado debido al cambio de alcance aprobado en C01.

Las pruebas funcionales generales P01 a P05 permanecen pendientes de ejecución completa.

Los resultados y las evidencias se incorporarán progresivamente durante las siguientes fases del proyecto.
