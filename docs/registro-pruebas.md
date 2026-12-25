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
| Usabilidad | Comprobar el manejo de controles y el foco visible | Después de incorporar los controles de cada pantalla |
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
| P03 | Pendiente | Sin ejecutar | Pendiente | - | Disponibilidad de milhojas comprobada con datos ficticios en F5B; pendiente validación real |
| P04 | Pendiente | Sin ejecutar | Pendiente | - | Pendiente de implementar los permisos |
| P05 | Pendiente | Sin ejecutar | Pendiente | - | Previsión simulada comprobada en F5B; pendiente integración real |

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

### 4.4. Fase 5A - Listado de encargos

**Fecha de ejecución:** 12/12/2026.

**Archivo comprobado:** encargos.html.

Se utilizan seis encargos ficticios. Las pruebas responsive se realizan en la vista móvil del navegador.

#### Pruebas visuales

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P23 | Visual | Comprobar los cuatro estados | Etiquetas legibles con los colores previstos | Los cuatro estados se distinguen | Superada |
| F5A-P24 | Visual | Comprobar la cabecera | Fondo chocolate | Cabecera chocolate | Superada |
| F5A-P25 | Visual | Pasar el ratón sobre las filas | Resaltado crema | Resaltado correcto | Superada |
| F5A-P26 | Visual | Comprobar la paginación | Colores de la guía | Paginación sin azul | Superada |
| F5A-P27 | Visual | Pulsar los botones | Mantener la paleta | Sin color azul tras corregir INC-06 | Superada |
| F5A-P28 | Visual | Comprobar botones deshabilitados | Color gris | Color gris correcto | Superada |

#### Pruebas de navegación y usabilidad

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P29 | Navegación | Pulsar Nuevo encargo | Abrir reserva.html | Se abre reserva.html | Superada |
| F5A-P30 | Usabilidad | Rellenar y limpiar los cuatro filtros | Restablecer valores iniciales | Filtros restablecidos | Superada |
| F5A-P31 | Navegación | Pulsar Inicio en breadcrumb | Abrir index.html | Se abre index.html | Superada |
| F5A-P32 | Navegación | Comprobar los tres enlaces del menú | Abrir las páginas correspondientes | Enlaces correctos | Superada |
| F5A-P33 | Usabilidad | Pulsar Editar en encargos recogidos y cancelados | Impedir la pulsación | Botones deshabilitados | Superada |
| F5A-P34 | Usabilidad | Recorrer controles con Tab | Foco visible | Foco visible | Superada |

#### Pruebas responsive y funcionamiento offline

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P35 | Navegación | Abrir y cerrar menú hamburguesa | Menú operativo | Menú correcto | Superada |
| F5A-P36 | Responsive | Comprobar título y Nuevo encargo | Adaptación al ancho | Distribución correcta | Superada |
| F5A-P37 | Responsive | Comprobar los cuatro filtros | Campos apilados | Campos uno debajo de otro | Superada |
| F5A-P38 | Responsive | Comprobar Buscar y Limpiar filtros | Botones visibles | Ambos visibles | Superada |
| F5A-P39 | Responsive | Arrastrar sobre la tabla | Desplazamiento horizontal interno | Se pueden consultar todas las columnas | Superada |
| F5A-P40 | Responsive | Desplazar tabla hasta estados y acciones | Elementos visibles | Estados y botones visibles | Superada |
| F5A-P41 | Responsive | Comprobar paginación | Adaptación al ancho | Paginación adaptada | Superada |
| F5A-P42 | Responsive | Comprobar ancho de página | Sin desplazamiento horizontal general | Sin desplazamiento general | Superada |
| F5A-P43 | Responsive | Comprobar pie de página | Adaptación correcta | Pie adaptado | Superada |
| F5A-P44 | Offline | Abrir sin conexión | Recursos locales operativos | Página operativa | Superada |

#### Comprobaciones de la corrección táctil (INC-07)

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P45 | Regresión | Pulsar una fila en móvil tras la corrección | Sin resaltado persistente | No permanece resaltada | Superada |
| F5A-P46 | Regresión | Desplazar tabla en móvil tras la corrección | Mantener desplazamiento | Desplazamiento correcto | Superada |
| F5A-P47 | Regresión | Pasar el ratón sobre filas en escritorio | Mantener resaltado crema | Resaltado correcto | Superada |

