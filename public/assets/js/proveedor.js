//iife
(function () {
  let tabla;
  let categoriasCargadas;
  let solicitudEdicion = 0;

  function init() {
    $("#btnagregar").on("click", function () {
      solicitudEdicion++;
      mostrarformulario(true);
    });
    $("#btnCancelar").on("click", function () {
      solicitudEdicion++;
      cancelarformulario();
    });
    $("#tablalistado").on("click", ".btnEditar", function () {
      mostrar($(this).data("id"));
    });
    $("#tablalistado").on("click", ".btnDesactivar", function () {
      desactivar($(this).data("id"));
    });
    $("#tablalistado").on("click", ".btnActivar", function () {
      activar($(this).data("id"));
    });
    mostrarformulario(false);
    listar();

    $("#formulario").on("submit", function (e) {
      guardaryeditar(e);
    });
  }

  // Limpiar los campos del formulario como nombre, descripción e idcategoria de forma automática
  function limpiar() {
    $("#nombre").val("");
    $("#tipo_documento").val("");
    $("#num_documento").val("");
    $("#direccion").val("");
    $("#telefono").val("");
    $("#email").val("");
    $("#idpersona").val("");
  }

  // Muestra el formulario de registro
  function mostrarformulario(x) {
    limpiar();

    if (x) {
      $("#listadoregistros").hide();
      $("#formularioregistros").show();
      $("#btnGuardar").prop("disabled", false);
      $("#btnagregar").hide();
    } else {
      $("#listadoregistros").show();
      $("#formularioregistros").hide();
      $("#btnagregar").show();
    }
  }
  // Oculta el formulario de registro
  function cancelarformulario() {
    limpiar();
    mostrarformulario(false);
  }

  // Lista registros de categorías como tabla
  function listar() {
    tabla = $("#tablalistado").DataTable({
      aProcessing: true, // Activamos el procesamiento del datatables
      aServerSide: true, // Paginación y filtrado realizados por el servidor
      dom: "Bfrtip", // Definimos los elementos del control de tabla

      buttons: ["copyHtml5", "excelHtml5", "csvHtml5", "pdf"],

      ajax: {
        url: "../ajax/personas.php?op=listarp",
        type: "get",
        dataType: "json",
        error: function (e) {
          console.log(e.responseText);
        },
      },

      bDestroy: true, // Permite destruir la tabla antes de crear una nueva
      iDisplayLength: 5, // Paginación
      order: [[0, "desc"]], // Ordenar (columna, orden)
    });
  }

  function guardaryeditar(e) {
    e.preventDefault(); // No se activará la acción predeterminada del evento
    $("#btnGuardar").prop("disabled", true);

    let formData = new FormData($("#formulario")[0]);
    $.ajax({
      url: "../ajax/personas.php?op=guardarEditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,

      success: function (datos) {
        bootbox.alert(datos);
        mostrarformulario(false);
        tabla.ajax.reload();
      },
      error: function (xhr) {
        if (xhr.status === 409) {
          bootbox.alert(xhr.responseText);
        } else {
          console.error(xhr.responseText);
          bootbox.alert("No se pudo guardar el artículo.");
        }

        $("#btnGuardar").prop("disabled", false);
      },
    });
  }

  function mostrar(idpersona) {
    const solicitudActual = ++solicitudEdicion;

    $.when(
      categoriasCargadas,
      $.ajax({
        url: "../ajax/personas.php?op=mostrar",
        type: "POST",
        data: { idpersona: idpersona },
        dataType: "json",
      }),
    )
      .done(function (_, articulo) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        const data = articulo[0];
        if (!data || !data.idpersona) {
          bootbox.alert("No se encontró la persona solicitada.");
          return;
        }

        mostrarformulario(true);

        $("#nombre").val(data.nombre);
        $("#num_documento").val(data.num_documento);
        $("#tipo_documento").val(data.tipo_documento);
        // $("#tipo_documento").selectpicker("refresh");
        $("#direccion").val(data.direccion);
        $("#telefono").val(data.telefono);
        $("#email").val(data.email);
        $("#idpersona").val(data.idpersona);
      })
      .fail(function (xhr) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        console.error(xhr.responseText);
        bootbox.alert("No se pudieron cargar los datos de la persona.");
      });
  }

  function eliminar(idpersona) {
    bootbox.confirm(
      "¿Está seguro de eliminar el proveedor?",
      function (result) {
        if (result) {
          $.post(
            "../ajax/personas.php?op=eliminar",
            { idpersona: idpersona },
            function (e) {
              bootbox.alert(e);
              tabla.ajax.reload();
            },
          );
        }
      },
    );
  }
  init();
})();
