<?php
require_once '../config/database.php';
$page_title = "Nuestras Divisiones";

// Obtener divisiones de la base de datos
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM divisiones WHERE activa = 1 ORDER BY id ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$divisiones = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<main class="main-content">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Nuestras Divisiones</h1>
            <p>Servicios especializados para satisfacer todas sus necesidades</p>
        </div>
    </section>

    <!-- Introducción -->
    <section class="content-section">
        <div class="container">
            <div class="intro-content text-center">
                <h2>Servicios Integrales de Calidad</h2>
                <p>En Centro Dinámico Pegaso, hemos organizado nuestros servicios en tres divisiones especializadas para brindarle la mejor atención según sus necesidades específicas. Cada división cuenta con personal altamente capacitado y tecnología de vanguardia.</p>
            </div>
        </div>
    </section>

    <!-- División Comercial -->
    <section id="comercial" class="division-section">
        <div class="container">
            <div class="division-content">
                <div class="division-info">
                    <div class="division-header">
                        <div class="division-icon">🏢</div>
                        <h2>División Comercial</h2>
                    </div>
                    <p class="division-description">Especializada en brindar soluciones empresariales integrales, nuestra División Comercial atiende las necesidades específicas de empresas, comercios y organizaciones de todos los tamaños.</p>
                    
                    <div class="services-list">
                        <h3>Servicios Incluidos:</h3>
                        <ul>
                            <li>Consultoría empresarial y estratégica</li>
                            <li>Gestión de proyectos comerciales</li>
                            <li>Asesoría en procesos de optimización</li>
                            <li>Implementación de sistemas de gestión</li>
                            <li>Capacitación y desarrollo organizacional</li>
                            <li>Auditorías y evaluaciones de procesos</li>
                        </ul>
                    </div>
                    
                    <div class="features">
                        <h3>Características Destacadas:</h3>
                        <div class="features-grid">
                            <div class="feature">
                                <span class="feature-icon">⚡</span>
                                <strong>Rapidez</strong>
                                <p>Respuesta inmediata a sus requerimientos</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">🎯</span>
                                <strong>Precisión</strong>
                                <p>Soluciones adaptadas a su negocio</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">🔧</span>
                                <strong>Personalización</strong>
                                <p>Servicios diseñados a medida</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="division-image">
                    <img src="../assets/images/division-comercial.jpg" alt="División Comercial">
                </div>
            </div>
        </div>
    </section>

    <!-- División Residencial -->
    <section id="residencial" class="division-section division-alternate">
        <div class="container">
            <div class="division-content">
                <div class="division-image">
                    <img src="../assets/images/division-residencial.jpg" alt="División Residencial">
                </div>
                <div class="division-info">
                    <div class="division-header">
                        <div class="division-icon">🏠</div>
                        <h2>División Residencial</h2>
                    </div>
                    <p class="division-description">Enfocada en el bienestar del hogar y la familia, nuestra División Residencial ofrece servicios integrales para mejorar la calidad de vida en su espacio personal.</p>
                    
                    <div class="services-list">
                        <h3>Servicios Incluidos:</h3>
                        <ul>
                            <li>Servicios de mantenimiento del hogar</li>
                            <li>Instalaciones y reparaciones menores</li>
                            <li>Asesoría en mejoras residenciales</li>
                            <li>Servicios de limpieza especializada</li>
                            <li>Jardinería y cuidado de áreas verdes</li>
                            <li>Seguridad residencial y monitoreo</li>
                        </ul>
                    </div>
                    
                    <div class="features">
                        <h3>Características Destacadas:</h3>
                        <div class="features-grid">
                            <div class="feature">
                                <span class="feature-icon">🏡</span>
                                <strong>Confort</strong>
                                <p>Mejoramos su calidad de vida</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">🔒</span>
                                <strong>Confianza</strong>
                                <p>Personal certificado y confiable</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">💚</span>
                                <strong>Cuidado</strong>
                                <p>Atención personalizada para su hogar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- División Industrial -->
    <section id="industrial" class="division-section">
        <div class="container">
            <div class="division-content">
                <div class="division-info">
                    <div class="division-header">
                        <div class="division-icon">🏭</div>
                        <h2>División Industrial</h2>
                    </div>
                    <p class="division-description">Especializada en procesos industriales complejos, nuestra División Industrial cuenta con tecnología de vanguardia y personal altamente especializado para proyectos de gran envergadura.</p>
                    
                    <div class="services-list">
                        <h3>Servicios Incluidos:</h3>
                        <ul>
                            <li>Automatización de procesos industriales</li>
                            <li>Mantenimiento de maquinaria industrial</li>
                            <li>Implementación de sistemas de control</li>
                            <li>Optimización de líneas de producción</li>
                            <li>Servicios de ingeniería especializada</li>
                            <li>Calibración y certificación de equipos</li>
                        </ul>
                    </div>
                    
                    <div class="features">
                        <h3>Características Destacadas:</h3>
                        <div class="features-grid">
                            <div class="feature">
                                <span class="feature-icon">⚙️</span>
                                <strong>Tecnología</strong>
                                <p>Equipos de última generación</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">🔬</span>
                                <strong>Precisión</strong>
                                <p>Mediciones exactas y certificadas</p>
                            </div>
                            <div class="feature">
                                <span class="feature-icon">⏱️</span>
                                <strong>Eficiencia</strong>
                                <p>Optimización de tiempos y recursos</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="division-image">
                    <img src="../assets/images/division-industrial.jpg" alt="División Industrial">
                </div>
            </div>
        </div>
    </section>

    <!-- Proceso de Trabajo -->
    <section class="content-section" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="text-center mb-5">Nuestro Proceso de Trabajo</h2>
            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Consulta Inicial</h3>
                    <p>Analizamos sus necesidades específicas y evaluamos la mejor solución para su caso.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Propuesta Personalizada</h3>
                    <p>Desarrollamos una propuesta detallada adaptada a sus requerimientos y presupuesto.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Implementación</h3>
                    <p>Ejecutamos el proyecto con nuestro equipo especializado y tecnología avanzada.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Seguimiento</h3>
                    <p>Realizamos seguimiento continuo para garantizar su total satisfacción.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Ventajas Competitivas -->
    <section class="content-section">
        <div class="container">
            <h2 class="text-center mb-5">¿Por Qué Elegirnos?</h2>
            <div class="advantages-grid">
                <div class="advantage-item">
                    <div class="advantage-icon">🏆</div>
                    <h3>Experiencia Comprobada</h3>
                    <p>Más de 15 años de experiencia en el mercado respaldando nuestros servicios.</p>
                </div>
                
                <div class="advantage-item">
                    <div class="advantage-icon">👥</div>
                    <h3>Equipo Especializado</h3>
                    <p>Personal altamente calificado y en constante capacitación.</p>
                </div>
                
                <div class="advantage-item">
                    <div class="advantage-icon">💡</div>
                    <h3>Innovación Constante</h3>
                    <p>Adoptamos las últimas tecnologías y metodologías del sector.</p>
                </div>
                
                <div class="advantage-item">
                    <div class="advantage-icon">📞</div>
                    <h3>Soporte 24/7</h3>
                    <p>Atención al cliente disponible las 24 horas del día.</p>
                </div>
                
                <div class="advantage-item">
                    <div class="advantage-icon">✅</div>
                    <h3>Garantía de Calidad</h3>
                    <p>Todos nuestros servicios están respaldados por garantía de satisfacción.</p>
                </div>
                
                <div class="advantage-item">
                    <div class="advantage-icon">💰</div>
                    <h3>Precios Competitivos</h3>
                    <p>Ofrecemos las mejores tarifas del mercado sin comprometer la calidad.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>¿Necesita alguno de nuestros servicios?</h2>
                <p>Contáctenos para recibir una cotización personalizada y sin compromiso</p>
                <div class="cta-buttons">
                    <a href="contacto.php" class="btn btn-primary">Solicitar Cotización</a>
                    <a href="instalaciones.php" class="btn btn-outline">Conocer Instalaciones</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Estilos específicos para página de Divisiones */
