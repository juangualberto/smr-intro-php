### 4. Criterios de corrección y puntuación

La práctica se evaluará teniendo en cuenta el grado de consecución de los criterios del **RA4. Desarrolla páginas dinámicas en el lado del servidor utilizando PHP**, aplicados al proyecto final del Buscaminas, que parte de la versión anterior desarrollada en HTML, CSS y JavaScript .

La calificación no dependerá únicamente de que “funcione”, sino también de que el alumnado demuestre comprensión del flujo cliente-servidor, organización del código, uso correcto de PHP y tratamiento básico de datos y base de datos.



#### Tabla de criterios de corrección

| Código      | Qué se evaluará en esta práctica                                          | Descripción aplicada al proyecto                                                                                                                                                       | Ponderación |
| :---------- | :------------------------------------------------------------------------ | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :---------- |
| **RA4.CE1** | Comprende el funcionamiento de PHP como lenguaje de servidor              | Identifica correctamente la diferencia entre lo que ejecuta el navegador y lo que procesa el servidor. Configura y utiliza XAMPP de forma adecuada para ejecutar el proyecto en local. | **3 %**     |
| **RA4.CE2** | Emplea la sintaxis básica de PHP y usa variables y estructuras de control | Integra código PHP dentro de páginas web, reutiliza cabecera y pie mediante `include`, maneja variables y aplica estructuras básicas cuando sea necesario.                             | **4 %**     |
| **RA4.CE3** | Define y utiliza funciones propias y bibliotecas del lenguaje             | Usa funciones propias o funciones internas de PHP para organizar tareas, manipular datos o presentar información de forma más clara y mantenible.                                      | **4 %**     |
| **RA4.CE4** | Gestiona formularios y obtiene información mediante GET y POST            | Implementa correctamente la navegación entre páginas mediante parámetros y procesa formularios para enviar y recibir datos del jugador al guardar puntuaciones.                        | **4 %**     |
| **RA4.CE5** | Conecta con bases de datos y realiza operaciones básicas                  | Crea la base de datos, conecta con MySQL/MariaDB desde PHP, inserta puntuaciones y las muestra en una tabla HTML correctamente.                                                        | **5 %**     |



#### Desglose orientativo de la corrección

Para facilitar la evaluación, cada criterio se concretará del siguiente modo:

##### RA4.CE1. Comprensión del modelo cliente-servidor y preparación del entorno (3 %)

Se valorará que el alumno:

* Instale o configure correctamente XAMPP.
* Sepa arrancar y detener Apache y MySQL cuando sea necesario.
* Ubique el proyecto en la carpeta adecuada de `htdocs`.
* Comprenda que PHP se ejecuta en el servidor y que el navegador recibe únicamente el HTML generado.

Se considerará insuficiente si el alumno trabaja como si PHP se ejecutara en el cliente o si no logra poner en marcha el entorno de desarrollo.



##### RA4.CE2. Sintaxis PHP, variables, estructuras de control e includes (4 %)

Se valorará que el alumno:

* Convierta correctamente las páginas HTML a PHP.
* Separe el código común en `header.php` y `footer.php`.
* Utilice `include` o `require` correctamente.
* Mantenga una estructura coherente del documento generado.
* Use variables y estructuras básicas de PHP con corrección sintáctica.

Se penalizarán errores como:

* Etiquetas sin cerrar por una mala separación entre cabecera, contenido y pie.
* Inclusiones mal ubicadas.
* Código PHP mezclado sin orden o con errores de sintaxis.



##### RA4.CE3. Funciones y uso de bibliotecas del lenguaje (4 %)

Se valorará que el alumno:

* Cree alguna función útil para evitar repetir lógica.
* Use funciones integradas de PHP de forma correcta.
* Organice el código de forma más modular y legible.

Ejemplos válidos:

* Función para conectar con la base de datos.
* Función para escapar salida HTML.
* Función para formatear resultados o validar entradas sencillas.

No se trata de hacer una aplicación compleja, sino de demostrar que comprende para qué sirven las funciones en un entorno real.



##### RA4.CE4. Formularios y paso de parámetros GET/POST (4 %)

Se valorará que el alumno:

* Use correctamente parámetros `GET` para la navegación o dificultad.
* Use `POST` para enviar los datos del formulario de puntuación.
* Reciba los datos en PHP y los procese correctamente.
* Aplique una validación básica de los datos recibidos.

Se valorará especialmente que el alumno entienda cuándo conviene usar `GET` y cuándo `POST`.



##### RA4.CE5. Conexión con base de datos y operaciones básicas (5 %)

Se valorará que el alumno:

* Cree correctamente la base de datos y la tabla de puntuaciones.
* Establezca conexión desde PHP con MySQL/MariaDB.
* Inserte registros cuando el jugador gana.
* Consulte y muestre las puntuaciones almacenadas.
* Presente los resultados de forma ordenada en una tabla HTML.

Se tendrá en cuenta también que el alumno gestione de forma razonable los posibles errores básicos de conexión o inserción.



#### Aspectos generales que también se tendrán en cuenta

Además de los criterios anteriores, la valoración global de la práctica tendrá en cuenta:

* Orden y limpieza del proyecto.
* Coherencia entre carpetas, archivos y nombres.
* Respeto de la estructura pedida.
* Funcionamiento general de la aplicación.
* Claridad del código y facilidad de mantenimiento.


#### Qué se espera para una calificación alta

Para obtener una valoración alta, la práctica debe:

* Funcionar correctamente en local con XAMPP.
* Mantener la lógica del tablero en JavaScript.
* Convertir la navegación a páginas PHP independientes.
* Reutilizar cabecera y pie con includes.
* Guardar puntuaciones en la base de datos.
* Mostrar el ranking correctamente.
* Estar bien organizada y sin errores estructurales importantes.

