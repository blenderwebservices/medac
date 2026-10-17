# Plan de Implementación: Galería de Monitor Clínico con Métricas Fluorescentes en Hero

## 1. Objetivo
Reemplazar el placeholder estático actual en la sección Hero (`welcome.blade.php` y `landingpage.html`) por un componente de galería interactiva con diseño de pantalla de monitor quirúrgico de alta tecnología (Medical HUD / Surgical Telemetry Monitor) con métricas fluorescentes dinámicas, utilizando las 6 imágenes disponibles en `/docs/img/`.

## 2. Recursos y Assets
Las 6 imágenes en `/docs/img/` representan procedimientos clínicos y estéticos de vanguardia:
1. `jafar-ahmed-E285pJbC4uE-unsplash.jpg`: Quirófano inteligente / Procedimiento quirúrgico.
2. `icons8-team-y2T5hT7pWx4-unsplash.jpg`: Biometría facial 3D / Perfilometría & Definición mandibular.
3. `karelys-ruiz-PqyzuzFiQfY-unsplash.jpg`: Micro-escultura dermo-estética / Phiacademy Protocol.
4. `karelys-ruiz-rYardnw9lno-unsplash.jpg`: Terapia fotónica & ozono / Estimulación de colágeno.
5. `kimia-kazemi-RbIcMsh0NSk-unsplash.jpg`: Peeling químico celular / Hidratación profunda.
6. `kimia-kazemi-Xxs9WvkUPLo-unsplash.jpg`: Biomateriales & Ácido hialurónico / Bio-lifting tisular.

Se copiaron a `public/docs/img/` para asegurar compatibilidad total tanto en el servidor web Laravel/Herd (`/docs/img/...`) como en archivos estáticos (`docs/img/...`).

## 3. Arquitectura del Componente Monitor
- **Chasis / Bisel de Monitor**:
  - Acabado grafito oscuro / obsidiana con biselado metálico y sombra ambiental.
  - Barra de estado superior: Luces LED fluorescentes parpadeantes (`REC ● LIVE`, `SYS: OK`, `SYNC: 99.8%`), identificación del sistema `MEDAC BIO-VISION™ // OR-MONITOR 01`, y código de tiempo en vivo.
- **Pantalla y Capa de Imagen**:
  - Efecto de pantalla de cristal curvado / HUD con retículas en esquinas (`┌  ┐`, `└  ┘`) en verde esmeralda y cian fluorescente.
  - Líneas de escaneo (scanlines) sutiles y haz de escaneo biométrico animado que recorre la pantalla.
  - Transiciones fluidas entre imágenes con zoom sutil (pan & scan) y crossfade.
- **Métricas Fluorescentes Superpuestas (HUD)**:
  - Onda ECG / electrocardiograma continuo en SVG animado fluorescente.
  - Métricas vitales en tiempo real: Frecuencia cardíaca (BPM con pulso animado), saturación de oxígeno (SpO2 99%), temperatura (36.6°C).
  - Telemetría biométrica de procedimiento: Ángulo nasolabial, simetría facial %, regeneración celular, micro-profundidad y barras de progreso fluorescentes.
  - Retícula de puntería biométrica y coordenadas de escaneo dinámicas.
- **Controles de la Galería**:
  - Botones tácticos `[◀ ANTERIOR]` y `[SIGUIENTE ▶]`.
  - Selector de canales interactivo (`CH-01` a `CH-06`) con miniaturas e indicadores de feed activo.
  - Barra de progreso fluorescente de auto-rotación con pausa en hover o clic manual.
  - Botón interactivo para activar/desactivar el haz de escáner biométrico.

## 4. Archivos a Modificar
- `resources/views/welcome.blade.php`: Vista principal del frontend servida por Laravel.
- `landingpage.html`: Archivo HTML estático correspondiente para mantener paridad completa.
- `docs/2026-10-17_00-01_walkthrough.md`: Reporte de entrega final al concluir.

## 5. Verificación y Pruebas
- Validación visual de la galería, imágenes, métricas fluorescentes, animaciones de ECG y escáner.
- Comprobación de la interacción de controles (cambio de canal, botones anterior/siguiente, pausa de auto-rotación).
- Verificación de responsividad en escritorio y móviles.
