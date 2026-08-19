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
    SELECT id_users, nombre, apellidos FROM bd_usuarios..usuarios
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
