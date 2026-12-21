$("#formularioLogin").submit(function (e) {
  e.preventDefault();

  let login = $("#login").val().trim();
  let clave = $("#clave").val();

  $.ajax({
    url: "../ajax/usuarios.php?op=verificar",
    method: "POST",
    dataType: "json",
    data: { login: login, clave: clave },
    success: function (data) {
      if (data && data.ok) {
        const permisos = (data.permisos || []).map((permiso) =>
          String(permiso).toLowerCase(),
        );
        if (permisos.includes("almacen")) {
          window.location.href = "categorias.php";
        } else if (permisos.includes("compras")) {
          window.location.href = "proveedores.php";
        } else if (permisos.includes("acceso")) {
          window.location.href = "usuarios.php";
        } else if (permisos.includes("ventas")) {
          window.location.href = "404.php";
        } else {
          window.location.href = "404.php";
        }
        return;
      }

      bootbox.alert({
        message: "Usuario y/o Password incorrectos",
        size: "small",
      });
    },
    error: function () {
      bootbox.alert({
        message: "No se pudo verificar el usuario",
        size: "small",
      });
    },
  });
});