.intro-content {
    max-width: 800px;
    margin: 0 auto;
}

.division-section {
    padding: 80px 0;
}

.division-alternate {
    background-color: #f8f9fa;
}

.division-content {
    display: flex;
    align-items: center;
    gap: 60px;
}

.division-info {
    flex: 1;
}

.division-image {
    flex: 1;
}

.division-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: var(--shadow-hover);
}

.division-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
}

.division-icon {
    font-size: 4rem;
    background: linear-gradient(135deg, var(--primary-color), #1e3d6f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.division-header h2 {
    color: var(--primary-color);
    margin: 0;
    font-size: 2.5rem;
}

.division-description {
    font-size: 1.2rem;
    color: var(--text-light);
    margin-bottom: 30px;
    line-height: 1.7;
}

.services-list h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    font-size: 1.4rem;
}

.services-list ul {
    list-style: none;
    padding: 0;
}

.services-list li {
    padding: 8px 0 8px 25px;
    position: relative;
    color: var(--text-dark);
}

.services-list li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: var(--primary-color);
    font-weight: bold;
    font-size: 1.2rem;
}

.features {
    margin-top: 40px;
}

.features h3 {
    color: var(--primary-color);
    margin-bottom: 20px;
    font-size: 1.4rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.feature {
    text-align: center;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: var(--shadow);
}

.feature-icon {
    font-size: 2rem;
    display: block;
    margin-bottom: 10px;
}

.feature strong {
    color: var(--primary-color);
    display: block;
    margin-bottom: 5px;
}

.feature p {
    font-size: 0.9rem;
    color: var(--text-light);
    margin: 0;
}

.process-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.step {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: var(--shadow);
    position: relative;
}

.step-number {
    width: 60px;
    height: 60px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 auto 20px;
}

.step h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.advantages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.advantage-item {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.advantage-item:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.advantage-icon {
    font-size: 3rem;
    margin-bottom: 20px;
    display: block;
}

.advantage-item h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.advantage-item p {
    color: var(--text-light);
    line-height: 1.6;
}

@media (max-width: 992px) {
    .division-content {
        flex-direction: column;
        gap: 40px;
    }
    
    .division-alternate .division-content {
        flex-direction: column-reverse;
    }
    
    .division-header {
        justify-content: center;
        text-align: center;
    }
    
    .division-header h2 {
        font-size: 2.2rem;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .division-section {
        padding: 50px 0;
    }
    
    .division-header {
        flex-direction: column;
        gap: 10px;
    }
    
    .division-header h2 {
        font-size: 2rem;
    }
    
    .division-icon {
        font-size: 3rem;
    }
    
    .division-description {
        font-size: 1.1rem;
    }
    
    .division-image img {
        height: 300px;
    }
    
    .process-steps {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .advantages-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>