#### Evidencias del listado

- [Escritorio: título y filtros](evidencias/F5A-encargos-escritorio-01.PNG)
- [Escritorio: tabla y paginación](evidencias/F5A-encargos-escritorio-02.PNG)
- [Móvil: menú y filtros](evidencias/F5A-encargos-responsive-01.PNG)
- [Móvil: tabla y paginación](evidencias/F5A-encargos-responsive-02.PNG)
- [Móvil: tabla desplazada](evidencias/F5A-encargos-responsive-03.PNG)

#### Resultado y observaciones

Se han superado las 22 pruebas previstas y las tres comprobaciones adicionales de la corrección táctil. Durante el desarrollo se detectó el color azul al pulsar botones (INC-06) y el resaltado persistente de filas en móvil (INC-07). Ambos problemas se corrigieron y se comprobó el resultado. Los identificadores se incorporarán al registro de incidencias.

El desplazamiento horizontal dentro de la tabla es intencionado y permite consultar todas las columnas. No se considera una incidencia.

Los filtros de búsqueda, las acciones Ver y Editar y la paginación son demostrativos. Limpiar filtros funciona mediante HTML. La desactivación de Editar en encargos recogidos y cancelados representa una propuesta de interfaz, no una regla de permisos implementada. No existe todavía gestión real de encargos ni conexión a la base de datos.

### 4.5. Pruebas de regresión de las pantallas anteriores

**Fecha de ejecución:** 12/12/2026.

Tras modificar styles.css se comprueba que las pantallas anteriores mantienen su diseño y comportamiento.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P48 | Regresión | Comprobar menú y pie de index.html | Mantener diseño | Diseño correcto | Superada |
| F5A-P49 | Regresión | Utilizar carrusel de index.html | Funcionamiento correcto | Carrusel operativo | Superada |
| F5A-P50 | Regresión | Comprobar botones de index.html | Mantener colores | Colores correctos | Superada |
| F5A-P51 | Regresión | Pulsar enlaces a Nuevo encargo y Encargos en index.html | Abrir páginas correspondientes | Enlaces correctos | Superada |
| F5A-P52 | Regresión | Comprobar campos de reserva.html | Mantener estilos | Estilos correctos | Superada |
| F5A-P53 | Regresión | Pulsar Continuar y Cancelar en reserva.html | Sin azul al pulsar | Colores correctos | Superada |
| F5A-P54 | Regresión | Comprobar campos obligatorios de reserva.html | Mantener validaciones | Validaciones correctas | Superada |
| F5A-P55 | Regresión | Comprobar formulario y calendario en móvil | Mantener distribución responsive | Distribución correcta | Superada |

**Resultado:** 8 de 8 pruebas superadas. No se han detectado nuevos problemas. No se han guardado capturas adicionales específicas de estas pruebas.

### 4.6. Fase 5A - Confirmación del encargo

**Fecha de ejecución:** 13/12/2026.

**Archivo comprobado:** confirmacion.html.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P56 | Visual | Comprobar resumen y estado de ejemplo | Resumen y estado legibles | Resumen y estado correctos | Superada |
| F5A-P57 | Navegación | Pulsar Consultar encargos | Abrir encargos.html | Página correcta | Superada |
| F5A-P58 | Navegación | Pulsar Nuevo encargo | Abrir reserva.html | Página correcta | Superada |
| F5A-P59 | Navegación | Comprobar breadcrumb | Enlaces correctos | Enlaces correctos | Superada |
| F5A-P60 | Navegación | Enviar formulario con datos ficticios válidos | Abrir confirmacion.html | Página correcta | Superada |
| F5A-P61 | Responsive | Comprobar tarjeta y botones a 390 px | Adaptación sin desbordamiento | Distribución correcta | Superada |
| F5A-P62 | Responsive | Comprobar menú y footer en móvil | Adaptación correcta | Menú y footer correctos | Superada |
| F5A-P63 | Offline | Abrir confirmacion.html sin conexión | Recursos locales visibles | Página operativa | Superada |

