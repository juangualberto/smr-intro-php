# Presentación / Caso práctico

La empresa internacional **Poki Games**, especializada en juegos online y minijuegos HTML5, continúa con el desarrollo del proyecto del **Buscaminas web** que comenzaste en prácticas anteriores.

Tras completar los sprints anteriores utilizando **HTML, CSS y JavaScript** (como puedes ver en la solución modelo ), el equipo técnico ha detectado una limitación importante:

> **Las puntuaciones se almacenan únicamente en el navegador (localStorage), por lo que se pierden al cambiar de dispositivo o borrar datos.**

Para solucionar este problema, el equipo ha decidido dar un paso más profesional:

* Migrar el proyecto hacia una arquitectura con **procesamiento en el servidor utilizando PHP y base de datos MySQL**.


### Historia del caso

María, una nueva desarrolladora junior del equipo, recibe una breve formación inicial sobre:

* Cómo preparar un entorno de desarrollo con **XAMPP**
* Cómo funciona **PHP como lenguaje de servidor**
* Cómo integrar **formularios y bases de datos**

Su misión será adaptar el buscaminas ya desarrollado para que:

* Mantenga la lógica del juego en **JavaScript**
* Pase de ser una SPA (Single Page Application) a una **aplicación multipágina en PHP**
* Permita guardar las puntuaciones en una **base de datos MySQL**
* Funcione como los juegos clásicos de recreativas:

  * Al ganar → introduce tu nombre (nickname)
  * Se guarda:

    * Nombre
    * Tiempo
    * Puntuación
    * Dificultad


### Objetivo del sprint

En este último sprint del proyecto:

* El juego queda **completamente terminado**
* Se introduce el concepto de **aplicación web dinámica**
* Se da el primer paso hacia arquitecturas reales (base para MVC en el futuro)

### Qué vas a aprender (sin darte cuenta)

Durante esta práctica trabajarás conceptos clave del mundo profesional:

* Diferencia entre **cliente vs servidor**
* Uso de **includes en PHP** (reutilización de código)
* Procesamiento de formularios
* Persistencia de datos en base de datos
* Separación de responsabilidades (vista / lógica / datos)

### Importante (muy realista)

Este cambio implica algo curioso:

> Pasamos de una SPA moderna a una aplicación multipágina más “clásica”

Aunque pueda parecer un paso atrás, en realidad es:

* Un paso necesario para entender cómo funcionan las aplicaciones reales
* La base de frameworks como Laravel, Symfony o incluso CMS como WordPress

