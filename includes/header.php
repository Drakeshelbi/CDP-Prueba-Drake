<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Centro Dinámico Pegaso</title>
    <meta name="description" content="Centro Dinámico Pegaso - Servicios integrales de calidad">
    <meta name="keywords" content="centro, servicios, pegaso, calidad">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/carousel.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="Centro Dinámico Pegaso">
                    <h1>Centro Dinámico Pegaso</h1>
                </div>
                <nav class="main-nav">
                    <button class="nav-toggle" id="navToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <?php include 'navbar.php'; ?>
                </nav>
            </div>
        </div>
    </header>