//iife
(function () {
  let tabla;

  function init() {
    $("#btnagregar").on("click", function () {
      mostrarformulario(true);
    });
    $("#btnCancelar").on("click", cancelarformulario);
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
    $("#descripcion").val("");
    $("#imagenmuestra").attr("src", "");
    $("#imagenactual").val("");
    $("#print").hide();
    $("#idarticulo").val("");
    $("#codigo").val("");
    $("#stock").val("");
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
        url: "../ajax/articulos.php?op=listar",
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
      url: "../ajax/articulos.php?op=guardarEditar",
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

  function mostrar(idcategoria) {
    $.post(
      "../ajax/articulos.php?op=mostrar",
      { idcategoria: idcategoria },

      function (data, status) {
        data = JSON.parse(data);
        mostrarformulario(true);

        $("#idcategoria").val(data.idcategoria);
        $("#idcategoria").selectpicker("refresh");
        $("#codigo").val(data.codigo);
        $("#nombre").val(data.nombre);
        $("#descripcion").val(data.descripcion);
        $("#stock").val(data.stock);
        $("#imagenmuestra").show();
        $("#imagenmuestra").attr("src", "../files/articulos/" + data.imagen);
        $("#imagenactual").val(data.imagen);
      },
    );
  }

  function desactivar(idcategoria) {
    bootbox.confirm(
      "¿Está seguro de desactivar el artículo?",
      function (result) {
        if (result) {
          $.post(
            "../ajax/articulos.php?op=desactivar",
            { idcategoria: idcategoria },
            function (e) {
              bootbox.alert(e);
              tabla.ajax.reload();
            },
          );
        }
      },
    );
  }

  function activar(idcategoria) {
    bootbox.confirm("¿Está seguro de activar la categoría?", function (result) {
      if (result) {
        $.post(
          "../ajax/articulos.php?op=activar",
          { idcategoria: idcategoria },
          function (e) {
            bootbox.alert(e);
            tabla.ajax.reload();
          },
        );
      }
    });
  }

  init();
})();
