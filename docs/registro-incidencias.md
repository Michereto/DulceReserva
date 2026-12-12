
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

## 6. Estado actual

A fecha de 12/12/2026 se han registrado cinco incidencias durante el desarrollo de DulceReserva.

Todas las incidencias han sido solucionadas y comprobadas.

Durante la sesión del 12/12/2026 se ha desarrollado la pantalla reserva.html y se han realizado 15 pruebas de validación, navegación, adaptación responsive y funcionamiento offline.

Todas las pruebas se han superado correctamente, sin detectar nuevas incidencias.

Los ajustes visuales realizados en el formulario corresponden a la aplicación de la guía de estilos del proyecto.

No quedan incidencias abiertas en el registro.