# CRUD con PHP y SQL Server en Docker

Este proyecto es un ejemplo de cómo se puede implementar una aplicación CRUD (Create, Read, Update, Delete) utilizando PHP y SQL Server, ejecutándolo en un entorno Docker y sin Docker.

## Estructura del Proyecto
<img width="1114" height="496" alt="image" src="https://github.com/user-attachments/assets/901688c6-85d8-48a2-839e-988c58de40f2" />
<img width="513" height="932" alt="image" src="https://github.com/user-attachments/assets/2435ff95-bd54-49ce-af09-e9cc0a8842b8" />


### Archivos Principales Docker
1. **Dockerfile**: Archivo que define la imagen Docker a usar.
2. **docker-compose.yml**: Archivo donde definimos los containers y donde ejecutaremos la base `init.sql`.
3. **index.php**: Archivo principal que controla la interfaz de usuario y las interacciones con el usuario.
4. **mostrardatos.php**: Archivo que obtiene y muestra los datos de la base de datos.
5. **insertar.php**: Archivo que inserta nuevos registros en la base de datos.
6. **actualizar.php**: Archivo que actualiza los registros existentes en la base de datos.
7. **eliminar.php**: Archivo que elimina registros de la base de datos.
8. **conexion.php**: Archivo que se encarga de la conexión a la base de datos.

### Archivos Principales Sin Docker
1. **index.php**: Archivo principal que controla la interfaz de usuario y las interacciones con el usuario.
2. **mostrardatos.php**: Archivo que obtiene y muestra los datos de la base de datos.
3. **insertar.php**: Archivo que inserta nuevos registros en la base de datos.
4. **actualizar.php**: Archivo que actualiza los registros existentes en la base de datos.
5. **eliminar.php**: Archivo que elimina registros de la base de datos.
6. **conexion.php**: Archivo que se encarga de la conexión a la base de datos.

### Configuración del Proyecto

#### Instalar Dependencias
- **Docker**: Asegúrate de tener Docker instalado en tu sistema.
- **SQL Server**: Asegúrate de tener SQL Server instalado y configurado.
- **PHP**: Asegúrate de tener PHP instalado en tu sistema.
- **PDO SQLSRV**: Asegúrate de instalar los dlls de PDO SQLSRV en C:/php.

#### Configuración de la Base de Datos
1. **Crea la Base de Datos y la Tabla**
   - Crea una base de datos llamada `crud_ajax` en tu servidor SQL Server.
   - Crea una tabla llamada `usuarios` con las siguientes columnas:
     ```sql
     IF DB_ID('bd_usuarios') IS NULL
     BEGIN
         CREATE DATABASE bd_usuarios;
     END
     GO

     USE [bd_usuarios]
     GO

     /****** Object:  Table [dbo].[usuarios]    Script Date: 19/08/2026 11:00:00 a. m. ******/
     SET ANSI_NULLS ON
     GO
     SET QUOTED_IDENTIFIER ON
     GO
     CREATE TABLE [dbo].[usuarios](
         [id_users] [int] IDENTITY(1,1) NOT NULL,
         [nombre] [nvarchar](100) NULL,
         [apellidos] [nvarchar](100) NULL,
         CONSTRAINT [PK_usuarios] PRIMARY KEY CLUSTERED 
     (
         [id_users] ASC
     )WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON, OPTIMIZE_FOR_SEQUENTIAL_KEY = OFF) ON [PRIMARY]
     ) ON [PRIMARY]
     GO

     /****** Object:  StoredProcedure [dbo].[InsertarUsuario]    Script Date: 19/08/2026 11:00:00 a. m. ******/
     SET ANSI_NULLS ON
     GO
     SET QUOTED_IDENTIFIER ON
     GO
     CREATE PROCEDURE [dbo].[InsertarUsuario] 
     @Nombre nvarchar(100),
     @Apellidos nvarchar(100)
     AS
     BEGIN
         INSERT INTO [dbo].[usuarios]
                    ([nombre]
                    ,[apellidos])
              VALUES
                    (@Nombre
                    ,@Apellidos)
     END
     GO

     /****** Object:  StoredProcedure [dbo].[EliminarUsuario]    Script Date: 19/08/2026 11:00:00 a. m. ******/
     SET ANSI_NULLS ON
     GO
     SET QUOTED_IDENTIFIER ON
     GO
     CREATE PROCEDURE [dbo].[EliminarUsuario] 
     @ID int
     AS
     BEGIN
         DELETE FROM [dbo].[usuarios]
          WHERE id_users = @ID
     END
     GO

     /****** Object:  StoredProcedure [dbo].[ObtenerUsuarios]    Script Date: 19/08/2026 11:00:00 a. m. ******/
     SET ANSI_NULLS ON
     GO
     SET QUOTED_IDENTIFIER ON
     GO
     CREATE PROCEDURE [dbo].[ObtenerUsuarios] 
     AS
     BEGIN
         SELECT id_users, nombre, apellidos FROM bd_usuarios.usuarios
     END
     GO

     /****** Object:  StoredProcedure [dbo].[ActualizarUsuario]    Script Date: 19/08/2026 11:00:00 a. m. ******/
     SET ANSI_NULLS ON
     GO
     SET QUOTED_IDENTIFIER ON
     GO
     CREATE PROCEDURE [dbo].[ActualizarUsuario] 
     @ID int,
     @Nombre nvarchar(100),
     @Apellidos nvarchar(100)
     AS
     BEGIN
         UPDATE [dbo].[usuarios]
            SET [nombre] = @Nombre
               ,[apellidos] = @Apellidos
          WHERE id_users = @ID
     END
     GO

     CREATE PROCEDURE [dbo].[ObtenerUsuariosLike]
     @Nombre nvarchar(100)
     AS
     BEGIN
         SELECT id_users, nombre, apellidos FROM usuarios WHERE nombre LIKE '%' + @Nombre + '%'
     END
     GO
     ```

#### Configuración de Conexión Sin Docker (conexion.php)
```php
<?php
$host = "ALBERTO";
//$port = "1433";
$database = "bd_usuarios";
$username = "sa";
$password = "1081";

try {
    // Utiliza el driver correcto para SQL Server
    $dsn = "sqlsrv:Server=$host;Database=$database;TrustServerCertificate=true";

    $conexion = new PDO($dsn, $username, $password);

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Conexión exitosa<br>";

    // Aquí puedes añadir más código para insertar datos si es necesario

} catch (PDOException $e) {
    // Añade más detalles al mensaje de error
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}
?>
```

#### Configuración de Conexión Con Docker (conexion.php)
```php
<?php
$host = "sqlserver"; 
$port = "1433";
$database = "bd_usuarios"; // Cambia por tu base de datos si creas una propia
$username = "sa";
$password = "Password1081!";

try {
    $conexion = new PDO("sqlsrv:Server=$host,$port;Database=$database;TrustServerCertificate=1", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
```
