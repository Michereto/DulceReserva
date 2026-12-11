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
Los iconos se muestran correctamente en color crema
sobre el fondo chocolate, mejorando su visibilidad.
Se da por cerrada la incidencia.