**Resultado:** 8 de 8 pruebas superadas. El resumen es estático y no representa un encargo almacenado ni recupera los datos enviados por el formulario.

Se revisaron las vistas de escritorio y móvil. La incorporación de las capturas a docs/evidencias/ queda por confirmar.

### 4.7. Fase 5A - Navegación completa y revisión final

**Fecha de ejecución:** 13/12/2026.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5A-P64 | Navegación | Recorrer Inicio, Nuevo encargo, formulario, confirmación, listado, nuevo encargo e Inicio | Completar el recorrido sin enlaces rotos | Recorrido completo correcto | Superada |
| F5A-P65 | Responsive | Revisar las cuatro pantallas a 768 px | Adaptación a tablet | Adaptación correcta | Superada |
| F5A-P66 | Visual / usabilidad | Revisar legibilidad y contraste de textos, botones y estados | Elementos legibles | Revisión visual satisfactoria | Superada |
| F5A-P67 | Navegación | Comprobar enlaces sociales de las cuatro pantallas | Abrir redes sociales con conexión | Enlaces correctos | Superada |
| F5A-P68 | Offline | Abrir index.html directamente desde la carpeta | No necesitar servidor | Apertura correcta | Superada |
| F5A-P69 | Offline | Comprobar imágenes, fuentes, estilos y componentes sin Internet | Recursos locales operativos | Visualización correcta | Superada |

**Resultado:** 6 de 6 comprobaciones superadas. El recorrido completo se registra como una sola prueba agrupada para evitar duplicidades.

Se incorporaron enlaces de demostración a Instagram y Facebook y los ejemplos de estilo directo y externo del RA2.b. Se confirmó que la apariencia se mantiene. Los enlaces externos necesitan conexión, pero no son necesarios para visualizar el prototipo. La revisión de contraste fue visual, no una auditoría de accesibilidad.

### 4.8. Fase 5B - Calendario de disponibilidad

**Fecha de ejecución:** 13/12/2026.

**Archivos comprobados:** reserva.html, css/styles.css, js/datos-prueba.js, js/calendario.js y js/delegacion_eventos.js.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F5B-P01 | Funcional | Consultar enero y febrero y sus estados | Totales y estados según datos ficticios | 12 enero: 45; 13: 85; 14: 100; 15: 150 sin límite; febrero: 90 y 100. Estados correctos | Superada |
| F5B-P02 | Funcional | Comprobar febrero 2028 y 2027, agosto 2027 y mes inicial | 29 y 28 días; inicio martes, lunes y domingo respectivamente; mes actual al cargar | Distribución y número de días correctos | Superada |
| F5B-P03 | Navegación | Cambiar mes y año con selectores y flechas en ambos sentidos | Controles sincronizados y cambio de año correcto | Navegación correcta, incluido diciembre/enero | Superada |
| F5B-P04 | Validación | Pulsar días completos, pasados y cierres simulados | Impedir selección y mostrar motivo | Bloqueos y avisos correctos | Superada |
| F5B-P05 | Funcional | Seleccionar 12 y 13 de enero | Actualizar selección, fecha, consola y detalle | Selección y detalle correctos | Superada |
| F5B-P06 | Funcional | Consultar previsión por franjas y días sin encargos | Sumas correctas sin duplicar límites de franja | 12 enero: 45 primera franja; 13: 50 primera y 35 última; 15: 150 segunda; 18: cero | Superada |
| F5B-P07 | Funcional | Consultar 11 febrero con encargo cancelado | Excluir 100 unidades canceladas | Total cero | Superada |
| F5B-P08 | Validación | Cambiar fecha manualmente, borrar y cambiar de mes | Sincronizar selección y rechazar fechas bloqueadas | Sincronización y avisos correctos | Superada |
| F5B-P09 | Usabilidad | Pasar y retirar ratón en días disponibles, limitados, bloqueados y seleccionado; cambiar mes | Resaltar solo reservables no seleccionados | Hover correcto tras regenerar calendario | Superada |
| F5B-P10 | Regresión | Limpiar mensajes temporales de consola | Mantener mensaje de selección y funcionamiento | Consola sin mensajes temporales; selección operativa | Superada |
| F5B-P11 | Regresión | Cambiar producto y probar 14 enero con tarta y milhojas | Mostrar calendario solo para milhojas y no aplicar su límite a otros productos | Tarta admite fecha manual; milhojas bloqueadas; selección se limpia | Superada |
| F5B-P12 | Responsive | Comprobar 1440, 768 y 375 px | Controles, tabla, leyenda y selección utilizables | Adaptación correcta en los tres tamaños | Superada |
| F5B-P13 | Visual / regresión | Comprobar avisos y detalle vacíos | No mostrar cajas vacías | Cajas ocultas cuando no contienen información | Superada |

