$(function () {
  let tabla;

  function mostrarFormulario(mostrar) {
    $("#listadoregistros").toggle(!mostrar);
    $("#formularioregistros").toggle(mostrar);
    $("#btnagregar").toggle(!mostrar);
  }

  function limpiar() {
    $("#idpermiso").val("");
    $("#nombre").val("");
  }

  function listar() {
    tabla = $("#tablalistado").DataTable({
      processing: true,
      dom: "Bfrtip",
      buttons: ["copyHtml5", "excelHtml5", "csvHtml5", "pdf"],
      ajax: {
        url: "/ajax/permiso.php?op=listar",
        type: "GET",
        dataType: "json",
      },
      destroy: true,
      pageLength: 10,
      order: [[1, "asc"]],
    });
  }

  $("#btnagregar").on("click", function () {
    limpiar();
    mostrarFormulario(true);
  });

  $("#btnCancelar").on("click", function () {
    limpiar();
    mostrarFormulario(false);
  });

  $("#tablalistado").on("click", ".btnEditar", function () {
    const id = $(this).data("id");
    $.getJSON("/ajax/permiso.php", { op: "mostrar", idpermiso: id })
      .done(function (data) {
        if (!data) return;
        $("#idpermiso").val(data.idpermiso);
        $("#nombre").val(data.nombre);
        mostrarFormulario(true);
      });
  });

  $("#tablalistado").on("click", ".btnEliminar", function () {
    const id = $(this).data("id");
    bootbox.confirm("¿Eliminar este permiso?", function (confirmado) {
      if (!confirmado) return;
      $.post("/ajax/permiso.php?op=eliminar", { idpermiso: id }, "json")
        .done(function (data) {
          bootbox.alert(data.message);
          tabla.ajax.reload(null, false);
        });
    });
  });

  $("#formulario").on("submit", function (event) {
    event.preventDefault();
    $("#btnGuardar").prop("disabled", true);
    $.ajax({
      url: "/ajax/permiso.php?op=guardarEditar",
      type: "POST",
      dataType: "json",
      data: $(this).serialize(),
    })
      .done(function (data) {
        bootbox.alert(data.message);
        limpiar();
        mostrarFormulario(false);
        tabla.ajax.reload(null, false);
      })
      .fail(function (xhr) {
        const data = xhr.responseJSON;
        bootbox.alert(data && data.message ? data.message : "No se pudo guardar el permiso");
      })
      .always(function () {
        $("#btnGuardar").prop("disabled", false);
      });
  });

  mostrarFormulario(false);
  listar();
});
