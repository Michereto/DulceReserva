
# Registro de pruebas - DulceReserva

Este documento recoge las pruebas previstas y realizadas para comprobar que DulceReserva cumple sus requisitos principales.

Las pruebas se realizarán progresivamente durante el desarrollo y la fase de comprobación de la aplicación, registrando los resultados y las evidencias obtenidas.

## 1. Casos de prueba previstos

| ID | Requisito | Acción que se realizará | Resultado esperado | Estado |
|---|---|---|---|---|
| P01 | R03 - Registro de encargos | Crear un encargo con todos los datos obligatorios | El encargo se guarda y puede consultarse correctamente | Pendiente |
| P02 | R04 - Validación de formularios | Intentar registrar un encargo sin nombre del cliente o con otros campos obligatorios vacíos | Se muestra un mensaje de error y no se guarda el encargo | Pendiente |
| P03 | R05 - Disponibilidad y capacidad | Registrar un encargo que supere la capacidad configurada para una franja horaria | Se muestra una advertencia de sobrecarga antes de confirmar | Pendiente |
| P04 | R02 - Permisos de usuarios | Acceder como obrador e intentar modificar los datos de un encargo | El sistema impide la modificación de los datos del encargo | Pendiente |
| P05 | R08 y R10 - Previsión de producción | Registrar varios encargos, cancelar uno y consultar los totales de producción | La previsión muestra las cantidades correctas y excluye el encargo cancelado | Pendiente |

## 2. Procedimiento de ejecución

Para realizar cada prueba se seguirá este procedimiento:

1. Preparar los datos necesarios utilizando información ficticia.
2. Ejecutar la acción indicada en el caso de prueba.
3. Comparar el resultado obtenido con el resultado esperado.
4. Registrar el resultado real, la fecha y las observaciones.
5. Guardar una captura u otra evidencia cuando sea necesario.
6. Si la prueba falla, registrar una incidencia y repetirla después de corregir el problema.

### 2.1. Tipos de pruebas y momento de ejecución

| Tipo de prueba | Objetivo | Momento de ejecución |
|---|---|---|
| Visual | Comprobar la aplicación de la guía de estilos | Después de desarrollar cada pantalla |
| Responsive | Comprobar la adaptación a diferentes tamaños de pantalla | Después de maquetar cada pantalla |
| Navegación | Comprobar los enlaces y botones de navegación | Después de incorporar los elementos de navegación |
| Validación | Comprobar los campos obligatorios y las restricciones de los formularios | Después de implementar cada formulario |
| Funcionamiento offline | Comprobar que los recursos locales funcionan sin conexión a Internet | Durante la Fase 5A y antes de la entrega |
| Funcional | Comprobar el funcionamiento de las funcionalidades principales | Después de implementar cada funcionalidad |
| Integración | Comprobar la comunicación entre la interfaz, el servidor y la base de datos | Después de integrar los componentes |
| Regresión | Comprobar que los cambios no afectan a funcionalidades anteriores | Después de realizar modificaciones o corregir incidencias |

## 3. Plantilla para registrar una prueba

- **Identificador:**
- **Fecha:**
- **Tipo de prueba:**
- **Requisito relacionado:**
- **Acción realizada:**
- **Resultado esperado:**
- **Resultado obtenido:**
- **Estado:** Pendiente / Superada / Fallida
- **Evidencia:**
- **Observaciones:**
- **Incidencia relacionada (si existe):**

## 4. Registro de resultados

### 4.1. Pruebas funcionales generales

| ID | Fecha | Resultado obtenido | Estado | Evidencia | Observaciones |
|---|---|---|---|---|---|
| P01 | Pendiente | Sin ejecutar | Pendiente | - | Pendiente de implementar el almacenamiento de encargos |
| P02 | Pendiente | Sin ejecutar | Pendiente | - | Validación HTML básica comprobada en la Fase 5A |
| P03 | Pendiente | Sin ejecutar | Pendiente | - | Pendiente de implementar la disponibilidad |
| P04 | Pendiente | Sin ejecutar | Pendiente | - | Pendiente de implementar los permisos |
| P05 | Pendiente | Sin ejecutar | Pendiente | - | Pendiente de implementar la previsión de producción |

