<?php
// Obtener el nombre de la página actual para marcar el menú activo
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Sidebar -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="<?php echo ($current_dir == 'dist') ? 'dashboard.php' : '../dist/dashboard.php'; ?>" class="brand-link">
            <!--begin::Brand Image-->
            <img src="../dist/assets/img/AdminLTELogo.png" 
                 alt="AdminLTE Logo" 
                 class="brand-image opacity-75 shadow" />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Mi Sistema</span>
            <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" 
                data-lte-toggle="treeview" 
                role="navigation" 
                aria-label="Main navigation" 
                data-accordion="false">
                
                <!-- Inicio -->
                <li class="nav-item">
                    <a href="<?php echo ($current_dir == 'dist') ? 'dashboard.php' : '../dist/dashboard.php'; ?>" 
                       class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-house-door"></i>
                        <p>Inicio</p>
                    </a>
                </li>

                <!-- Empleados (CRUD con submenú) -->
                <li class="nav-item <?php echo ($current_dir == 'empleados') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link <?php echo ($current_dir == 'empleados') ? 'active' : ''; ?>">
                        <i class="nav-icon bi bi-people"></i>
                        <p>
                            Empleados
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?php echo ($current_dir == 'empleados') ? 'index.php' : '../empleados/index.php'; ?>" 
                               class="nav-link <?php echo ($current_page == 'index.php' && $current_dir == 'empleados') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Ver Empleados</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo ($current_dir == 'empleados') ? 'crear.php' : '../empleados/crear.php'; ?>" 
                               class="nav-link <?php echo ($current_page == 'crear.php') ? 'active' : ''; ?>">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Crear Empleado</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>