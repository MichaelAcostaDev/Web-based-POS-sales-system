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

    // Cargamos los items al select categoria
    categoriasCargadas = $.post("../ajax/articulos.php?op=selectCategoria")
      .done(function (opciones) {
        $("#idcategoria").html(opciones);
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
        bootbox.alert("No se pudieron cargar las categorías.");
      });

    $("#imagenNuestra").hide();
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
    $("#idcategoria").val("");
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

  function mostrar(idarticulo) {
    const solicitudActual = ++solicitudEdicion;

    $.when(
      categoriasCargadas,
      $.ajax({
        url: "../ajax/articulos.php?op=mostrar",
        type: "POST",
        data: { idarticulo: idarticulo },
        dataType: "json",
      }),
    )
      .done(function (_, articulo) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        const data = articulo[0];
        if (!data || !data.idarticulo) {
          bootbox.alert("No se encontró el artículo solicitado.");
          return;
        }

        mostrarformulario(true);

        $("#idarticulo").val(data.idarticulo);
        $("#idcategoria").val(data.idcategoria);
        $("#codigo").val(data.codigo);
        $("#nombre").val(data.nombre);
        $("#descripcion").val(data.descripcion);
        $("#stock").val(data.stock);
        $("#imagenactual").val(data.imagen);
        generarbarcode();
      })
      .fail(function (xhr) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        console.error(xhr.responseText);
        bootbox.alert("No se pudieron cargar los datos del artículo.");
      });
  }

  function desactivar(idarticulo) {
    bootbox.confirm(
      "¿Está seguro de desactivar el artículo?",
      function (result) {
        if (result) {
          $.post(
            "../ajax/articulos.php?op=desactivar",
            { idarticulo: idarticulo },
            function (e) {
              bootbox.alert(e);
              tabla.ajax.reload();
            },
          );
        }
      },
    );
  }

  function activar(idarticulo) {
    bootbox.confirm("¿Está seguro de activar el artículo?", function (result) {
      if (result) {
        $.post(
          "../ajax/articulos.php?op=activar",
          { idarticulo: idarticulo },
          function (e) {
            bootbox.alert(e);
            tabla.ajax.reload();
          },
        );
      }
    });
  }

  function generarbarcode() {
    let codigo = $("#codigo").val();
    JsBarcode("#barcode", codigo);

    $("#print").show();
  }

  init();
})();
