# Registro de incidencias - DulceReserva

## 1. Objetivo

Registrar los problemas encontrados durante el desarrollo del proyecto, las soluciones aplicadas y las comprobaciones realizadas.

## 2. Clasificación de incidencias

- **Alta:** impide continuar con el desarrollo o utilizar una funcionalidad principal.
- **Media:** afecta al funcionamiento o al diseño, pero permite continuar con otras tareas.
- **Baja:** afecta a detalles visuales o aspectos secundarios.

## 3. Estados

- **Abierta:** incidencia detectada.
- **En resolución:** se está trabajando en su solución.
- **Pendiente de comprobación:** se ha aplicado una solución, pero falta verificarla.
- **Cerrada:** se ha comprobado que el problema está resuelto.

## 4. Registro de incidencias

| ID | Fecha | Descripción | Gravedad | Solución aplicada | Estado |
|---|---|---|---|---|---|
| INC-01 | 10/12/2026 | Error al clonar el repositorio debido al nombre del archivo cronograma.md. | Alta | Renombrar el archivo en GitHub y sincronizar el repositorio local. | Cerrada |
| INC-02 | 10/12/2026 | No se aplicaban los estilos personalizados en index.html. | Media | Revisar el enlace CSS, guardar los archivos y actualizar el navegador. | Cerrada |
| INC-03 | 11/12/2026 | Bajo contraste de los iconos de redes sociales en el pie de página. | Baja | Cambiar el color de los iconos SVG al color crema de la guía de estilos. | Cerrada |
| INC-04 | 11/12/2026 | Error de autenticación al intentar subir los cambios a GitHub mediante git push. | Media | Iniciar sesión mediante Git Credential Manager y repetir el comando git push. | Cerrada |
| INC-05 | 11/12/2026 | Las imágenes del carrusel no se cargaban correctamente debido a una diferencia entre la extensión indicada en el HTML y la de los archivos. | Media | Corregir las rutas de las imágenes utilizando la extensión .jpeg. | Cerrada |
| INC-06 | 12/12/2026 | Algunos botones mostraban el color azul de Bootstrap al pulsarlos. | Baja | Personalizar las variables CSS de Bootstrap relacionadas con los estados de los botones. | Cerrada |
| INC-07 | 12/12/2026 | Las filas de la tabla de encargos permanecían resaltadas al pulsarlas en dispositivos táctiles. | Baja | Desactivar el color de resaltado mediante una consulta de medios CSS para dispositivos sin hover. | Cerrada |
| INC-08 | 13/12/2026 | El límite de milhojas bloqueaba fechas para otros productos. | Media | Mostrar el calendario y aplicar su validación únicamente al seleccionar milhojas individuales. | Cerrada |

| INC-09 | 23/12/2026 | Configuración incorrecta de la clave primaria de encargos y restricción de unicidad no deseada en telefono. | Media | Establecer id_encargo como clave primaria autoincremental y retirar la unicidad de telefono. | Cerrada |

## 5. Comprobaciones y evidencias

### INC-01

Se ejecutó git status y se comprobó que el repositorio local estaba actualizado y sin cambios pendientes.

### INC-02

Se comprobó en el navegador que el fondo, los colores y las tipografías se mostraban correctamente. No se pudo determinar con certeza la causa inicial del problema.

### INC-03

**Antes de la corrección:**

![Iconos antes de la corrección](evidencias/INC-03-antes.PNG)

**Después de la corrección:**

![Iconos después de la corrección](evidencias/INC-03-despues.PNG)

Comprobación realizada el 11/12/2026: los iconos se muestran correctamente en color crema sobre el fondo chocolate, mejorando su visibilidad. Se da por cerrada la incidencia.

### INC-04

**Fecha:** 11/12/2026.

**Descripción del problema:** Al ejecutar git push origin main, GitHub devolvió un error de autenticación. El mensaje indicaba que el usuario o el token no eran válidos.

**Solución aplicada:** Se comprobó Git Credential Manager y se inició sesión:

```powershell
git credential-manager --version
git credential-manager github login
git push origin main
```

**Comprobación posterior:** Los cambios se subieron correctamente. No se pudo determinar con certeza la causa inicial de las credenciales inválidas. Se da por cerrada la incidencia.

### INC-05

**Fecha:** 11/12/2026.

**Descripción y causa:** La imagen de las milhojas no se mostraba y aparecía su texto alternativo. El HTML utilizaba .jpg mientras los archivos tenían extensión .jpeg.

**Solución aplicada:** Se corrigieron las rutas en index.html: img/milhojas.jpeg, img/roscones.jpeg e img/tartas.jpeg.

**Comprobación posterior:** Las tres imágenes se mostraban correctamente y los controles del carrusel funcionaban.

![Página de inicio con el carrusel funcionando](evidencias/F5A-inicio-escritorio.PNG)

Se da por cerrada la incidencia.

### INC-06

**Fecha:** 12/12/2026. **Gravedad:** Baja.

**Descripción:** Algunos botones de encargos.html mostraban azul al pulsarlos.

