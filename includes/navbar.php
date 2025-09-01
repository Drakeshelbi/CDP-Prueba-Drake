<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<ul class="nav-menu" id="navMenu">
    <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
    <li><a href="pages/quienes-somos.php" class="<?php echo ($current_page == 'quienes-somos.php') ? 'active' : ''; ?>">¿Quiénes Somos?</a></li>
    <li class="dropdown">
        <a href="pages/divisiones.php" class="<?php echo ($current_page == 'divisiones.php') ? 'active' : ''; ?>">Divisiones</a>
        <ul class="dropdown-menu">
            <li><a href="pages/divisiones.php#comercial">División Comercial</a></li>
            <li><a href="pages/divisiones.php#residencial">División Residencial</a></li>
            <li><a href="pages/divisiones.php#industrial">División Industrial</a></li>
        </ul>
    </li>
    <li><a href="pages/instalaciones.php" class="<?php echo ($current_page == 'instalaciones.php') ? 'active' : ''; ?>">Instalaciones</a></li>
    <li><a href="pages/como-llegar.php" class="<?php echo ($current_page == 'como-llegar.php') ? 'active' : ''; ?>">¿Cómo Llegar?</a></li>
    <li><a href="pages/eventos.php" class="<?php echo ($current_page == 'eventos.php') ? 'active' : ''; ?>">Eventos</a></li>
    <li><a href="pages/foro.php" class="<?php echo ($current_page == 'foro.php') ? 'active' : ''; ?>">Foro Pegaso</a></li>
    <li><a href="pages/contacto.php" class="<?php echo ($current_page == 'contacto.php') ? 'active' : ''; ?>">Contacto</a></li>
</ul>