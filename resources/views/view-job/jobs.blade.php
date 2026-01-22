<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    @vite([
        'resources/css/css_job/main.css',
        'resources/css/css_job/filters.css',
        'resources/css/css_job/profile.css' ,

        'resources/js/js-data-job/jobs-sample.js',

        'resources/js/js-job/app.js',
        'resources/js/js-job/filters.js',
        'resources/js/js-job/jobs.js',
        'resources/js/js-job/profile.js',
        'resources/js/js-job/cv-upload.js'

        ])
</head>
<body>

    <!-- ========================================
         HEADER / NAVBAR
         ======================================== -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <h1>JobPortal</h1>
                </div>

                <!-- Barra de búsqueda principal -->
                <div class="search-bar-main">
                    <input
                        type="text"
                        id="mainSearch"
                        placeholder="Cargo, empresa, palabra clave..."
                        class="search-input"
                    >
                    <select id="locationFilter" class="location-select">
                        <option value="">Todas las ubicaciones</option>
                        <option value="Lima">Lima</option>
                        <option value="Arequipa">Arequipa</option>
                        <option value="Cusco">Cusco</option>
                        <option value="Piura">Piura</option>
                        <option value="Trujillo">Trujillo</option>
                    </select>
                    <button class="search-btn" id="searchBtn">Buscar</button>
                </div>

                <!-- Navegación derecha -->
                <nav class="header-nav">
                    <button class="notifications-btn" id="notificationsBtn">
                        <span class="icon">🔔</span>
                        <span class="badge">3</span>
                    </button>

                    <!-- Mini Perfil Dropdown -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <button class="profile-btn" id="profileBtn">
                            <img src="https://ui-avatars.com/api/?name=Juan+Perez&background=667eea&color=fff" alt="Perfil" class="profile-img">
                            <span class="profile-name">Stefano Carlitos</span>
                            <span class="icon-arrow">▼</span>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="profile-menu" id="profileMenu">
                            <div class="profile-header">
                                <img src="https://ui-avatars.com/api/?name=Juan+Perez&background=667eea&color=fff" alt="Perfil">
                                <div class="profile-info">
                                    <strong>Stefano Carlitos</strong>
                                    <span>usuario@email.com</span>
                                </div>
                            </div>
                            <ul class="profile-options">
                                <li>
                                    <a href="#" data-section="postulaciones">
                                        <span class="icon">📄</span>
                                        Mis Postulaciones
                                        <span class="count">5</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" data-section="favoritos">
                                        <span class="icon">⭐</span>
                                        Mis Favoritos
                                        <span class="count">12</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" data-section="alertas">
                                        <span class="icon">🔔</span>
                                        Notificaciones
                                        <span class="count badge-alert">3</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" data-section="cv">
                                        <span class="icon">📝</span>
                                        Mi CV
                                    </a>
                                </li>
                                <li class="divider"></li>
                                <li>
                                    <a href="#" data-section="configuracion">
                                        <span class="icon">⚙️</span>
                                        Configuración
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="logoutBtn" class="logout">
                                        <span class="icon">🚪</span>
                                        Cerrar Sesión
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- ========================================
         CONTENIDO PRINCIPAL
         ======================================== -->
    <main class="main-content">
        <div class="container">
            <div class="content-grid">

                <!-- ========================================
                     SIDEBAR IZQUIERDO - FILTROS
                     ======================================== -->
                <aside class="filters-sidebar">
                    <div class="filters-container">
                        <h3 class="filters-title">Filtros</h3>

                        <!-- Filtro: Fecha de Publicación -->
                        <div class="filter-group">
                            <h4 class="filter-heading">📅 Fecha de publicación</h4>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="urgente">
                                    <span>Urgente</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="ayer">
                                    <span>Desde ayer</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="3dias">
                                    <span>Últimos 3 días</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="semana">
                                    <span>Última semana</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="15dias">
                                    <span>Últimos 15 días</span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="fecha" value="mes">
                                    <span>Último mes</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filtro: Categoría -->
                        <div class="filter-group">
                            <h4 class="filter-heading">🏢 Categoría</h4>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="ventas">
                                    <span>Ventas</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="callcenter">
                                    <span>CallCenter/Telemercadeo</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="atencion">
                                    <span>Atención a clientes</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="almacen">
                                    <span>Almacén/Logística</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="produccion">
                                    <span>Producción/Operarios</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="categoria" value="administracion">
                                    <span>Administración/Oficina</span>
                                </label>
                            </div>
                        </div>

                        <!-- Filtro: Modalidad -->
                        <div class="filter-group">
                            <h4 class="filter-heading">💼 Modalidad</h4>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="checkbox" name="modalidad" value="presencial">
                                    <span>Presencial</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="modalidad" value="remoto">
                                    <span>Remoto</span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" name="modalidad" value="hibrido">
                                    <span>Híbrido</span>
                                </label>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="filter-actions">
                            <button class="btn-clear-filters" id="clearFilters">Limpiar filtros</button>
                        </div>
                    </div>
                </aside>

                <!-- ========================================
                     ÁREA PRINCIPAL - OFERTAS LABORALES
                     ======================================== -->
                <section class="jobs-section">

                    <!-- Header de resultados -->
                    <div class="jobs-header">
                        <div class="results-info">
                            <h2 id="resultsCount">50,006 ofertas encontradas</h2>
                        </div>
                        <div class="sort-options">
                            <label for="sortBy">Ordenar por:</label>
                            <select id="sortBy">
                                <option value="relevancia">Relevancia</option>
                                <option value="fecha">Más recientes</option>
                                <option value="salario">Salario</option>
                            </select>
                        </div>
                    </div>

                    <!-- Lista de ofertas laborales -->
                    <div class="jobs-list" id="jobsList">
                        Las ofertas se generarán dinámicamente con JavaScript
                        Ejemplo de estructura de una oferta:

                        <article class="job-card" data-job-id="1">
                            <div class="job-badges">
                                <span class="badge urgente">URGENTE</span>
                                <span class="badge nuevo">NUEVO</span>
                            </div>
                            <div class="job-main">
                                <div class="job-company-logo">
                                    <img src="logo.png" alt="Empresa">
                                </div>
                                <div class="job-info">
                                    <h3 class="job-title">Vendedor de Campo</h3>
                                    <p class="job-company">RETAIL S.A.C.</p>
                                    <div class="job-meta">
                                        <span class="meta-item">📍 Lima, Lima</span>
                                        <span class="meta-item">💰 S/. 1,500.00</span>
                                        <span class="meta-item">🕒 Hace 2 horas</span>
                                    </div>
                                </div>
                            </div>
                            <div class="job-actions">
                                <button class="btn-save">⭐ Guardar</button>
                                <button class="btn-apply">📄 Aplicar</button>
                            </div>

                            Detalles expandibles (oculto por defecto)
                            <div class="job-details" style="display: none;">
                                <div class="job-description">
                                    <h4>Descripción del puesto</h4>
                                    <p>Importante empresa del sector retail...</p>
                                </div>
                                <div class="job-requirements">
                                    <h4>Requisitos</h4>
                                    <ul>
                                        <li>Experiencia mínima 1 año</li>
                                        <li>Secundaria completa</li>
                                    </ul>
                                </div>
                            </div>
                        </article>

                    </div>

                    <!-- Botón cargar más -->
                    <div class="load-more-container">
                        <button class="btn-load-more" id="loadMoreJobs">
                            Cargar más ofertas
                            <span class="icon">▼</span>
                        </button>
                    </div>

                    <!-- Mensaje cuando no hay resultados -->
                    <div class="no-results" id="noResults" style="display: none;">
                        <div class="no-results-content">
                            <span class="icon">🔍</span>
                            <h3>No se encontraron ofertas</h3>
                            <p>Intenta ajustar tus filtros de búsqueda</p>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- ========================================
         MODAL DE APLICACIÓN (con CV Upload)
         ======================================== -->
    <div class="modal" id="applyModal">
        <div class="modal-overlay" id="modalOverlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Aplicar a la oferta</h3>
                <button class="modal-close" id="closeModal">✕</button>
            </div>
            <div class="modal-body">
                <!-- Información de la oferta seleccionada -->
                <div class="apply-job-info" id="applyJobInfo">
                    <!-- Se llenará dinámicamente -->
                </div>

                <!-- Componente de carga de CV (integrado) -->
                <div class="cv-upload-section">
                    <h4>Sube tu CV</h4>
                    <p class="subtitle">Formatos aceptados: PDF, DOC, DOCX (máx. 5MB)</p>

                    <!-- Área de carga -->
                    <div class="upload-area" id="uploadArea">
                        <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <p class="upload-text">
                            <strong>Haz clic para seleccionar</strong> o arrastra tu CV aquí
                        </p>
                        <input type="file" id="cvFileInput" accept=".pdf,.doc,.docx">
                    </div>

                    <!-- Vista previa del archivo -->
                    <div class="file-preview" id="cvFilePreview" style="display: none;">
                        <div class="file-info">
                            <svg class="file-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <div class="file-details">
                                <p class="file-name" id="cvFileName"></p>
                                <p class="file-size" id="cvFileSize"></p>
                            </div>
                            <button class="remove-btn" id="removeCvBtn">✕</button>
                        </div>

                        <!-- Barra de progreso -->
                        <div class="progress-container" id="cvProgressContainer" style="display: none;">
                            <div class="progress-bar">
                                <div class="progress-fill" id="cvProgressFill"></div>
                            </div>
                            <p class="progress-text" id="cvProgressText">0%</p>
                        </div>
                    </div>

                    <!-- Mensaje de error/éxito -->
                    <div class="message" id="cvMessage"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelApply">Cancelar</button>
                <button class="btn-submit" id="submitApplication">Enviar Postulación</button>
            </div>
        </div>
    </div>

    <!-- ========================================
         SECCIONES DE PERFIL (Mis Postulaciones, Favoritos, etc.)
         ======================================== -->
    <section class="profile-section" id="postulacionesSection" style="display: none;">
        <div class="container">
            <div class="section-header">
                <h2>📄 Mis Postulaciones</h2>
                <button class="close-section">✕</button>
            </div>
            <div class="section-content">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </section>

    <section class="profile-section" id="favoritosSection" style="display: none;">
        <div class="container">
            <div class="section-header">
                <h2>⭐ Mis Favoritos</h2>
                <button class="close-section">✕</button>
            </div>
            <div class="section-content">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </section>

    <!-- ========================================
         SCRIPTS
         ======================================== -->
        <script>
            // DEBUG: Verificar estado del DOM
            document.addEventListener('DOMContentLoaded', () => {
                 console.log("----------------views/view-job/jobs.blade.php-------------------")
                console.log('🔍 DEBUG - Verificando DOM:');
                console.log('Inputs fecha:', document.querySelectorAll('input[name="fecha"]').length);
                console.log('Inputs categoria:', document.querySelectorAll('input[name="categoria"]').length);
                console.log('Inputs modalidad:', document.querySelectorAll('input[name="modalidad"]').length);

                // Probar un listener directo
                const testInput = document.querySelector('input[name="fecha"]');
                if (testInput) {
                    testInput.addEventListener('change', () => {
                        console.log('✅ Listener directo funciona');
                    });
                } else {
                    console.error('❌ No se encontró ningún input con name="fecha"');
                }
                console.log("----------------views/view-job/jobs.blade.php-------------------")
            });
        </script>
</body>
</html>