**Causa probable:** Los estilos personalizados no contemplaban todos los estados de Bootstrap, especialmente active y foco.

**Solución aplicada:** Se personalizaron en css/styles.css las variables --bs-btn-active-color, --bs-btn-active-bg, --bs-btn-active-border-color y --bs-btn-focus-shadow-rgb. Se mantuvo el foco visible y no se modificó Bootstrap original.

**Comprobación posterior:** Los botones mantuvieron sus colores y las pruebas de regresión de index.html y reserva.html fueron superadas.

![Listado de encargos con los estilos corregidos](evidencias/F5A-encargos-escritorio-02.PNG)

Resultados en registro-pruebas.md. Se da por cerrada la incidencia.

### INC-07

**Fecha:** 12/12/2026. **Gravedad:** Baja.

**Descripción:** Al pulsar una fila de encargos.html en la simulación móvil, permanecía resaltada en crema, dando apariencia de selección.

**Causa probable:** El navegador mantenía el estado de resaltado de table-hover tras una pulsación táctil.

**Solución aplicada:** Se añadió a css/styles.css:

```css
/* Evitar el resaltado permanente de filas en dispositivos táctiles */
@media (hover: none) {
    .table-hover {
        --bs-table-hover-bg: transparent;
    }
}
```

**Comprobación posterior:** Las filas no permanecen resaltadas en móvil, se mantiene el desplazamiento horizontal y el hover funciona en ordenador. Las tres comprobaciones fueron superadas.

![Tabla de encargos en vista móvil](evidencias/F5A-encargos-responsive-02.PNG)

![Tabla desplazada horizontalmente](evidencias/F5A-encargos-responsive-03.PNG)

Resultados en registro-pruebas.md. Se da por cerrada la incidencia.

### INC-08

**Fecha:** 13/12/2026. **Gravedad:** Media.

**Descripción:** El 14 de enero de 2027, completo para milhojas individuales, también impedía seleccionar la fecha para tartas y roscones.

**Causa:** La validación manual de la fecha aplicaba las reglas de milhojas sin comprobar el producto seleccionado.

**Solución aplicada:** Se modificaron reserva.html y js/delegacion_eventos.js para mostrar el calendario únicamente al seleccionar milhojas individuales, informar de que la disponibilidad de otros productos queda pendiente y limitar la validación del calendario a las milhojas. Al cambiar de producto se limpia la fecha anterior.

**Comprobación posterior:** Se confirmaron las nueve comprobaciones por producto: aviso inicial, aparición del calendario, bloqueo del día completo para milhojas, ocultación para tartas, aceptación manual del 14 de enero para tartas, aviso para roscones, recuperación del calendario al volver a milhojas, limpieza de fecha y ausencia de errores en consola. Registro F5B-P11.

[Evidencia del bloqueo de milhojas](evidencias/F5B-bloqueo-01.png).

Se da por cerrada la incidencia. La disponibilidad específica de otros productos y la validación en servidor siguen pendientes.

### INC-09

**Fecha:** 23/12/2026. **Gravedad:** Media.

**Descripción:** Durante la revisión de la tabla encargos se detectó una configuración incorrecta de la clave primaria y una restricción de unicidad en telefono, que no debe ser único porque un cliente puede realizar varios encargos.

**Solución aplicada:** Se corrigió la estructura desde phpMyAdmin, dejando id_encargo como clave primaria con AUTO_INCREMENT y eliminando la restricción UNIQUE de telefono.

**Comprobación posterior:** Se revisó la estructura corregida y se insertaron seis encargos con sus detalles. La consulta INNER JOIN recuperó los seis registros correctamente. También se exportó e importó el SQL en una base de datos temporal, recuperando las cinco tablas y los 28 registros. La inserción de varios encargos con el mismo teléfono queda pendiente de una prueba específica.

Resultados en registro-pruebas.md. Se da por cerrada la incidencia de configuración. Permanece un índice redundante sobre id_encargo, que no impide continuar.

## 6. Estado actual

**Última actualización:** 23/12/2026.

| Gravedad | Registradas | Cerradas | Pendientes |
|---|---|---|---|
| Alta | 1 | 1 | 0 |
| Media | 5 | 5 | 0 |
| Baja | 3 | 3 | 0 |
| Total | 9 | 9 | 0 |

Durante la primera sesión del 12/12/2026 se desarrolló reserva.html y se superaron 15 pruebas sin nuevas incidencias. En la segunda sesión se desarrolló encargos.html y se corrigieron INC-06 e INC-07, con pruebas de regresión satisfactorias. La dificultad inicial para desplazar la tabla en móvil se resolvió mediante desplazamiento táctil, sin modificar código.

Durante la Fase 5B del 13/12/2026 se corrigió y comprobó INC-08.

Durante la Fase 6 del 23/12/2026 se corrigió INC-09. Los errores de inserción #1062 (producto duplicado) y #1452 (usuario no válido) se resolvieron utilizando los datos correctos y se registraron como comprobaciones de las restricciones de la base de datos. No quedan incidencias abiertas en el registro.
