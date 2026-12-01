//iife
(function () {
  let tabla;
  let categoriasCargadas;
  let solicitudEdicion = 0;

  function init() {
    mostrarformulario(false);
    listar();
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

  // Lista registros de categorías como tabla
  function listar() {
    tabla = $("#tablalistado").DataTable({
      aProcessing: true, // Activamos el procesamiento del datatables
      aServerSide: true, // Paginación y filtrado realizados por el servidor
      dom: "Bfrtip", // Definimos los elementos del control de tabla

      buttons: ["copyHtml5", "excelHtml5", "csvHtml5", "pdf"],

      ajax: {
        url: "../ajax/permisos.php?op=listar",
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

  init();
})();
