<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>CRUD Tabla</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    /* Mostrar y ocultar id */
    .mostrar {
      display: none;
    }
  </style>
</head>

<body>

  <div class="container mt-4">

    <h1 class="mb-4">CRUD Tabla</h1>

    <button id="add" type="button" class="btn btn-primary m-3">Agregar</button>

    <form id="searchForm">
      <div class="input-group m-3">
        <input type="text" class="form-control" placeholder="Buscar por nombre" id="searchInput" name="nombre">
        <button class="btn btn-primary ms-3" type="button" id="searchButton">Buscar</button>
      </div>
    </form>
    <div id="result"></div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <!-- HEADER -->
          <div class="modal-header">
            <h5 class="modal-title" id="editModalLabel">Editar Registro</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <!-- BODY -->
          <div class="modal-body">
            <div class="mb-3">
              <div class="mostrar_id mostrar">
                <label for="modal_id" class="form-label">ID</label>
                <input type="text" id="modal_id" class="form-control" placeholder="ID" readonly>
              </div>
              <label for="modal_nombre" class="form-label">Nombre</label>
              <input type="text" id="modal_nombre" class="form-control" placeholder="Nombre">
            </div>
            <div class="mb-3">
              <label for="modal_apellido" class="form-label">Apellidos</label>
              <input type="text" id="modal_apellido" class="form-control" placeholder="Apellidos">
            </div>
          </div>
          <!-- FOOTER -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" id="save_changes" class="btn btn-primary">Guardar Cambios</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      function obtener_datos() {
        $.ajax({
          url: "mostrardatos.php",
          method: "POST",
          data: $("#searchForm").serialize(),
          success: function(data) {
            $("#result").html(data);
          },
          error: function(xhr, status, error) {
            console.log("Error al obtener datos:", error);
            console.log(xhr.responseText);
          }
        });
      }

      obtener_datos();

      // ==========================================
      // ABRIR MODAL PARA EDITAR
      // ==========================================

      $(document).on('click', '.modificar', function() {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const apellidos = $(this).data('apellidos');
        $('#modal_nombre').val(nombre);
        $('#modal_apellido').val(apellidos);
        $('#save_changes').attr('data-id', id);
        $('#modal_id').val(id);
        document.querySelector(".mostrar_id").classList.remove("mostrar");
        const modalElement = document.getElementById('editModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
      });

      // ==========================================
      // BOTÓN AGREGAR
      // ==========================================
      $(document).on("click", "#add", function() {
        // Ocultar id si es insert
        document.querySelector(".mostrar_id").classList.add("mostrar");

        $('#modal_id').val('');
        $('#modal_nombre').val('');
        $('#modal_apellido').val('');

        // Eliminar ID anterior
        $('#save_changes').removeAttr('data-id');

        // Obtener modal
        const modalElement = document.getElementById('editModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
      });

      // ==========================================
      // GUARDAR CAMBIOS / INSERTAR
      // ==========================================
      $('#save_changes').click(function() {
        var id = $('#modal_id').val();
        var nombre = $('#modal_nombre').val();
        var apellidos = $('#modal_apellido').val();

        // Validación básica
        if (nombre.trim() === "" || apellidos.trim() === "") {
          alert("Por favor completa todos los campos.");
          return;
        }

        // ==========================================
        // EDITAR
        // ==========================================
        if (id) {
          $.ajax({
            url: "actualizar.php",
            method: "POST",
            data: {
              id: id,
              nombre: nombre,
              apellidos: apellidos
            },
            success: function(data) {
              // Actualizar tabla
              obtener_datos();

              // Mostrar respuesta PHP
              alert(data);

              // Cerrar modal
              const modalElement = document.getElementById('editModal');

              const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

              modal.hide();
            },
            error: function(xhr, status, error) {
              console.log("Error AJAX:", error);
              console.log(xhr.responseText);

              alert("Ocurrió un error al actualizar.");
            }
          });

        } else { // ==========================================
          // INSERTAR
          // ==========================================
          $.ajax({
            url: "insertar.php",
            method: "POST",
            data: {
              nombre: nombre,
              apellidos: apellidos
            },
            success: function(data) {
              // Actualizar tabla
              obtener_datos();

              // Mostrar respuesta PHP
              alert(data);

              // Cerrar modal
              const modalElement = document.getElementById('editModal');

              const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

              modal.hide();
            },
            error: function(xhr, status, error) {
              console.log("Error AJAX:", error);
              console.log(xhr.responseText);

              alert("Ocurrió un error al insertar.");
            }
          });

        }
      });

      // ==========================================
      // CUANDO SE CIERRA EL MODAL
      // ==========================================
      $('#editModal').on('hidden.bs.modal', function() {
        $('#modal_nombre').val('');
        $('#modal_apellido').val('');

        $('#save_changes').removeAttr('data-id');
      });

      // ==========================================
      // ELIMINAR DATOS
      // ==========================================
      $(document).on("click", ".eliminar", function() {
        if (confirm("¿Estás seguro de eliminar este registro?")) {
          var id = $(this).data("id");

          $.ajax({
            url: "eliminar.php",
            method: "POST",
            data: {
              id: id
            },
            success: function(data) {
              // Actualizar tabla
              obtener_datos();

              // Mostrar respuesta
              alert(data);
            },
            error: function(xhr, status, error) {
              console.log("Error AJAX:", error);
              console.log(xhr.responseText);

              alert("Ocurrió un error al eliminar.");
            }
          });
        }
      });

      // ==========================================
      // BUSCAR
      // ==========================================
      $('#searchButton').click(function() {
        obtener_datos();
      });

      // Buscar al cargar la página
      obtener_datos();
    });
  </script>
</body>

</html>