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
                                <h1 class="box-title">Articulos <button class="btn btn-success" id="btnagregar">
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
                                        <th>Categoria</th>
                                        <th>Codigo</th>
                                        <th>Stock</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </thead>

                                    <tbody>
                                    </tbody>

                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Nombre</th>
                                        <th>Categoria</th>
                                        <th>Codigo</th>
                                        <th>Stock</th>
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
                                                <input type="hidden" name="idarticulo" id="idarticulo">
                                                <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Escribir nombre" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Categoría</label>
                                                <select class="form-control" name="idcategoria" id="idcategoria" required>
                                                    <option value="">-- Seleccionar categoría --</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Stock</label>
                                                <input type="text" class="form-control" name="stock" id="stock" placeholder="Escribir cantidad de stock" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Descripción</label>
                                                <input type="text" class="form-control" name="descripcion" id="descripcion" placeholder="Escribir descripción" required>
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

                                        <div class="col-sm-6">
                                            <!-- text input -->
                                            <div class="form-group">
                                                <label>Codigo </label>
                                                <input type="text" class="form-control" name="codigo" id="codigo" placeholder="Escribir código del artículo" required> <br>
                                                <button class="btn btn-success" type="button" onclick="generarbarcode()"><i class="fa fa-barcode"></i> Generar Código</button>

                                                <div id="print">
                                                    <svg id="barcode"></svg>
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
    <script src="/public/assets/js/articulos.js"></script>


</body>

</html>