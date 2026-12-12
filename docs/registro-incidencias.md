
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

Comprobación realizada el 11/12/2026:

Los iconos se muestran correctamente en color crema sobre el fondo chocolate, mejorando su visibilidad.

Se da por cerrada la incidencia.

### INC-04

**Fecha:** 11/12/2026.

**Descripción del problema:**

Al ejecutar el comando git push origin main, GitHub devolvió un error de autenticación que impedía subir los cambios al repositorio remoto.

El mensaje indicaba que el usuario o el token no eran válidos.

**Solución aplicada:**

Se comprobó que Git Credential Manager estaba instalado mediante el comando:

```powershell
git credential-manager --version
```

Posteriormente, se inició sesión mediante:

```powershell
git credential-manager github login
```

Una vez completada la autenticación en el navegador, se volvió a ejecutar:

```powershell
git push origin main
```

**Comprobación posterior:**

Los cambios se subieron correctamente al repositorio de GitHub. No se pudo determinar con certeza la causa inicial de las credenciales inválidas.

Se da por cerrada la incidencia.

### INC-05

**Fecha:** 11/12/2026.

**Descripción del problema:**

Durante la creación del carrusel de la página de inicio, la imagen de las milhojas no se mostraba en el navegador. En su lugar aparecía el texto alternativo de la imagen.

**Causa:**

En el código HTML se utilizaba la extensión .jpg, mientras que los archivos de imágenes tenían la extensión .jpeg.

**Solución aplicada:**

Se revisaron los nombres de los archivos de la carpeta img y se corrigieron las rutas de las imágenes en index.html.

Las rutas utilizadas son:

- img/milhojas.jpeg
- img/roscones.jpeg
- img/tartas.jpeg

**Comprobación posterior:**

Se actualizó el navegador y se comprobó que las tres imágenes se mostraban correctamente y que era posible cambiar entre ellas mediante los controles del carrusel.

**Evidencia del resultado:**

![Página de inicio con el carrusel funcionando](evidencias/F5A-inicio-escritorio.PNG)

Se da por cerrada la incidencia.

### INC-06

**Fecha:** 12/12/2026.

**Gravedad:** Baja.

**Descripción del problema:**

Durante las comprobaciones visuales de encargos.html, se detectó que algunos botones mostraban un color azul al pulsarlos, en lugar de mantener los colores definidos en la guía de estilos de DulceReserva.

**Causa probable:**

Los estilos personalizados no contemplaban todos los estados de los botones de Bootstrap, especialmente el estado active y los valores relacionados con el foco.

**Solución aplicada:**

Se modificó el archivo css/styles.css para personalizar las variables CSS de Bootstrap utilizadas por los botones principales y secundarios.

Entre las variables modificadas se encuentran:

- --bs-btn-active-color
- --bs-btn-active-bg
- --bs-btn-active-border-color
- --bs-btn-focus-shadow-rgb

Se mantuvieron los colores de la guía de estilos y la indicación visual del foco para la navegación mediante teclado.

No se modificó el archivo original de Bootstrap.

**Comprobación posterior:**

Se comprobó que los botones ya no mostraban el color azul al pulsarlos y que mantenían los colores correspondientes a sus diferentes estados.

También se realizaron pruebas de regresión en index.html y reserva.html para comprobar que la modificación de la hoja de estilos no afectaba negativamente a las pantallas anteriores.

Todas estas comprobaciones fueron superadas.

**Evidencia del resultado:**

![Listado de encargos con los estilos corregidos](evidencias/F5A-encargos-escritorio-02.PNG)

Los resultados de las comprobaciones se encuentran en registro-pruebas.md.

Se da por cerrada la incidencia.

### INC-07

**Fecha:** 12/12/2026.

**Gravedad:** Baja.

**Descripción del problema:**

Durante las pruebas responsive de encargos.html, se detectó que al pulsar sobre una fila de la tabla de encargos en la simulación de un dispositivo móvil, esta permanecía resaltada en color crema.

Este comportamiento podía generar confusión, al parecer que el encargo había quedado seleccionado.

**Causa probable:**

La clase table-hover de Bootstrap aplica un resaltado visual al pasar el ratón sobre las filas.

En dispositivos táctiles, el navegador puede mantener este estado después de pulsar sobre una fila.

**Solución aplicada:**

Se añadió al archivo css/styles.css la siguiente consulta de medios:

```css
/* Evitar el resaltado permanente de filas en dispositivos táctiles */

@media (hover: none) {
    .table-hover {
        --bs-table-hover-bg: transparent;
    }
}
```

Esta modificación elimina el color de resaltado en dispositivos sin capacidad de hover, manteniendo el comportamiento original en ordenadores.

**Comprobación posterior:**

Se realizaron las siguientes comprobaciones:

- Las filas no permanecen resaltadas al pulsarlas en la vista móvil.
- La tabla sigue permitiendo el desplazamiento horizontal.
- En ordenador se mantiene el resaltado de las filas al pasar el ratón.

Las tres comprobaciones fueron superadas.

**Evidencia del resultado:**

![Tabla de encargos en vista móvil](evidencias/F5A-encargos-responsive-02.PNG)

![Tabla desplazada horizontalmente](evidencias/F5A-encargos-responsive-03.PNG)

Los resultados de las comprobaciones se encuentran en registro-pruebas.md.

Se da por cerrada la incidencia.

## 6. Estado actual

**Última actualización:** 12/12/2026.

A fecha de 12/12/2026 se han registrado siete incidencias durante el desarrollo de DulceReserva.

| Gravedad | Registradas | Cerradas | Pendientes |
|---|---|---|---|
| Alta | 1 | 1 | 0 |
| Media | 3 | 3 | 0 |
| Baja | 3 | 3 | 0 |
| Total | 7 | 7 | 0 |

Durante la primera sesión del 12/12/2026 se desarrolló la pantalla reserva.html y se realizaron 15 pruebas de validación, navegación, adaptación responsive y funcionamiento offline.

Todas las pruebas se superaron correctamente, sin detectar nuevas incidencias durante dicha sesión.

Durante la segunda sesión del 12/12/2026 se desarrolló la pantalla encargos.html y se detectaron dos incidencias visuales relacionadas con los botones y el resaltado de las filas en dispositivos táctiles.

Ambas incidencias fueron corregidas y comprobadas.

También se realizaron pruebas de regresión en index.html y reserva.html, obteniendo resultados satisfactorios.

La dificultad inicial para desplazar horizontalmente la tabla en la simulación móvil se resolvió utilizando el desplazamiento táctil sobre su contenido. No fue necesario modificar el código, por lo que no se registra como una incidencia.

Todas las incidencias registradas han sido solucionadas y comprobadas.

No quedan incidencias abiertas en el registro.