**Resultado:** 13 bloques de pruebas superados, agrupando las comprobaciones realizadas durante el desarrollo.

**Evidencias:**

- [Calendario](evidencias/F5B-calendario-01.png)
- [Disponibilidad](evidencias/F5B-disponibilidad-01.png)
- [Bloqueo](evidencias/F5B-bloqueo-01.png)
- [Responsive](evidencias/F5B-responsive-01.png)

La corrección del bloqueo entre productos (INC-08) se verificó en F5B-P11. Los cierres son simulados. Solo se calcula disponibilidad de milhojas individuales con datos ficticios; no se valida la cantidad solicitada contra el saldo ni se guardan encargos. La validación definitiva corresponde al servidor.

### 4.9. Fase 6 - Base de datos y conexión PDO

**Fecha de ejecución:** 23/12/2026.

**Archivos comprobados:** config/conexion.php y bd/reservas.sql.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F6-P01 | Integración | Revisar el diseñador y el SQL exportado | Cinco tablas, cinco claves primarias y cuatro claves foráneas correctas | Estructura correcta tras corregir la clave primaria de encargos | Superada |
| F6-P02 | Validación | Intentar insertar un encargo sin un usuario válido | Rechazar la inserción por integridad referencial | MariaDB devuelve el error 1452; la inserción se realiza después con un usuario válido | Superada |
| F6-P03 | Validación | Intentar insertar un producto con nombre duplicado | Rechazar el nombre duplicado | MariaDB devuelve el error 1062 | Superada |
| F6-P04 | Integración | Ejecutar la prueba temporal de conexión PDO y consultar productos | Conectar y mostrar los tres productos | Conexión correcta y tres productos visibles | Superada |
| F6-P05 | Integración | Consultar los encargos mediante INNER JOIN | Recuperar seis encargos con producto, variedad, cantidad y estado | Los seis registros coinciden con los datos previstos, incluido el cancelado | Superada |
| F6-P06 | Integración | Importar reservas.sql en una base de datos temporal vacía | Restaurar cinco tablas y 28 registros | Se recuperan las cinco tablas y los 28 registros; posteriormente se elimina la base temporal | Superada |

**Evidencias:**

- [Modelo de base de datos](evidencias/F6-modelo-bd-01.png)
- [Consulta de encargos de prueba](evidencias/F6-datos-prueba-01.png)
- [Importación de la base de datos](evidencias/F6-importacion-bd-01.png)

**Resultado:** 6 de 6 bloques de pruebas superados.

Se han creado tres usuarios de prueba con contraseñas generadas mediante password_hash(), tres productos, diez variedades, seis encargos y seis detalles. La comprobación de las contraseñas mediante password_verify() quedó pendiente en este bloque y se realizó posteriormente en F6-P14.

La clave primaria de encargos se corrigió tras revisar la primera exportación SQL. Los errores 1452 y 1062 confirman el funcionamiento de las restricciones comprobadas. La consulta de encargos incluye el registro cancelado; su exclusión de los totales de producción se comprobará al implementar la previsión real.

La conexión PDO y la importación inicial están comprobadas. En el momento de estas pruebas todavía no se había implementado el registro de encargos desde la aplicación, la autenticación, los permisos ni la validación real de disponibilidad.

### 4.10. Fase 6 - Migración a PHP

**Fecha de ejecución:** 23/12/2026.

