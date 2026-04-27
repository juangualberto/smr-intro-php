### 7. Indicaciones de entrega

La entrega de esta práctica deberá realizarse a través del aula virtual, respetando la estructura y requisitos que se indican a continuación.


#### Qué debe entregar el alumnado

Cada alumno o alumna deberá entregar un único archivo comprimido en formato `.zip` con todo el proyecto completo.

El archivo deberá contener, como mínimo:

* los archivos PHP de la aplicación
* la carpeta `includes`
* la carpeta `css`
* la carpeta `js`
* cualquier archivo adicional necesario para el funcionamiento del proyecto
* un archivo de base de datos exportado en formato `.sql`

> No es necesario hacer guión de prácticas. Sólo se pide el código fuente.

#### Estructura mínima esperada en la entrega

La estructura del proyecto entregado deberá ser clara y ordenada. Como referencia, se espera una organización similar a esta:

```text
buscaminas/
  index.php
  partida.php
  puntuaciones.php
  ayuda.php
  licencia.php
  guardar_puntuacion.php
  includes/
    header.php
    footer.php
  css/
    estilos.css
  js/
    board.js
    main.js
  sql/
    buscaminas.sql
```

Se podrán añadir más archivos si son necesarios, pero no se aceptarán entregas desordenadas o con archivos irrelevantes.


#### Nombre del archivo comprimido

El archivo `.zip` deberá nombrarse siguiendo este formato:

```text
apellido1_apellido2_nombre_practica5.zip
```

Ejemplo:

```text
garcia_lopez_maria_practica5.zip
```


#### Contenido obligatorio de la entrega

La entrega deberá incluir obligatoriamente:

1. El proyecto funcional en PHP.
2. La base de datos exportada en un archivo `.sql`.
3. Un breve archivo `README.txt` o `README.md` con:

   * nombre y apellidos del alumno o alumna
   * descripción breve del proyecto
   * instrucciones de instalación
   * credenciales usadas en local, si procede
   * observaciones que considere oportunas


#### Qué debe poder hacer el profesor al corregir

La entrega debe permitir que el profesor pueda:

* descomprimir el proyecto
* copiarlo en `htdocs`
* importar la base de datos
* arrancar Apache y MySQL
* ejecutar la aplicación en el navegador
* jugar una partida
* guardar una puntuación
* consultar la tabla de puntuaciones

Si esto no es posible, la práctica se considerará incompleta aunque parte del código esté presente.


#### Requisitos técnicos de la entrega

La práctica deberá cumplir estos requisitos mínimos:

* funcionar en entorno local con XAMPP
* no depender de rutas absolutas del equipo del alumno
* no requerir software adicional no indicado
* mantener una estructura clara de archivos y carpetas
* no incluir dependencias innecesarias


#### Capturas recomendadas

Aunque no sustituyen al funcionamiento real del proyecto, se recomienda incluir en el `README` o en una carpeta `docs/` algunas capturas de pantalla de:

* la página de inicio
* una partida en curso
* el formulario de guardado de puntuación
* la tabla de puntuaciones
* la base de datos en phpMyAdmin

Estas capturas pueden ayudar a contextualizar la entrega, pero no serán suficientes si la aplicación no funciona.


#### Aspectos que pueden penalizar la entrega

Podrán penalizarse situaciones como las siguientes:

* proyecto que no arranca en XAMPP
* errores de sintaxis en PHP
* includes mal estructurados
* base de datos no incluida
* formulario que no guarda datos
* puntuaciones que no se muestran
* archivos desordenados o mal nombrados
* ausencia de instrucciones mínimas para poner el proyecto en marcha


#### Fecha y forma de entrega

La práctica deberá entregarse dentro del plazo establecido en la tarea del aula virtual. No se admitirán entregas por correo electrónico salvo indicación expresa del profesorado.

Es responsabilidad del alumnado comprobar antes de entregar que:

* el archivo `.zip` se abre correctamente
* contiene todos los archivos necesarios
* la aplicación funciona realmente en local


#### Recomendación final antes de subir la tarea

Antes de comprimir y entregar:

1. prueba el proyecto desde cero
2. comprueba que la base de datos se puede importar
3. verifica que las rutas funcionan
4. revisa que no falte ningún archivo
5. asegúrate de que el profesor podrá ejecutarlo sin tener que adivinar nada

