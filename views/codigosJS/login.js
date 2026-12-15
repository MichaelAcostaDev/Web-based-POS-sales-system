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
      if (Array.isArray(data)) {
        window.location.href = "categorias.php";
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
