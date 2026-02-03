<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.1/css/all.min.css">

    <!-- Vite Assets -->
    @vite([
    'resources/css/css_job/main.css',
    'resources/css/css_job/filters.css',
    'resources/css/css_job/profile.css',

    'resources/js/js-data-job/jobs-sample.js',

    'resources/js/js-job/app.js',
    'resources/js/js-job/filters.js',
    'resources/js/js-job/jobs.js',
    'resources/js/js-job/jobs-info.js',
    'resources/js/js-job/profile.js',
    'resources/js/js-job/cv-upload.js'
    ])
    
    <style>
        /* Variables CSS */
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        body {
            padding-top: 60px;
        }
    </style>
</head>

<body>

    <!-- ========================================
         HEADER / NAVBAR - ESTILO COMPACTO
         ======================================== -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a class="navbar-brand" href="/" style="min-width: 200px;">
                    <img src="img/executivesearch.png" width="180" height="45" class="d-inline-block align-top" alt="">
                </a>

                <!-- Menú de navegación - Centro -->
                <nav style="flex: 1; display: flex; justify-content: center;">
                    <ul style="list-style: none; display: flex; gap: 1.5rem; margin: 0; padding: 0; align-items: center; flex-wrap: nowrap;">
                        <li><a href="/#" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">INICIO</a></li>
                        <li><a href="/#nosotros" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">NOSOTROS</a></li>
                        <li><a href="/#metodologia" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">METODOLOGÍA</a></li>
                        <li><a href="/#diferencia" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">¿QUÉ NOS DIFERENCIA?</a></li>
                        <li><a href="/#contacto" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">CONTACTO</a></li>
                        <li><a href="{{ route('jobs.index') }}" style="color: #3b82f6; text-decoration: none; font-weight: 600; font-size: 0.85rem; white-space: nowrap;">TRABAJOS</a></li>
                    </ul>
                </nav>

                <!-- Navegación derecha -->
                <nav class="header-nav" style="gap: 1rem; flex-shrink: 0;">
                    @if (Route::has('login'))
                        @auth
                            <!-- Dropdown de perfil -->
                            <div class="profile-dropdown" id="profileDropdown" style="position: relative;">
                                <button class="profile-btn" id="profileBtn" style="color: var(--gray-700); font-size: 0.85rem;">
                                    <span class="profile-name">{{ Auth::user()->name }}</span>
                                    <span class="icon-arrow">▼</span>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="profile-menu" id="profileMenu">
                                    <div class="profile-header">
                                        <img src="img/AA1C6n0P.png" alt="Perfil">
                                        <div class="profile-info">
                                            <strong>{{ Auth::user()->name }}</strong>
                                            <span>{{ Auth::user()->email }}</span>
                                        </div>
                                    </div>
                                    <ul class="profile-options">
                                        <li>
                                            <a href="#" data-section="postulaciones">
                                                Mis Postulaciones
                                                <span class="count">0</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" data-section="favoritos">
                                                Mis Favoritos
                                                <span class="count">0</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('notificaciones') }}">
                                                Mis alertas
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('chat.app') }}">
                                                Mi CV con IA
                                            </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="{{ route('profile.edit') }}">
                                                Actualizar mis datos
                                            </a>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                                @csrf
                                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                                    Cerrar Sesión
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @else
                            <!-- Login/Registro para usuarios no autenticados -->
                            <a href="{{ route('login') }}" class="profile-btn" style="font-size: 0.85rem; padding: 0.4rem 0.6rem;">
                                <span class="profile-name">Iniciar sesión</span>
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="profile-btn" style="background: #3b82f6; color: white; border: none; font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                    <span class="profile-name" style="color: white;">Regístrate</span>
                                </a>
                            @endif
                        @endauth
                    @endif
                    
                    <!-- Redes sociales -->
                    <div style="display: flex; gap: 0.8rem; align-items: center;">
                        <a href="https://www.facebook.com/ibgcorpoficial/" title="Síguenos en Facebook" style="color: white; font-size: 1rem;">
                            <span class="fab fa-facebook"></span>
                        </a>
                        <a href="https://www.linkedin.com/company/corporacion-ibgroup/" title="Síguenos en LinkedIn" style="color: white; font-size: 1rem;">
                            <span class="fab fa-linkedin-in"></span>
                        </a>
                        <a href="https://twitter.com/IBGroupConsulto" title="Síguenos en Twitter" style="color: white; font-size: 1rem;">
                            <span class="fab fa-twitter"></span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </header>











                </div>
            </div>
        </nav>


    </header>

    <!-- ========================================
         CONTENIDO PRINCIPAL - LAYOUT 2 COLUMNAS
         ======================================== -->
    <main class="main-content">
        <div class="container">
            <div class="content-grid">

                <!-- ========================================
                     COLUMNA IZQUIERDA: Filtros + Ofertas
                     ======================================== -->
                <div>

                    <!-- FILTROS HORIZONTALES CON DROPDOWNS -->
                    <aside class="filters-sidebar">
                        <h3 class="filters-title">Filtrar por:</h3>

                        <div style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">

                            <div class="filters-container" style="flex: 1;">

                                <!-- Filtro: Ubicación -->
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterUbicacion">Ubicación</label>
                                    <select id="filterUbicacion" class="filter-select">
                                        <option value="">Todas</option>
                                        <option value="Lima">Lima</option>
                                        <option value="Arequipa">Arequipa</option>
                                        <option value="Cusco">Cusco</option>
                                        <option value="Piura">Piura</option>
                                        <option value="Trujillo">Trujillo</option>
                                    </select>
                                </div>

                                <!-- Filtro: Área -->
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterArea">Área</label>
                                    <select id="filterArea" class="filter-select">
                                        <option value="">Todas</option>
                                        <option value="ventas">Ventas</option>
                                        <option value="callcenter">CallCenter/Telemercadeo</option>
                                        <option value="atencion">Atención a clientes</option>
                                        <option value="almacen">Almacén/Logística</option>
                                        <option value="produccion">Producción/Operarios</option>
                                        <option value="administracion">Administración/Oficina</option>
                                    </select>
                                </div>

                                <!-- Filtro: Tipo de empleo -->
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterTipo">Empleo</label>
                                    <select id="filterTipo" class="filter-select">
                                        <option value="">Todos</option>
                                        <option value="Tiempo completo">Tiempo completo</option>
                                        <option value="Part-time">Part-time</option>
                                        <option value="Freelance">Freelance</option>
                                        <option value="Practica">Práctica</option>
                                    </select>
                                </div>

                                <!-- Filtro: Modalidad -->
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterModalidad">Modalidad</label>
                                    <select id="filterModalidad" class="filter-select">
                                        <option value="">Todas</option>
                                        <option value="Presencial">Presencial</option>
                                        <option value="Remoto">Remoto</option>
                                        <option value="Híbrido">Híbrido</option>
                                    </select>
                                </div>

                            </div>

                            <!-- Botón Borrar todo - EN LA MISMA FILA -->
                            <div class="filter-actions">
                                <button class="btn-clear-filters" id="clearFilters">Borrar todo</button>
                            </div>

                        </div>
                    </aside>

                    <!-- OFERTAS LABORALES -->
                    <section class="jobs-section">

                        <!-- Header de resultados (oculto en CSS) -->
                        <div class="jobs-header">
                            <div class="results-info">
                                <h2 id="resultsCount">0 ofertas encontradas</h2>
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
                            <!-- Las ofertas se generarán dinámicamente con JavaScript -->
                        </div>

                        <!-- Mensaje cuando no hay resultados -->
                        <div class="no-results" id="noResults" style="display: none;">
                            <div class="no-results-content">
                                <span class="icon">🔍</span>
                                <h3>No se encontraron ofertas</h3>
                                <p>Intenta ajustar tus filtros de búsqueda</p>
                            </div>
                        </div>

                        <!-- Botón cargar más -->
                        <div class="load-more-container">
                            <button class="btn-load-more" id="loadMoreJobs">
                                Cargar más ofertas
                                <span class="icon">▼</span>
                            </button>
                        </div>
                    </section>

                </div>

                <!-- ========================================
                     COLUMNA DERECHA: Información Dinámica
                     ======================================== -->

                <div style="display: flex; align-items: flex-start; gap: 20px; min-height: 100vh;">
                    <main style="flex: 1;"> </main>
                    <aside id="infoSidebar" class="info-sidebar" style="width: 350px;">

                        <!-- Logo de la Empresa -->
                        <img src="img/IBGroup.png"
                            alt="Logo Empresa"
                            class="company-logo">


                        <!-- Nombre de la Empresa -->
                        <h2 class="company-name">Explora Nuestras Ofertas Laborales</h2>
                        <p class="company-subtitle">
                            Como parte de nuestro compromiso con la excelencia,
                            hemos habilitado esta sección de ofertas laborales para profesionales de alto impacto en búsqueda de
                            un nuevo desafío en sectores de infraestructura o tecnología.
                        </p>

                        <!-- Acciones principales -->
                        <div class="info-sidebar-actions">
                            <button id="btnSubirCVGeneral" class="btn-primary-sidebar" style="border: none; width: 100%; display: block; text-align: center;">
                                Subir CV a base general
                            </button>
                            <button class="btn-secondary-sidebar" onclick="alert('Función de compartir')">Compartir</button>
                        </div>

                        <!-- Preguntas frecuentes -->
                        <div class="info-sidebar-section">
                            <h4>Preguntas frecuentes</h4>
                            <ul>
                                <li><a href="#" onclick="alert('¿Cómo me postulo?')">¿Cómo me postulo?</a></li>
                                <li><a href="#" onclick="alert('Actualiza tu perfil')">Actualiza tu perfil</a></li>
                                <li><a href="#" onclick="alert('Recomendaciones')">Recomendaciones</a></li>
                                <li><a href="#" onclick="alert('Contacto con soporte')">Contacto con soporte</a></li>
                            </ul>
                        </div>

                    </aside>
                </div>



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
                <button class="btn-submit" id="submitApplication" disabled>Enviar Postulación</button>
            </div>
        </div>
    </div>

    <!-- ========================================
         SECCIONES DE PERFIL (Postulaciones, Favoritos)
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
         FOOTER (OPCIONAL)
         ======================================== -->
    <footer class="main-footer" style="background: #1f2937; color: white; padding: 3rem 0; margin-top: 4rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem;">JobPortal</h3>
                    <p style="color: #9ca3af; font-size: 0.875rem;">
                        Tu directorio de empleos. Encuentra y conecta con las mejores oportunidades laborales.
                    </p>
                </div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 1rem;">Enlaces Rápidos</h4>
                    <ul style="list-style: none; padding: 0; color: #9ca3af; font-size: 0.875rem;">
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Acerca de</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Contacto</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Términos de Uso</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Privacidad</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 1rem;">Contacto</h4>
                    <ul style="list-style: none; padding: 0; color: #9ca3af; font-size: 0.875rem;">
                        <li style="margin-bottom: 0.5rem;">Email: info@jobportal.com</li>
                        <li style="margin-bottom: 0.5rem;">Teléfono: +51 999 888 777</li>
                        <li style="margin-bottom: 0.5rem;">Dirección: Lima, Perú</li>
                    </ul>
                </div>
            </div>
            <div style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 1.5rem; text-align: center; color: #6b7280; font-size: 0.875rem;">
                <p>&copy; 2025 JobPortal. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- ========================================
         SCRIPT DE DEBUG (TEMPORAL)
         ======================================== -->
    <script>
        // Dropdown de perfil
        const profileDropdown = document.getElementById('profileDropdown');
        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');

        if (profileBtn && profileDropdown) {
            profileBtn.addEventListener('click', (e) => {
                e.preventDefault();
                profileDropdown.classList.toggle('active');
            });

            // Cerrar dropdown cuando se hace click fuera
            document.addEventListener('click', (e) => {
                if (!profileDropdown.contains(e.target)) {
                    profileDropdown.classList.remove('active');
                }
            });
        }

        // DEBUG: Verificar estado del DOM
        document.addEventListener('DOMContentLoaded', () => {
            console.log('----------------views/view-job/jobs.blade.php-------------------');
            console.log('🔍 DEBUG - Verificando DOM:');
            console.log('Filtro Ubicación:', !!document.getElementById('filterUbicacion'));
            console.log('Filtro Área:', !!document.getElementById('filterArea'));
            console.log('Filtro Tipo:', !!document.getElementById('filterTipo'));
            console.log('Filtro Modalidad:', !!document.getElementById('filterModalidad'));

            // Verificar que los dropdowns existan
            const filterUbicacion = document.getElementById('filterUbicacion');
            if (filterUbicacion) {
                console.log('✅ Dropdown Ubicación encontrado');
            } else {
                console.error('❌ No se encontró dropdown de Ubicación');
            }

            console.log('----------------views/view-job/jobs.blade.php-------------------');
        });
    </script>

</body>

</html>
