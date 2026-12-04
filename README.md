# 📚 BookManager — Sistema de Gestión de Librería

CRUD en **PHP 8 orientado a objetos + PDO + MySQL**, con interfaz tipo dashboard en **Bootstrap 5**
(estilo SB Admin 2). Gestiona **Tiendas** (red de distribución) y **Títulos** (inventario de libros),
con el campo *Editorial* cargado dinámicamente desde la tabla `publicadores`.

🌐 **Demo en línea:** http://bookmanager-jorgedecastro.free.je

## Estructura

```
bookmanager/
├── assets/
│   ├── css/dashboard.css      Estilos del dashboard
│   └── js/dashboard.js        Sidebar responsive, buscador de tablas
├── config/
│   ├── app.php                Arranque: sesión, BASE_URL, includes
│   ├── database.php           Clase Database (conexión PDO, Singleton)
│   ├── credenciales.example.php  Plantilla de credenciales
│   └── credenciales.php       (lo creas tú, NO se sube a GitHub)
├── database/dblibreria.sql    Base de datos proporcionada por el maestro (11 tablas)
├── includes/
│   ├── header.php             <head>, sidebar y topbar
│   ├── footer.php             Cierre de HTML y scripts
│   └── helpers.php            e(), flash, CSRF, redirigir()
├── models/
│   ├── Tienda.php             CRUD + validaciones de tiendas
│   └── Titulo.php             CRUD + validaciones + getPublicadores()
├── views/
│   ├── tiendas/  index · crear · editar · eliminar · _form
│   └── titulos/  index · crear · editar · eliminar · _form
└── index.php                  Inicio del dashboard (estadísticas)
```

## 1. Ejecutar en local (XAMPP)

1. Copia la carpeta `bookmanager` a `C:\xampp\htdocs\`.
2. Inicia **Apache** y **MySQL** en el panel de XAMPP.
3. Abre <http://localhost/phpmyadmin>, crea la base `dblibreria`, selecciónala → **Importar** → `database/dblibreria.sql`.
4. Visita <http://localhost/bookmanager/>.

Sin `config/credenciales.php` se usa `localhost / dblibreria / root / (sin contraseña)`.

### Base de datos

Se usa la base `dblibreria` proporcionada por el maestro (autores, biografias, derechos, descuento,
detalle_venta, fotografias, publicadores, tiendas, titulo_autor, titulos, ventas). La aplicación trabaja con:

- `tiendas(id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)`
- `titulos(id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)`
- `publicadores(id_pub, nombre_pub, ciudad, estado)` → alimenta el `<select>` de editorial
- `ventas` y `detalle_venta` → solo se consultan para avisar, antes de eliminar, cuántas ventas tiene una tienda o un título

Las tablas son MyISAM (sin claves foráneas), por eso la confirmación de eliminar muestra ese aviso.

## 2. Publicar en InfinityFree

1. Regístrate en <https://infinityfree.net> → **Create Account** → elige un subdominio (ej. `bookmanager.rf.gd`).
2. Panel (VistaPanel) → **MySQL Databases** → crea la BD `dblibreria`.
   Anota *MySQL Host Name*, *Database Name*, *Username* y *Password* (el password está en
   "Account details" del panel de cliente).
3. Abre **phpMyAdmin** desde el panel → selecciona tu BD → **Importar** → sube `database/dblibreria.sql`
   (no contiene `CREATE DATABASE`, así que funciona tal cual; sus `DROP TABLE` reemplazan tablas anteriores).
4. En tu copia local crea `config/credenciales.php` a partir de `credenciales.example.php` con los datos remotos.
5. **Online File Manager** (o FileZilla con los datos FTP) → carpeta `htdocs` → sube el **contenido** de
   `bookmanager/` (assets, config, includes, models, views, index.php…). Borra el `index2.html` por defecto si existe.
6. Visita tu URL, entra a Tiendas y Títulos y crea un registro para comprobar la escritura remota.

## 3. Subir a GitHub

```powershell
cd bookmanager
git init
git add .
git commit -m "BookManager: CRUD de tiendas y títulos con PHP POO + PDO"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/bookmanager.git
git push -u origin main
```

`config/credenciales.php` está en `.gitignore`, así que tus contraseñas no se suben.

## Cumplimiento de la rúbrica

| Criterio | Cómo se cumple |
|---|---|
| Arquitectura POO | Clases `Database`, `Tienda`, `Titulo` con propiedades privadas, constructor que recibe `PDO`, getters, métodos CRUD y métodos privados `asignar()` / `parametros()`. |
| Seguridad PDO | **Todas** las consultas usan `prepare()` + parámetros nombrados; `ATTR_EMULATE_PREPARES=false`. Además: escape de salida (`e()`), token CSRF y borrado solo por POST. |
| CRUD | `getAll`, `getById`, `create`, `update`, `delete` en ambos modelos, con vistas index/crear/editar/eliminar. |
| UI/UX | Dashboard Bootstrap 5 con sidebar (Inicio, Tiendas, Títulos), tarjetas, tablas con buscador, formularios con errores en línea y mensajes flash. |
| Validaciones | Nombre de tienda obligatorio, precio/avance no negativos, editorial existente, fecha válida, longitudes máximas según el esquema, IDs únicos, términos de pago válidos. |
| Despliegue | `BASE_URL` automático y rutas con `__DIR__` → funciona igual en `localhost/bookmanager/` y en la raíz de InfinityFree. |