**Archivos comprobados:** index.php y carpetas includes/ y vistas/.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F6-P07 | Integración | Incorporar cabecera, menú y pie comunes | Mostrar los elementos compartidos correctamente | Elementos comunes visibles | Superada |
| F6-P08 | Regresión | Migrar la página de inicio | Mantener diseño, carrusel y navegación | Funcionamiento correcto | Superada |
| F6-P09 | Regresión | Migrar el formulario de nuevo encargo | Mantener formulario y calendario | Funcionamiento correcto tras resolver el problema inicial de visualización | Superada |
| F6-P10 | Regresión | Migrar el listado de encargos | Mantener tabla, filtros visuales y estados | Diseño y navegación correctos | Superada |
| F6-P11 | Integración | Enviar formulario mediante POST | Acceder a la confirmación de ejemplo | Confirmación visible y enlaces correctos | Superada |
| F6-P12 | Regresión | Eliminar los HTML originales y recorrer la aplicación | Navegación sin dependencias de los HTML | Las cuatro vistas PHP funcionan correctamente | Superada |

**Resultado:** 6 de 6 bloques de pruebas superados.

La aplicación dispone de un controlador frontal y elementos comunes reutilizables. Se mantiene el diseño del prototipo anterior. El problema inicial de visualización del formulario quedó resuelto, sin confirmar su causa exacta.

Los encargos y la disponibilidad todavía utilizan datos ficticios. Al finalizar este bloque quedaba pendiente incorporar la autenticación, los permisos y las operaciones reales con la base de datos.

### 4.11. Fase 6 - Inicio y cierre de sesión

**Fecha de ejecución:** 25/12/2026.

**Archivos comprobados:** index.php, vistas/login.php, modelos/usuarios.php, controladores/sesiones.php e includes/menu.php.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F6-P13 | Visual / responsive / validación | Revisar el formulario de login, ocultación de contraseña y campos obligatorios | Diseño adaptable y rechazo del formulario vacío | Diseño correcto y validación HTML operativa | Superada |
| F6-P14 | Integración | Iniciar sesión con las cuentas de administrador, tienda y obrador | Verificar las contraseñas almacenadas y acceder a Inicio | Las tres cuentas acceden correctamente mediante PDO y password_verify() | Superada |
| F6-P15 | Validación | Introducir una contraseña incorrecta y un correo inexistente | Rechazar las credenciales y mostrar un mensaje de error | Se muestra el mensaje de error y no se inicia sesión | Superada |
| F6-P16 | Funcional | Comprobar el nombre y el rol en el menú con las tres cuentas | Mostrar los datos del usuario conectado | Nombre y rol correctos en las tres cuentas | Superada |
| F6-P17 | Funcional | Recargar y navegar entre páginas con sesión iniciada | Mantener la sesión | La sesión permanece activa durante la navegación | Superada |
| F6-P18 | Funcional | Cerrar sesión con las tres cuentas y recargar la página | Redirigir al login y eliminar los datos de sesión | Cierre correcto sin recuperar la sesión anterior | Superada |

**Resultado:** 6 de 6 bloques de pruebas superados, agrupando las comprobaciones del formulario y las 15 comprobaciones finales de autenticación.

Se utiliza una consulta preparada para buscar al usuario, password_verify() para verificar la contraseña y session_regenerate_id(true) al iniciar sesión. Se almacenan el identificador, el nombre y el rol en la sesión. La regeneración del identificador está implementada, pero no se ha comprobado por separado.

**Evidencia prevista:** docs/evidencias/F6-login-01.png (captura del usuario de tienda conectado; incorporación pendiente de confirmar).

Al finalizar este bloque quedaban pendientes el registro de usuarios (comprobado posteriormente en el apartado 4.12), la cookie funcional, la eliminación de la cookie de sesión al cerrar sesión, el refuerzo de la validación de entradas en el servidor y la protección de páginas y acciones según el rol. El inicio de sesión operativo no implica que los permisos estén implementados.

### 4.12. Fase 6 - Registro de usuarios

**Fecha de ejecución:** 25/12/2026.

**Archivos comprobados:** index.php, vistas/registro.php, vistas/login.php, modelos/usuarios.php y controladores/usuarios.php.

