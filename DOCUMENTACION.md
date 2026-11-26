# BookManager — Documentación del Proyecto Final

**Estudiante:** _[Tu nombre]_  
**Curso:** _[Nombre del curso]_  
**Fecha:** _[dd/mm/aaaa]_

**URL pública:** http://bookmanager-jorgedecastro.free.je  
**Repositorio GitHub:** _https://github.com/[usuario]/bookmanager_

---

## 1. Despliegue en InfinityFree

> Inserta aquí las capturas (exporta este documento a PDF al final):

1. **Cuenta / sitio creado** — captura del panel de cliente con el dominio.
2. **MySQL Databases** — captura con la base de datos creada (puedes tapar la contraseña).
3. **phpMyAdmin** — captura de las tablas `publicadores`, `tiendas` y `titulos` importadas.
4. **File Manager** — captura de `htdocs` con las carpetas del proyecto.
5. **Sitio funcionando** — capturas del Inicio, listado de Tiendas y de Títulos en la URL pública.

## 2. Arquitectura POO

La aplicación separa responsabilidades en tres capas:

- **Conexión (`config/database.php`)** — La clase `Database` guarda host, nombre de BD, usuario y
  contraseña en **propiedades privadas** y expone `getConnection()`, que crea una única instancia de
  `PDO` por petición (patrón *Singleton*) con modo de errores por excepción y sentencias preparadas
  reales. Las credenciales se leen de `credenciales.php`, que no se versiona en Git.

- **Modelos (`models/Tienda.php`, `models/Titulo.php`)** — Cada clase representa una tabla.
  Sus atributos (`$id_tienda`, `$nombre_tienda`, `$precio`, …) son **privados** y solo se acceden
  mediante getters, aplicando **encapsulamiento**. El **constructor** recibe la conexión PDO
  (inyección de dependencias). Los métodos públicos `getAll()`, `getById()`, `create()`,
  `update()` y `delete()` implementan el CRUD; `validar()` concentra las reglas de negocio
  (precio no negativo, nombre obligatorio, editorial existente…). Los métodos privados
  `asignar()` y `parametros()` ocultan cómo se mapean los datos a la consulta.
  `Titulo::getPublicadores()` resuelve la relación con la tabla `publicadores` para el `<select>`.

- **Vistas / controladores (`views/…`)** — Cada página instancia el modelo, procesa el `POST`,
  llama al método correspondiente y redirige con `header("Location: index.php")`. La presentación
  comparte `includes/header.php` y `includes/footer.php` (plantilla Bootstrap 5 con sidebar).

**Seguridad:** todas las consultas usan `prepare()` con parámetros (`:id`, `:nombre`…), nunca
concatenación de variables; la salida HTML se escapa con `htmlspecialchars`; los formularios llevan
token CSRF y la eliminación solo se ejecuta por `POST` tras una pantalla de confirmación.

## 3. Conclusión

_[2–3 líneas sobre lo aprendido y las dificultades del despliegue.]_
