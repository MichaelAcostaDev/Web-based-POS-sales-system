<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="/views/categorias.php" class="brand-link">
    <span class="brand-text font-weight-light">Sistema POS</span>
  </a>

  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="/files/usuarios/<?php echo htmlspecialchars($_SESSION['imagen']); ?>" class="img-circle elevation-2" alt="Usuario">
      </div>
      <div class="info">
        <span class="d-block text-white"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <?php if (userHasPermission('estadisticas')): ?>
        <li class="nav-item">
          <a href="/views/categorias.php" class="nav-link">
            <i class="nav-icon fas fa-chart-line"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <?php endif; ?>

        <?php if (userHasPermission('almacen')): ?>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-boxes"></i>
            <p>Almacen<i class="fas fa-angle-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="/views/articulos.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Articulos</p></a></li>
            <li class="nav-item"><a href="/views/categorias.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Categorias</p></a></li>
          </ul>
        </li>
        <?php endif; ?>

        <?php if (userHasPermission('compras')): ?>
        <li class="nav-item">
          <a href="/views/proveedores.php" class="nav-link">
            <i class="nav-icon fas fa-truck"></i>
            <p>Compras y proveedores</p>
          </a>
        </li>
        <?php endif; ?>

        <?php if (userHasPermission('acceso')): ?>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-user-shield"></i>
            <p>Administracion<i class="fas fa-angle-left right"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="/views/usuarios.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Usuarios</p></a></li>
            <li class="nav-item"><a href="/views/permisos.php" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Permisos</p></a></li>
          </ul>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a href="/ajax/usuarios.php?op=logout" class="nav-link">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Cerrar sesion</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
