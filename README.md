# Font & Icon Loader

Load a local font or Google Fonts and a pinned Font Awesome Free release.

[Carlos Martínez Romero](https://carlosmr.com) · GPL-2.0-or-later · WordPress 6.0+ · PHP 7.4+

## Uso

Ajustes → Fuentes e iconos. Para Google Fonts, indica por ejemplo Inter y 400,700. Para alojamiento local, indica también la URL de un WOFF2 propio. Font Awesome es independiente.

Instala el ZIP individual desde Plugins → Añadir plugin → Subir plugin. Para usar el código fuente, copia la carpeta del plugin en `wp-content/plugins/font-icon-loader/`. No requiere compilación. Prueba primero en una web aislada.

## Usage and limitations

Settings > Fonts and icons. Choose a family, weights and optional local WOFF2 URL (one static weight or a variable font). Apply to body or load only. Local files must be hosted on the home domain and properly licensed.

### External services

External requests are opt-in. Google Fonts requests fonts.googleapis.com and fonts.gstatic.com (https://policies.google.com/privacy and https://policies.google.com/terms). Font Awesome Free versions 5.15.4, 6.5.2 and 6.7.2 are served locally. Each assets directory includes the upstream license. Source: https://github.com/FortAwesome/Font-Awesome (matching version tags). CSS adjusted to use WOFF2 only. Visitors send their IP and browser metadata to enabled providers. Review consent and existing theme assets first.

## Distribución

La versión 1.0.0 contiene el plugin y catálogos de español. El dominio de traducción es **font-icon-loader**. El ZIP instalable debe tener una única carpeta raíz con ese nombre y excluir los archivos de desarrollo de .distignore. Conserva los archivos de licencia y las traducciones. Consulta [readme.txt](readme.txt) para los requisitos y el historial.

## Verificación

Comprueba activación y desactivación por separado, acceso con perfiles diferentes, traducciones y comportamiento con el tema activo. Repite Plugin Check con cada versión. No utilices datos reales para los ejemplos.
