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
                                <h1 class="box-title">Proveedores <button class="btn btn-success" id="btnagregar">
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
                                        <th>Número</th>
                                        <th>Teléfono</th>
                                        <th>E-mail</th>
                                    </thead>

                                    <tbody>
                                    </tbody>

                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                        <th>Documento</th>
                                        <th>Número</th>
                                        <th>Teléfono</th>
                                        <th>E-mail</th>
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
                                                <input type="hidden" name="idpersona" id="idpersona">
                                                <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Escribir nombre" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Tipo De Documento</label>
                                                <select name="tipo_documento" id="tipo_documento" class="form-control selectpicker" data-live-search="true" required>
                                                    <option value="ruc">RUC</option>
                                                    <option value="pasaporte">PASAPORTE</option>
                                                    <option value="dni">DNI</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Número De Documento</label>
                                                <input type="text" class="form-control" name="num_documento" id="num_documento" placeholder="Escribir número de documento" required>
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
                                                <label>Teléfono</label>
                                                <input type="text" class="form-control" name="telefono" id="telefono" placeholder="Escribir teléfono" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>E-mail</label>
                                                <input type="email" class="form-control" name="email" id="email" placeholder="Escribir e-mail" required>
                                            </div>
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
    <script src="/public/assets/js/proveedor.js"></script>


</body>

</html>