| ID | Tipo | Acción realizada | Resultado esperado | Resultado obtenido | Estado |
|---|---|---|---|---|---|
| F6-P19 | Visual / navegación | Revisar el formulario y los enlaces entre login y registro | Mostrar los cuatro campos y permitir la navegación | Formulario y enlaces correctos | Superada |
| F6-P20 | Integración | Registrar un usuario ficticio y consultar phpMyAdmin | Insertar el usuario mediante PDO y redirigir al login | Cuarto usuario registrado correctamente | Superada |
| F6-P21 | Integración | Revisar la contraseña, el rol y el estado del nuevo usuario | Almacenar un hash y asignar obrador y activo | Datos correctos en la tabla usuarios | Superada |
| F6-P22 | Validación | Probar correo duplicado, contraseñas distintas, contraseña corta, campos vacíos y nombre con espacios | Rechazar los datos incorrectos sin insertar usuarios adicionales | Validaciones correctas; se mantienen cuatro usuarios | Superada |
| F6-P23 | Funcional | Iniciar sesión con el nuevo usuario | Acceder y mostrar nombre y rol obrador | Inicio de sesión y menú correctos | Superada |

**Resultado:** 5 de 5 bloques de pruebas superados.

El registro utiliza consultas preparadas y password_hash(). El rol obrador se asigna desde el modelo, sin permitir elegirlo en el formulario. Se han incorporado validaciones HTML y PHP. Las pruebas se han realizado en el entorno local con datos ficticios.

**Evidencia prevista:** docs/evidencias/F6-registro-01.png (captura de la tabla usuarios; incorporación pendiente de confirmar).

El acceso al registro es provisional y todavía permite crear cuentas activas sin autorización. Quedan pendientes la restricción del registro, la protección de páginas y acciones, las cookies y el refuerzo de la autenticación. No se ha realizado una auditoría de seguridad ni pruebas específicas de manipulación de peticiones POST.

## 5. Gestión de errores

Cuando una prueba no alcance el resultado esperado, se registrará el problema en el documento registro-incidencias.md y, cuando corresponda, en GitHub Issues, indicando los pasos necesarios para reproducirlo.

Una vez aplicada la corrección, se repetirá la prueba y se actualizará su resultado en este documento.

Las capturas y evidencias se guardarán en la carpeta docs/evidencias/, utilizando nombres relacionados con las pruebas realizadas.

No se utilizarán datos personales de clientes reales en las pruebas ni en las evidencias publicadas.

## 6. Estado actual

**Última actualización:** 25/12/2026.

| Pantalla o bloque | Pruebas realizadas | Superadas | Fallidas |
|---|---|---|---|
| index.html | 7 | 7 | 0 |
| reserva.html | 15 | 15 | 0 |
| encargos.html (incluye 3 comprobaciones de corrección) | 25 | 25 | 0 |
| confirmacion.html | 8 | 8 | 0 |
| Regresión de index.html y reserva.html | 8 | 8 | 0 |
| Navegación completa y revisión final | 6 | 6 | 0 |
| Total Fase 5A | 69 | 69 | 0 |
| Fase 5B (bloques agrupados) | 13 | 13 | 0 |
| Fase 6 - Base de datos y conexión PDO | 6 | 6 | 0 |
| Fase 6 - Migración a PHP | 6 | 6 | 0 |
| Fase 6 - Inicio y cierre de sesión | 6 | 6 | 0 |
| Fase 6 - Registro de usuarios | 5 | 5 | 0 |
| **Total acumulado** | **105** | **105** | **0** |

La tabla recoge los resultados finales tras las correcciones, no el número de intentos fallidos durante el desarrollo. Las incidencias INC-06, INC-07 e INC-08 se documentan en registro-incidencias.md.

Se han completado las comprobaciones de interfaz de Fase 5A y los 13 bloques funcionales de Fase 5B.

En la Fase 6 se han completado veintitrés bloques de pruebas: seis de base de datos y conexión PDO, seis de migración a PHP, seis de inicio y cierre de sesión y cinco de registro de usuarios.

Los cinco casos de prueba funcionales generales permanecen pendientes de ejecución completa.

La Fase 5A fue entregada tras comprobar su ZIP descomprimido. Queda pendiente comprobar el ZIP definitivo de Fase 5B sin servidor y sin conexión.
