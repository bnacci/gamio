# Historial de cambios de Gamio

[English](CHANGELOG.md) · [Português (Brasil)](CHANGELOG.pt-BR.md) · [Español](CHANGELOG.es.md) · [日本語](CHANGELOG.ja.md)

## [Sin publicar](https://github.com/bnacci/gamio/compare/v1.0.0...main)

Los cambios desde la v1.0.0 abarcan las pruebas, la CI y las guías de contribución. La API del paquete y el esquema de la base de datos siguen igual.

### Pruebas y CI

- Añadimos pruebas para las cantidades de XP justo por debajo, en el umbral y justo por encima de lo necesario para llegar al nivel 2. Las pruebas vuelven a cargar al usuario para comprobar el nivel, los XP restantes y los XP totales guardados.
- Añadimos pruebas para las subidas de varios niveles de una sola vez, la conservación del saldo de quienes no pueden recibir XP y la gestión del excedente de XP al alcanzar el nivel máximo.
- La CI ejecuta Pest con SQLite en PHP 8.4 y 8.5, valida los metadatos de Composer y comprueba la sintaxis de PHP. La configuración de PHPUnit define las pruebas unitarias y funcionales y hace que la ejecución falle si no se encuentran pruebas.
- Añadimos la validación de los flujos de GitHub Actions con `actionlint` y un archivo de reglas de protección para la rama `main`.

### Comunidad

- Añadimos una guía de contribución, un código de conducta, créditos para los colaboradores, formularios de incidencias y una lista de comprobación para las solicitudes de incorporación de cambios.

## [1.0.0](https://github.com/bnacci/gamio/releases/tag/v1.0.0) - 2025-09-29

### Añadido

- Incorporamos el trait `Leveable` para modelos de Laravel. Permite otorgar XP, consultar el progreso de nivel, definir quién puede recibir XP, gestionar monedas y reiniciar el progreso.
- Añadimos la posición de cada jugador, una tabla de clasificación e insignias por nivel. Usa `php artisan gamio:badge` para crear una insignia.
- Incluimos la configuración, las migraciones de base de datos y las vistas que se pueden publicar con `php artisan vendor:publish`.
