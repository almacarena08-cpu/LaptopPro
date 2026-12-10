# NEXORA — tienda dinámica para XAMPP

Tienda de tecnología de demostración en PHP 8 y MySQL/MariaDB. El catálogo, las cuentas, las direcciones, el inventario y los pedidos se guardan en la base de datos. No requiere npm ni paquetes de terceros.

## Prepararla en XAMPP

1. Copiá la carpeta `nexora` completa a `C:\xampp\htdocs\nexora`.
2. Abrí XAMPP Control Panel e iniciá **Apache** y **MySQL**.
3. En `http://localhost/phpmyadmin/`, importá `database/nexora.sql`. Si ya usabas una versión anterior, hacé una copia de la base primero y luego importá este archivo: crea las tablas nuevas sin borrar productos ni cuentas existentes.
4. Si estás actualizando una base anterior, ejecutá esta revisión desde una consola de Windows para agregar el inventario, la lista de deseos y el acceso de Google sin borrar datos existentes:

   ```powershell
   C:\xampp\php\php.exe C:\xampp\htdocs\nexora\database\migrate.php
   ```

5. Cargá los productos de ejemplo desde una consola:

   ```powershell
   C:\xampp\php\php.exe C:\xampp\htdocs\nexora\database\seed.php
   ```

6. Abrí `http://localhost/nexora/`.

El usuario y contraseña de MySQL están en `config/database.php`. La configuración inicial usa el valor predeterminado de XAMPP: usuario `root` y contraseña vacía. Si tu instalación usa otra contraseña, actualizá ese archivo.

## Acceso con Google

1. En Google Cloud Console, creá credenciales OAuth 2.0 de tipo **Aplicación web** y configurá la pantalla de consentimiento.
2. Agregá esta URI autorizada de redirección: `http://localhost/nexora/cuenta/google.php`.
3. En `C:\xampp\apache\conf\httpd.conf`, definí las variables siguientes con los valores de tus credenciales y reiniciá Apache. No guardes el secreto en el repositorio:

   ```apache
   SetEnv GOOGLE_OAUTH_CLIENT_ID "tu-client-id"
   SetEnv GOOGLE_OAUTH_CLIENT_SECRET "tu-client-secret"
   SetEnv GOOGLE_OAUTH_REDIRECT_URI "http://localhost/nexora/cuenta/google.php"
   ```

4. Ejecutá la migración del paso 4 de instalación para agregar el identificador de Google a las cuentas existentes.

El botón se muestra en el acceso. Las cuentas nuevas se crean con el correo verificado de Google; si ese correo ya existe, se vincula la identidad a esa cuenta.

## Funciones conectadas a MySQL

- Inicio, categorías, catálogo, búsqueda, filtros combinables, ordenamiento y paginación consultan productos en la base.
- Cada ficha usa un slug limpio (`/producto/<slug>/`) y carga precio, galería y especificaciones desde MySQL.
- El carrito mantiene cantidades en una sesión PHP y vuelve a consultar precios actuales en la base.
- La lista de deseos guarda los productos marcados con el corazón en MySQL para cuentas registradas y en la sesión para visitantes; al ingresar se combinan ambas listas.
- Registro, inicio de sesión con usuario o correo o Google, cierre de sesión y eliminación de cuenta.
- Contraseñas protegidas con el hash de PHP; los formularios usan token CSRF.
- Libreta de direcciones con nombre de quien recibe, teléfono, calle, número, piso/departamento, barrio, ciudad, provincia, código postal e indicaciones. Las direcciones archivadas quedan en el historial.
- Checkout con direcciones guardadas, selección de método de pago, resumen del total y guardado de pedidos e ítems.
- El checkout valida el stock dentro de una transacción y descuenta las unidades al guardar un pedido.
- Historial y detalle de pedidos asociados a la cuenta; al eliminarla se eliminan también sus direcciones e historial.
- El formulario de contacto guarda mensajes en `contact_messages`.
- El formulario del newsletter guarda suscripciones con consentimiento en `newsletter_subscribers`.
- `sitemap.xml` lista las fichas activas del catálogo; `robots.txt` apunta al sitemap.

## Estructura

- `database/nexora.sql`: base, tablas y categorías.
- `database/seed.php`: importa los productos de `content/products.json`.
- `config/app.php`: nombre, ruta local y URL base del sitio.
- `config/database.php`: conexión PDO para MySQL.
- `app/DAO/`: acceso a categorías, productos, usuarios, direcciones, lista de deseos, pedidos, contacto y newsletter mediante PDO.
- `app/Services/CheckoutService.php`: reglas y transacción de checkout; coordina los DAO para guardar pedido, detalles, dirección e inventario.
- `app/Database/Connection.php`: conexión PDO compartida por las páginas, el importador y la migración local.
- `app/autoload.php`: carga automática de clases de la aplicación.
- `includes/`: sesión, protección CSRF, helpers de presentación y piezas compartidas.
- `assets/css/site.css`: identidad visual y diseño responsive.
- `assets/js/site.js` y `assets/js/product.js`: navegación móvil y galería.

## Organización del código

Las páginas conservan su presentación y llaman a funciones o servicios de la aplicación. Las consultas preparadas y escrituras viven en clases DAO bajo `app/DAO/`; `CheckoutService` coordina las operaciones que deben guardarse juntas en una transacción. La conexión PDO existente se comparte con los DAO para evitar abrir conexiones repetidas durante una petición.

## Alcance del pago

El registro, el inventario, las direcciones y los pedidos funcionan en la base local. Los métodos Mercado Pago, transferencia y pago al recibir son opciones de demostración: se guarda la preferencia en el pedido, pero no se cobra ni se piden tarjetas, claves o códigos bancarios. Para cobrar de verdad hay que integrar una pasarela oficial en un entorno preparado para producción.

NEXORA, los productos, los precios y los datos de contacto son ficticios. Mientras lo probás, usá datos de cuenta y direcciones inventados. Las cuentas, direcciones, pedidos, mensajes y suscripciones quedan guardados en el MySQL local de XAMPP.

Para alojarla en otro dominio o carpeta, actualizá `base_path` y `base_url` en `config/app.php`, junto con `RewriteBase` en `.htaccess`. Los recursos visuales usan fotografías de Unsplash y tipografías de Google Fonts.
