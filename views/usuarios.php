<!DOCTYPE html>
<html lang="en">

<?php
require_once __DIR__ . "/templates/header.php";
?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?php echo $ruta; ?>dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div>

        <!-- Navbar -->
        <?php require_once __DIR__ . '/templates/nav.php';
        ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php require_once __DIR__ . '/templates/sidebar.php';
        ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Usuarios <button class="btn btn-success" id="btnagregar">
                                        <i class="fa fa-plus-circle"></i>
                                        Agregar</button>
                                </h1>
                                <div class="box-tools pull-right">
                                </div>
                            </div>
                            <!-- /.box-header -->
                            <!-- centro -->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tablalistado"
                                    class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                        <th>Documento</th>
                                        <th>Numero</th>
                                        <th>Telefono</th>
                                        <th>Email</th>
                                        <th>Login</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </thead>

                                    <tbody>
                                    </tbody>

                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                        <th>Documento</th>
                                        <th>Numero</th>
                                        <th>Telefono</th>
                                        <th>Email</th>
                                        <th>Login</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="card-body" id="formularioregistros">
                                <form iname="formulario" id="formulario" method="POST">
                                    <div class="row">

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Nombre</label>
                                                <input type="hidden" name="idusuario" id="idusuario">
                                                <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Escribir nombre" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Tipo de Documento</label>
                                                <select class="form-control" name="tipo_documento" id="tipo_documento" required>
                                                    <option value="" selected disabled>-- Seleccionar tipo de documento --</option>
                                                    <option value="DNI">DNI</option>
                                                    <option value="RUC">RUC</option>
                                                    <option value="Cedula">Cedula</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Numero de Documento</label>
                                                <input type="text" class="form-control" name="num_documento" id="num_documento" placeholder="Escribir numero de documento" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Dirección</label>
                                                <input type="text" class="form-control" name="direccion" id="direccion" placeholder="Escribir dirección" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Telefono</label>
                                                <input type="text" class="form-control" name="telefono" id="telefono" placeholder="Escribir telefono" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>E-Mail</label>
                                                <input type="email" class="form-control" name="email" id="email" placeholder="Escribir e-mail" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Cargo</label>
                                                <input type="text" class="form-control" name="cargo" id="cargo" placeholder="Escribir cargo" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Login</label>
                                                <input type="text" class="form-control" name="login" id="login" placeholder="Escribir login" maxlength="20" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Clave</label>
                                                <input type="password" class="form-control" name="clave" id="clave" placeholder="Escribir clave" maxlength="20" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Permisos</label>
                                            <ul style="list-style: none;" id="permisos">
                                                <!-- Completar con JavaScript para mostrar los permisos disponibles y permitir la selección de los mismos. -->
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <!-- text input -->
                                        <div class="form-group">
                                            <label>Imagen</label>
                                            <input type="file" class="form-control" name="imagen" id="imagen">
                                            <input type="hidden" name="imagenactual" id="imagenactual">
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar"><i
                                                class="fa fa-save"></i> Guardar</button>

                                        <button class="btn btn-danger" id="btnCancelar" type="button"><i
                                                class="fa fa-arrow-circle-left"></i> Cancelar</button>
                                    </div>

                            </div>
                            </form>
                        </div>

                        <!--Fin centro -->
                    </div><!-- /.box -->
                </div><!-- /.col -->
        </div><!-- /.row -->
        </section><!-- /.content -->


    </div>


    </div>

    <?php require_once __DIR__ . '/templates/footer.php';
    ?>

    <!-- DataTables  & Plugins -->
    <script src="/public/assets/js/usuarios.js"></script>


</body>

</html>