### 4.2. Fase 5A - Página de inicio

**Fecha de ejecución:** 11/12/2026.

**Archivo comprobado:** index.html.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P01 | Navegación | Abrir y cerrar el menú hamburguesa | El menú funciona correctamente | El menú se abre y se cierra | Superada |
| F5A-P02 | Visual | Comprobar las tres imágenes del carrusel | Las imágenes se muestran correctamente | Las tres imágenes se visualizan | Superada |
| F5A-P03 | Navegación | Pulsar Nuevo encargo | Se abre reserva.html | Se abre la página correspondiente | Superada |
| F5A-P04 | Navegación | Pulsar Consultar encargos | Se abre encargos.html | Se abre la página correspondiente | Superada |
| F5A-P05 | Responsive | Reducir el ancho de la pantalla y comprobar el pie de página | El contenido se adapta al espacio disponible | El pie de página se adapta correctamente | Superada |
| F5A-P06 | Responsive | Comprobar la página con un ancho de 390 px | El contenido se adapta sin desplazamiento horizontal | La página se adapta correctamente | Superada |
| F5A-P07 | Offline | Abrir la página sin conexión a Internet | Los recursos locales funcionan correctamente | La página funciona sin conexión | Superada |

#### Evidencias de la página de inicio

- [Vista de escritorio](evidencias/F5A-inicio-escritorio.PNG)
- [Vista responsive](evidencias/F5A-inicio-responsive-01.PNG)

**Resultado:** 7 pruebas superadas de 7 realizadas.

### 4.3. Fase 5A - Formulario de nuevos encargos

**Fecha de ejecución:** 12/12/2026.

**Archivo comprobado:** reserva.html.

Las pruebas se han realizado utilizando datos ficticios y las validaciones proporcionadas por HTML5.

#### Pruebas de validación y navegación

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P08 | Validación | Pulsar Continuar con los campos obligatorios vacíos | El navegador impide continuar | Se muestra un aviso de campo obligatorio | Superada |
| F5A-P09 | Validación | Introducir una cantidad de 0 unidades | El navegador rechaza la cantidad | No se permite continuar | Superada |
| F5A-P10 | Validación | Introducir las 07:00 como hora de recogida | El navegador rechaza una hora anterior a la apertura | No se permite continuar | Superada |
| F5A-P11 | Validación | Introducir las 21:30 como hora de recogida | El navegador rechaza una hora posterior al cierre | No se permite continuar | Superada |
| F5A-P12 | Validación | Completar el formulario dejando las observaciones vacías | El formulario permite continuar | Se permite continuar sin observaciones | Superada |
| F5A-P13 | Navegación | Completar el formulario con datos válidos y pulsar Continuar | Se abre confirmacion.html | Se abre la página de confirmación | Superada |
| F5A-P14 | Navegación | Pulsar Cancelar | Se regresa a index.html | Se abre la página de inicio | Superada |

#### Datos ficticios utilizados para las pruebas

| Campo | Valor |
|---|---|
| Nombre y apellidos | Ana López García |
| Teléfono | 600123456 |
| Producto | Milhojas individuales |
| Variedad / formato | Sin variedad |
| Cantidad | 10 |
| Fecha de recogida | 14/12/2026 |
| Hora de recogida | 17:30 |
| Observaciones | Sin observaciones |

