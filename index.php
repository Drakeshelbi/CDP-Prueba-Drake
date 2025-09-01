<?php
require_once 'config/database.php';
$page_title = "Inicio";

// Obtener noticias para el carrusel
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM noticias WHERE activa = 1 ORDER BY fecha_creacion DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section con Carrusel -->
    <section class="hero-section">
        <div class="carousel-container">
            <div class="carousel" id="newsCarousel">
                <?php foreach ($noticias as $index => $noticia): ?>
                <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <div class="slide-content">
                        <img src="assets/images/carousel/<?php echo htmlspecialchars($noticia['imagen']); ?>" alt="<?php echo htmlspecialchars($noticia['titulo']); ?>">
                        <div class="slide-overlay">
                            <div class="container">
                                <h2><?php echo htmlspecialchars($noticia['titulo']); ?></h2>
                                <p><?php echo htmlspecialchars($noticia['descripcion']); ?></p>
                                <a href="#" class="btn btn-primary">Leer Más</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Controles del carrusel -->
                <button class="carousel-control prev" id="prevBtn">&lt;</button>
                <button class="carousel-control next" id="nextBtn">&gt;</button>
                
                <!-- Indicadores -->
                <div class="carousel-indicators">
                    <?php foreach ($noticias as $index => $noticia): ?>
                    <button class="indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Bienvenida -->
    <section class="welcome-section">
        <div class="container">
            <div class="welcome-content">
                <h2>Bienvenidos a Centro Dinámico Pegaso</h2>
                <p>Somos una empresa comprometida con la excelencia en el servicio, ofreciendo soluciones integrales para satisfacer las necesidades de nuestros clientes. Con años de experiencia en el mercado, nos hemos consolidado como una referencia en calidad y confiabilidad.</p>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🏢</div>
                        <h3>Servicios Comerciales</h3>
                        <p>Soluciones empresariales adaptadas a sus necesidades específicas.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏠</div>
                        <h3>Servicios Residenciales</h3>
                        <p>Atención personalizada para su hogar y familia.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🏭</div>
                        <h3>Servicios Industriales</h3>
                        <p>Tecnología avanzada para procesos industriales.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Servicios Destacados -->
    <section class="services-preview">
        <div class="container">
            <h2>Nuestros Servicios</h2>
            <div class="services-grid">
                <div class="service-item">
                    <img src="assets/images/service1.jpg" alt="División Comercial">
                    <h3>División Comercial</h3>
                    <p>Servicios especializados para empresas y comercios con alto estándar de calidad.</p>
                    <a href="pages/divisiones.php#comercial" class="btn btn-outline">Ver Más</a>
                </div>
                <div class="service-item">
                    <img src="assets/images/service2.jpg" alt="División Residencial">
                    <h3>División Residencial</h3>
                    <p>Soluciones integrales para el hogar, pensadas en el confort de su familia.</p>
                    <a href="pages/divisiones.php#residencial" class="btn btn-outline">Ver Más</a>
                </div>
                <div class="service-item">
                    <img src="assets/images/service3.jpg" alt="División Industrial">
                    <h3>División Industrial</h3>
                    <p>Servicios técnicos especializados con tecnología de vanguardia.</p>
                    <a href="pages/divisiones.php#industrial" class="btn btn-outline">Ver Más</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>¿Listo para conocer más sobre nosotros?</h2>
                <p>Contáctanos hoy mismo y descubre cómo podemos ayudarte</p>
                <div class="cta-buttons">
                    <a href="pages/contacto.php" class="btn btn-primary">Contáctanos</a>
                    <a href="pages/quienes-somos.php" class="btn btn-outline">Conócenos</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>