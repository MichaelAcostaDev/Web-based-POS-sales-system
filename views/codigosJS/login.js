$("#formularioLogin").submit(function (e) {
  e.preventDefault();

  let login = $("#login").val();
  let clave = $("#clave").val();

  $.post(
    "../ajax/usuarios.php?op=verificar",
    { login: login, clave: clave },
    function (data) {
      if (data != "null") {
        $(location).attr("href", "categorias.php");
      } else {
        bootBox.alert({
          message: "Usuario y/o Password incorrectos",
          size: "small",
        });
      }
    },
  );
});
