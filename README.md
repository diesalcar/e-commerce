# Plataforma E-Commerce GreenVolt

GreenVolt es una plataforma de comercio electrónico diseñada para la venta de productos de energía renovable, como paneles solares, inversores y baterías. Este proyecto incluye funcionalidades para la gestión de usuarios, inventario de productos, procesamiento de pedidos y un panel de administración para gestionar la tienda.

## Características

- **Autenticación de Usuarios**: Inicio de sesión, registro y gestión de sesiones.
- **Catálogo de Productos**: Visualización de productos con categorías, imágenes y detalles.
- **Carrito de Compras**: Agregar, eliminar y gestionar productos en el carrito.
- **Gestión de Pedidos**: Realizar pedidos y consultar el historial de compras.
- **Panel de Administración**: Gestión de inventario, usuarios y pedidos.
- **Diseño Responsivo**: Optimizado para dispositivos de escritorio y móviles.

## Tecnologías Utilizadas

- **Backend**: PHP con PDO para interacciones con la base de datos.
- **Frontend**: HTML, CSS, JavaScript.
- **Base de Datos**: MySQL.
- **Librerías**:
  - [Toastify.js](https://github.com/apvarun/toastify-js) para notificaciones.
  - [SweetAlert2](https://sweetalert2.github.io/) para modales y alertas.
  - [Bootstrap Icons](https://icons.getbootstrap.com/) para íconos.

## Instalación


1. **Configurar la Base de Datos**:
   - Importa el archivo `database.sql` en tu servidor MySQL.
   - Actualiza las credenciales de la base de datos en `backend/config/database.php`:
     ```php
     $host = 'localhost';
     $dbname = 'commerce';
     $user = 'tu_usuario_bd';
     $pass = 'tu_contraseña_bd';
     ```

2. **Configurar el Servidor**:
   - Coloca el proyecto en el directorio raíz de tu servidor web (por ejemplo, `c:\xampp\htdocs\commerce` para XAMPP).
   - Inicia los servicios de Apache y MySQL.

3. **Instalar Dependencias**:
   - No se requieren dependencias adicionales, ya que el proyecto utiliza librerías alojadas en CDNs.

4. **Usuario administrador**:
   - Correo: admin@gmail.com 
   - Contraseña: 12345 

## Uso

### Funcionalidades para Usuarios

1. **Explorar Productos**:
   - Visita la página principal para ver todos los productos disponibles.
   - Filtra productos por categoría utilizando la barra lateral.

2. **Carrito de Compras**:
   - Agrega productos al carrito.
   - Consulta el carrito y procede al pago.

3. **Autenticación de Usuarios**:
   - Registra una nueva cuenta o inicia sesión en una existente.
   - Gestiona tu sesión con las opciones de inicio/cierre de sesión.

4. **Realizar Pedidos**:
   - Asegúrate de haber iniciado sesión para realizar un pedido.
   - Consulta la confirmación del pedido después de finalizar la compra.

### Funcionalidades para Administradores

1. **Gestión de Inventario**:
   - Agrega, edita o elimina productos.
   - Sube imágenes de productos.

2. **Gestión de Usuarios**:
   - Consulta todos los usuarios registrados.
   - Agrega o elimina usuarios.

3. **Gestión de Pedidos**:
   - Consulta todos los pedidos realizados.
   - Elimina pedidos y restaura el stock de productos.

## Estructura de Archivos

```
commerce/
├── backend/
│   ├── config/                  # Configuración de la base de datos
│   │   └── database.php         # Archivo de conexión a la base de datos
│   ├── controllers/             # Controladores PHP para manejar solicitudes
│   │   ├── AdminInventoryController.php
│   │   ├── LoginController.php
│   │   ├── LogoutController.php
│   │   ├── OrderController.php
│   │   ├── ProductController.php
│   │   ├── RegisterController.php
│   │   └── UserController.php
│   ├── models/                  # Modelos PHP para interacciones con la base de datos
│   │   ├── Order.php
│   │   ├── Product.php
│   │   └── User.php
├── css/                         # Hojas de estilo
│   └── main.css
├── js/                          # Archivos JavaScript
│   ├── admin-inventario.js
│   ├── admin-pedidos.js
│   ├── admin-usuarios.js
│   ├── carrito.js
│   ├── main.js
│   ├── menu.js
│   └── session.js
├── images/                      # Imágenes de productos
├── index.html                   # Página principal
├── login.html                   # Página de inicio de sesión
├── register.html                # Página de registro
├── carrito.html                 # Página del carrito de compras
├── admin.php                    # Panel de administración
├── admin-inventario.php         # Gestión de inventario
├── admin-pedidos.php            # Gestión de pedidos
├── admin-usuarios.php           # Gestión de usuarios
└── README.md                    # Documentación del proyecto
```

### Explicación del Funcionamiento

1. **Frontend**:
   - Las páginas HTML están diseñadas para ser responsivas y fáciles de usar.
   - Los estilos están definidos en `css/main.css`.
   - Los scripts en `js/` manejan la interacción del usuario, como agregar productos al carrito, iniciar sesión y navegar por las categorías.

2. **Backend**:
   - Los controladores en `backend/controllers/` procesan las solicitudes HTTP y se comunican con los modelos.
   - Los modelos en `backend/models/` interactúan directamente con la base de datos para realizar operaciones CRUD.

3. **Base de Datos**:
   - La base de datos almacena información sobre usuarios, productos, pedidos y sus relaciones.

## Estructura de la Base de Datos

### Tabla `usuarios`
Almacena la información de los usuarios registrados.

| Campo          | Tipo         | Descripción                          |
|-----------------|--------------|--------------------------------------|
| `id`           | INT (PK)     | Identificador único del usuario.     |
| `nombre`       | VARCHAR(100) | Nombre del usuario.                  |
| `email`        | VARCHAR(100) | Correo electrónico del usuario.      |
| `password_hash`| VARCHAR(255) | Contraseña hasheada del usuario.     |
| `direccion`    | TEXT         | Dirección del usuario.               |
| `rol`          | ENUM         | Rol del usuario (`user`, `admin`).   |

### Tabla `productos`
Almacena los productos disponibles en la tienda.

| Campo       | Tipo         | Descripción                          |
|-------------|--------------|--------------------------------------|
| `id`        | INT (PK)     | Identificador único del producto.    |
| `nombre`    | VARCHAR(100) | Nombre del producto.                 |
| `descripcion`| TEXT        | Descripción del producto.            |
| `precio`    | DECIMAL(10,2)| Precio del producto.                 |
| `categoria` | VARCHAR(50)  | Categoría del producto.              |
| `imagen`    | VARCHAR(255) | Ruta de la imagen del producto.      |
| `stock`     | INT          | Cantidad disponible en inventario.   |

### Tabla `pedidos`
Almacena los pedidos realizados por los usuarios.

| Campo       | Tipo         | Descripción                          |
|-------------|--------------|--------------------------------------|
| `id`        | INT (PK)     | Identificador único del pedido.      |
| `usuario_id`| INT (FK)     | ID del usuario que realizó el pedido.|
| `total`     | DECIMAL(10,2)| Total del pedido.                    |
| `estado`    | ENUM         | Estado del pedido (`pendiente`, `completado`).|

### Tabla `pedido_productos`
Relaciona los productos con los pedidos.

| Campo         | Tipo         | Descripción                          |
|---------------|--------------|--------------------------------------|
| `pedido_id`   | INT (FK)     | ID del pedido.                       |
| `producto_id` | INT (FK)     | ID del producto.                     |
| `cantidad`    | INT          | Cantidad del producto en el pedido.  |
| `precio`      | DECIMAL(10,2)| Precio del producto en el pedido.    |


