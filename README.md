# Limit Image Upload Dimensions

Autor: Carlos Martínez Romero · https://carlosmr.com

Estado: borrador local 0.1.0, no publicado. Pruebas: 81 comprobaciones conjuntas en WordPress 7.2 / PHP 8.4.28. Plugin Check y revisión para WordPress.org pendientes. No publicado en el directorio.

Settings > General. Defaults to 4096 x 4096 pixels; zero makes that axis unlimited. Checks raster dimensions during standard uploads and sideloads. Does not resize images, limit file bytes, inspect SVG dimensions or change existing files. Unreadable non-images pass through for WordPress to validate normally.

[Catálogo y pruebas de la colección](https://github.com/neothegod1996/wordpress-plugins-portfolio/tree/main/new-plugins)

El ZIP de distribución solo debe incluir el PHP, readme.txt y languages/. Excluir README.md, instrucciones, Git y archivos de desarrollo.
