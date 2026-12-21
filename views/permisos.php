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
                                <h1 class="box-title">Permisos</h1>
                                <button type="button" class="btn btn-success float-right" id="btnagregar">
                                    <i class="fa fa-plus-circle"></i> Agregar
                                </button>
                            </div>
                            <!-- /.box-header -->
                            <!-- centro -->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tablalistado"
                                    class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                    </thead>

                                    <tbody>
                                    </tbody>

                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="card-body" id="formularioregistros">
                                <form id="formulario" method="POST">
                                    <input type="hidden" id="idpermiso" name="idpermiso">
                                    <div class="form-group">
                                        <label for="nombre">Nombre del permiso</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                                        <i class="fa fa-save"></i> Guardar
                                    </button>
                                    <button type="button" class="btn btn-danger" id="btnCancelar">
                                        <i class="fa fa-times"></i> Cancelar
                                    </button>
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
    <script src="/public/assets/js/permisos.js"></script>


</body>

</html>