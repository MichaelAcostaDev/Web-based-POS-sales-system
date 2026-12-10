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
    $("#tablalistado").on("click", ".btnMostrar", function () {
      mostrarDetalle($(this).data("id"));
    });
    $("#tablalistado").on("click", ".btnDesactivar", function () {
      desactivar($(this).data("id"));
    });
    $("#tablalistado").on("click", ".btnActivar", function () {
      activar($(this).data("id"));
    });
    $("#tablalistado").on("click", ".btnEliminar", function () {
      eliminar($(this).data("id"));
    });
    mostrarformulario(false);
    listar();

    $("#formulario").on("submit", function (e) {
      guardaryeditar(e);
    });

    $("#imagenmuestra").hide();
    // Mostrar permisos
    $.post("../ajax/usuarios.php?op=permisos&id=", function (r) {
      $("#permisos").html(r);
    });
  }

  // Limpiar los campos del formulario como nombre, descripción e idcategoria de forma automática
  function limpiar() {
    $("#nombre").val("");
    $("#num_documento").val("");
    $("#direccion").val("");
    $("#telefono").val("");
    $("#email").val("");
    $("#cargo").val("");
    $("#login").val("");
    $("#clave").val("");
    $("#imagenmuestra").val("");
    $("#imagenactual").val("");
    $("#idusuario").val("");
  }

  // Muestra el formulario de registro
  function mostrarformulario(x) {
    limpiar();
    $("#clave").prop("required", true).attr("placeholder", "Escribir clave");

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
        url: "../ajax/usuarios.php?op=listar",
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
      url: "../ajax/usuarios.php?op=guardarEditar",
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
        if (xhr.status === 400 || xhr.status === 409) {
          bootbox.alert(xhr.responseText);
        } else {
          console.error(xhr.responseText);
          bootbox.alert("No se pudo guardar el usuario.");
        }

        $("#btnGuardar").prop("disabled", false);
      },
    });
  }

  function mostrar(idusuario) {
    const solicitudActual = ++solicitudEdicion;

    $.when(
      categoriasCargadas,
      $.ajax({
        url: "../ajax/usuarios.php?op=mostrar",
        type: "POST",
        data: { idusuario: idusuario },
        dataType: "json",
      }),
    )
      .done(function (_, articulo) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        const data = articulo[0];
        if (!data || !data.idusuario) {
          bootbox.alert("No se encontró el usuario solicitado.");
          return;
        }

        mostrarformulario(true);

        $("#nombre").val(data.nombre);
        $("#num_documento").val(data.num_documento);
        $("#tipo_documento").val(data.tipo_documento);
        $("#telefono").val(data.telefono);
        $("#email").val(data.email);
        $("#cargo").val(data.cargo);
        $("#login").val(data.login);
        $("#clave")
          .prop("required", false)
          .attr("placeholder", "Dejar vacío para conservar la clave");
        $("#imagenmuestra").show();
        $("#imagenmuestra").attr("src", "../files/usuarios/" + data.imagen);
        $("#imagenactual").val(data.imagen);
        $("#idusuario").val(data.idusuario);
      })
      .fail(function (xhr) {
        if (solicitudActual !== solicitudEdicion) {
          return;
        }

        console.error(xhr.responseText);
        bootbox.alert("No se pudieron cargar los datos del usuario.");
      });

    $.post("../ajax/usuarios.php?op=permisos&id=" + idusuario, function (r) {
      $("#permisos").html(r);
    });
  }

  function mostrarDetalle(idusuario) {
    $.ajax({
      url: "../ajax/usuarios.php?op=detalle",
      type: "POST",
      data: { idusuario: idusuario },
      dataType: "json",
    })
      .done(function (data) {
        if (!data || !data.idusuario) {
          bootbox.alert("No se encontró el usuario solicitado.");
          return;
        }

        const escaparHtml = function (valor) {
          return $("<div>").text(valor == null ? "" : String(valor)).html();
        };
        const filas = [
          ["Nombre", data.nombre],
          ["Documento", [data.tipo_documento, data.num_documento].filter(Boolean).join(" ")],
          ["Dirección", data.direccion],
          ["Teléfono", data.telefono],
          ["Correo electrónico", data.email],
          ["Cargo", data.cargo],
          ["Login", data.login],
          ["Estado", String(data.condicion) === "1" ? "Activado" : "Desactivado"],
        ]
          .map(function ([etiqueta, valor]) {
            return `<tr><th scope="row">${etiqueta}</th><td>${escaparHtml(valor || "No disponible")}</td></tr>`;
          })
          .join("");
        const imagen = data.imagen
          ? `<p class="text-center"><img src="../files/usuarios/${escaparHtml(encodeURIComponent(data.imagen))}" alt="Imagen de ${escaparHtml(data.nombre)}" style="max-width: 120px; max-height: 120px;"></p>`
          : "";

        bootbox.dialog({
          title: "Detalles del usuario",
          size: "large",
          message: `${imagen}<table class="table table-sm table-bordered mb-0"><tbody>${filas}</tbody></table>`,
          buttons: {
            cerrar: {
              label: "Cerrar",
              className: "btn-secondary",
            },
          },
        });
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
        bootbox.alert("No se pudieron cargar los datos del usuario.");
      });
  }

  function desactivar(idusuario) {
    bootbox.confirm(
      "¿Está seguro de desactivar el usuario?",
      function (result) {
        if (result) {
          $.post(
            "../ajax/usuarios.php?op=desactivar",
            { idusuario: idusuario },
            function (e) {
              bootbox.alert(e);
              tabla.ajax.reload();
            }
          ).fail(function (xhr) {
            console.error(xhr.responseText);
            bootbox.alert("No se pudo desactivar el usuario.");
          });
        }
      },
    );
  }

  function activar(idusuario) {
    bootbox.confirm("¿Está seguro de activar el usuario?", function (result) {
      if (result) {
        $.post(
          "../ajax/usuarios.php?op=activar",
          { idusuario: idusuario },
          function (e) {
            bootbox.alert(e);
            tabla.ajax.reload();
          }
        ).fail(function (xhr) {
          console.error(xhr.responseText);
          bootbox.alert("No se pudo activar el usuario.");
        });
      }
    });
  }

  function eliminar(idusuario) {
    bootbox.confirm(
      "¿Está seguro de eliminar este usuario? Esta acción no se puede deshacer.",
      function (result) {
        if (result) {
          $.post("../ajax/usuarios.php?op=eliminar", { idusuario: idusuario })
            .done(function (respuesta) {
              bootbox.alert(respuesta);
              tabla.ajax.reload();
            })
            .fail(function (xhr) {
              console.error(xhr.responseText);
              bootbox.alert(
                xhr.status === 409
                  ? xhr.responseText
                  : "No se pudo eliminar el usuario.",
              );
            });
        }
      },
    );
  }

  init();
})();