#### Pruebas responsive y funcionamiento offline

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P15 | Navegación | Abrir y cerrar el menú hamburguesa | El menú funciona correctamente | El menú se abre y se cierra | Superada |
| F5A-P16 | Responsive | Comprobar la distribución de los campos en móvil | Los campos se colocan uno debajo del otro | Los campos se adaptan correctamente | Superada |
| F5A-P17 | Responsive | Utilizar los campos del formulario en móvil | Los campos pueden utilizarse cómodamente | Los campos son accesibles y utilizables | Superada |
| F5A-P18 | Responsive | Comprobar los botones Continuar y Cancelar | Los botones son visibles | Ambos botones se visualizan correctamente | Superada |
| F5A-P19 | Responsive | Comprobar la posición de la tarjeta de disponibilidad | La tarjeta aparece debajo del formulario | La distribución es correcta | Superada |
| F5A-P20 | Responsive | Comprobar el ancho de la página en móvil | No existe desplazamiento horizontal | El contenido se adapta al ancho disponible | Superada |
| F5A-P21 | Responsive | Comprobar el pie de página en móvil | El pie de página se adapta correctamente | El contenido se distribuye correctamente | Superada |
| F5A-P22 | Offline | Abrir la página sin conexión a Internet | Los recursos locales funcionan correctamente | La página funciona sin conexión | Superada |

#### Evidencias del formulario

**Vista de escritorio:**

- [Parte superior del formulario](evidencias/F5A-reserva-escritorio-01.PNG)
- [Parte inferior del formulario](evidencias/F5A-reserva-escritorio-02.PNG)

**Vista responsive:**

- [Parte superior en móvil](evidencias/F5A-reserva-responsive-01.PNG)
- [Parte inferior y disponibilidad en móvil](evidencias/F5A-reserva-responsive-02.PNG)

**Validaciones:**

- [F5A-P08 - Validación de campos obligatorios](evidencias/F5A-reserva-validacion-01.PNG)
- [F5A-P09 - Validación de cantidad mínima](evidencias/F5A-reserva-validacion-02.PNG)

#### Resultado de las pruebas

- Pruebas de validación y navegación: 7 de 7 superadas.
- Pruebas responsive y offline: 8 de 8 superadas.
- Total: 15 de 15 pruebas superadas.

No se han detectado errores durante estas comprobaciones.

#### Observaciones y limitaciones

El formulario permite introducir los datos del cliente y del encargo, realizar validaciones básicas y navegar a la página de confirmación.

Durante esta fase no se guardan encargos en una base de datos.

La selección de productos y variedades todavía no está relacionada dinámicamente. Tampoco se comprueba la disponibilidad real, la capacidad de producción ni las restricciones de fechas.

El calendario se desarrollará mediante JavaScript durante la Fase 5B.

El envío del formulario mediante GET es provisional y únicamente se utilizará con datos ficticios durante las pruebas de la interfaz.

## 5. Gestión de errores

Cuando una prueba no alcance el resultado esperado, se registrará el problema en el documento registro-incidencias.md y, cuando corresponda, en GitHub Issues, indicando los pasos necesarios para reproducirlo.

Una vez aplicada la corrección, se repetirá la prueba y se actualizará su resultado en este documento.

Las capturas y evidencias se guardarán en la carpeta docs/evidencias/, utilizando nombres relacionados con las pruebas realizadas.

No se utilizarán datos personales de clientes reales en las pruebas ni en las evidencias publicadas.

## 6. Estado actual

**Última actualización:** 12/12/2026.

| Pantalla | Pruebas realizadas | Superadas | Fallidas |
|---|---|---|---|
| index.html | 7 | 7 | 0 |
| reserva.html | 15 | 15 | 0 |
| encargos.html | 0 | 0 | 0 |
| confirmacion.html | 0 | 0 | 0 |
| Total | 22 | 22 | 0 |

Las pruebas realizadas hasta el momento corresponden a la maquetación, navegación, validaciones HTML, adaptación responsive y funcionamiento offline de la Fase 5A.

Los cinco casos de prueba funcionales generales permanecen pendientes de ejecución completa.

Los resultados se incorporarán progresivamente durante el desarrollo de DulceReserva.
