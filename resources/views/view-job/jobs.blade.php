<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    <!-- estado de autenticacion -->
    <script>
        window.isAuthenticated = {{auth() -> check() ? 'true' : 'false'}};
    </script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css',
     'resources/css/css_job/main.css',
     'resources/css/css_job/filters.css',
     'resources/css/css_job/profile.css',

     'resources/js/app.js',
     'resources/js/bootstrap.js',
     'resources/js/js-job/app.js',
     'resources/js/js-job/iniciador.js',
      'resources/js/js-job/filters.js',
      'resources/js/js-job/jobs.js',
      'resources/js/js-job/jobs-info.js',
      'resources/js/js-job/profile.js',
      'resources/js/js-job/cv-upload.js'])
</head>

<body>

    <!-- ========================================
         HEADER / NAVBAR - ESTILO MANDOMEDIO
         ======================================== -->
    <header class="main-header">
        <nav class="navbar fixed-top navbar-expand-lg navbar-dark scrolling-navbar" style="background-color:#071e40;">
            <div class="container">
                <div class="header-content">
                    <!-- Logo -->
                    <a class="navbar-brand" href="/"><img src="img/executivesearch.png" width="185"
                            height="50" class="d-inline-block align-top" alt=""></a>


                    <!-- Menú de navegación - Centro -->
                    <nav class="hidden lg:flex" style="flex: 1; justify-content: center;">
                        <ul
                            style="list-style: none; display: flex; gap: 1.5rem; margin: 0; padding: 0; align-items: center; flex-wrap: nowrap;">
                            <li><a href="{{ url('/') }}"
                                    style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">INICIO</a>
                            </li>

                            <li><a href="{{ url('/#nosotros') }}"
                                    style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">NOSOTROS</a>
                            </li>

                            <li><a href="{{ url('/#metodologia') }}"
                                    style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">METODOLOGÍA</a>
                            </li>

                            <li><a href="{{ url('/#diferencia') }}"
                                    style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">¿QUÉ
                                    NOS DIFERENCIA?</a></li>

                            <li><a href="{{ url('/#contacto') }}"
                                    style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">CONTACTO</a>
                            </li>

                            <li><a href="{{ route('usuarioName') }}"
                                    style="color: #3b82f6; text-decoration: none; font-weight: 600; font-size: 0.85rem; white-space: nowrap;">TRABAJOS</a>
                            </li>
                        </ul>
                    </nav>





                    @if (Route::has('login'))

                    <nav class="flex items-center justify-end gap-4">
                        @auth


                        <!-- Navegación derecha -->
                        <nav class="header-nav">
                            <button class="notifications-btn" id="notificationsBtn">

                            </button>

                            <!-- Mini Perfil Dropdown -->
                            <div class="profile-dropdown" id="profileDropdown">
                                <button class="profile-btn" id="profileBtn">
                                    <span class="profile-name">Hola {{ Auth::user()->name }}</span>
                                    <span class="icon-arrow">▼</span>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="profile-menu" id="profileMenu">
                                    <div class="profile-header">
                                        <img src="img\AA1C6n0P.png" alt="Perfil">
                                        <div class="profile-info">
                                            <strong>{{ Auth::user()->name }}</strong>
                                            <span>{{ Auth::user()->email }}</span>
                                        </div>
                                    </div>


                                    <ul class="profile-options">

                                        @if (Auth::user()->rol == 1 || Auth::user()->rol == 2)
                                        <li>
                                            <x-dropdown-link :href="route('administradorName')">
                                                {{ __('Publicar Trabajo') }}
                                            </x-dropdown-link>
                                        </li>
                                        @else
                                        <li>
                                            <x-dropdown-link :href="route('pregunta')">
                                                {{ __('¿Desea publicar?') }}
                                            </x-dropdown-link>
                                        </li>
                                        @endif

                                        @if (Auth::user()->rol == 1)
                                        <li>
                                            <x-dropdown-link :href="route('gerenciaName')">
                                                {{ __('Gerencia') }}
                                            </x-dropdown-link>
                                        </li>
                                        @else
                                        @endif





                                        <li class="divider"></li>
                                        <li>
                                            <x-dropdown-link :href="route('profile.edit')">
                                                {{ __('Actualizar mi Login') }}
                                            </x-dropdown-link>

                                        </li>
                                        <li>
                                            <x-dropdown-link :href="route('actualizarDatos')">
                                                {{ __('Actualizar mis datos') }}
                                            </x-dropdown-link>

                                        </li>
                                        <li>
                                            <x-dropdown-link :href="route('actualizarCV')">
                                                {{ __('Actualizar mi CV') }}
                                            </x-dropdown-link>

                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf

                                                <x-dropdown-link :href="route('logout')"
                                                    onclick="event.preventDefault();
                                                                        this.closest('form').submit();">
                                                    {{ __('Cerrar Sesión') }}
                                                </x-dropdown-link>
                                            </form>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                        </nav>
                        @else
                        <a href="{{ route('login') }}">
                            <span class="profile-btn">Iniciar sesión</span>
                        </a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="profile-btn">
                            Regístrate
                        </a>
                        @endif
                        @endauth
                    </nav>
                    @endif



                </div>
            </div>
        </nav>


    </header>

    <!-- ========================================
         CONTENIDO PRINCIPAL - LAYOUT 2 COLUMNAS
         ======================================== -->
    <main class="main-content">
        <div class="container">
            <div class="content-grid-responsive">

                <!-- ========================================
                     COLUMNA IZQUIERDA: Filtros + Ofertas
                     ======================================== -->
                <div>

                    <!-- FILTROS HORIZONTALES CON DROPDOWNS -->
                    <aside class="filters-sidebar">
                        <h3 class="filters-title">Filtrar por:</h3>

                        <div style="display: flex; gap: 1.5rem; align-items: flex-end; flex-wrap: wrap;">

                            <div class="filters-container">
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterUbicacion">Ubicación</label>
                                    <select id="filterUbicacion" class="filter-select">
                                        <option value="">Todas</option>
                                        <option value="Amazonas">Amazonas</option>
                                        <option value="Ancash">Áncash</option>
                                        <option value="Apurimac">Apurímac</option>
                                        <option value="Arequipa">Arequipa</option>
                                        <option value="Ayacucho">Ayacucho</option>
                                        <option value="Cajamarca">Cajamarca</option>
                                        <option value="Callao">Callao</option>
                                        <option value="Cusco">Cusco</option>
                                        <option value="Huancavelica">Huancavelica</option>
                                        <option value="Huanuco">Huánuco</option>
                                        <option value="Ica">Ica</option>
                                        <option value="Junin">Junín</option>
                                        <option value="La Libertad">La Libertad</option>
                                        <option value="Lambayeque">Lambayeque</option>
                                        <option value="Lima">Lima</option>
                                        <option value="Loreto">Loreto</option>
                                        <option value="Madre de Dios">Madre de Dios</option>
                                        <option value="Moquegua">Moquegua</option>
                                        <option value="Pasco">Pasco</option>
                                        <option value="Piura">Piura</option>
                                        <option value="Puno">Puno</option>
                                        <option value="San Martin">San Martín</option>
                                        <option value="Tacna">Tacna</option>
                                        <option value="Tumbes">Tumbes</option>
                                        <option value="Ucayali">Ucayali</option>
                                    </select>
                                </div>

                                <div class="filter-group">
                                    <label class="filter-heading" for="filterArea">Área</label>
                                    <select id="filterArea" class="filter-select">
                                        <option value="">Todas las áreas</option>
                                        <option value="ventas">Ventas</option>
                                        <option value="callcenter">CallCenter/Telemercadeo</option>
                                        <option value="atencion">Atención a clientes</option>
                                        <option value="almacen">Almacén/Logística</option>
                                        <option value="produccion">Producción/Operarios</option>
                                        <option value="administracion">Administración/Oficina</option>
                                    </select>
                                </div>

                                <div class="filter-group">
                                    <label class="filter-heading" for="filterTipo">Tipo de Empleo</label>
                                    <select id="filterTipo" class="filter-select">
                                        <option value="">Todos los tipos</option>
                                        <option value="tiempo_completo">Tiempo Completo</option>
                                        <option value="medio_tiempo">Medio Tiempo</option>
                                    </select>
                                </div>

                                <div class="filter-group">
                                    <label class="filter-heading" for="filterModalidad">Modalidad</label>
                                    <select id="filterModalidad" class="filter-select">
                                        <option value="">Todas las modalidades</option>
                                        <option value="presencial">Presencial</option>
                                        <option value="remoto">Remoto</option>
                                        <option value="hibrido">Híbrido</option>
                                    </select>
                                </div>
                            </div>

                            <div class="filter-actions">
                                <button class="btn-clear-filters" id="clearFilters">Limpiar filtros</button>

                                @auth
                                @if (Auth::user()->email === 'mendozajhunior90@gmail.com' || (isset(Auth::user()->rol_id) && Auth::user()->rol_id == 1))
                                <a href="{{ route('exportar.postulaciones') }}" title="Descargar Reporte Excel"
                                    style="background: #10b981; color: white; padding: 0 1.25rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; height: 44px; border: 1px solid #10b981; transition: all 0.15s;">
                                    Reporte Excel
                                </a>
                                @endif
                                @endauth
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

                <!--========================================
                        COLUMNA DERECHA: Información Dinámica
                    ======================================== -->
                <aside id="infoSidebar" class="info-sidebar hidden lg:block">



                    <!-- Logo de la Empresa -->
                    <img src="img/IBGroup.png" alt="Logo Empresa" class="company-logo">


                    <!-- Nombre de la Empresa -->
                    <h2 class="company-name">Explora Nuestras Ofertas Laborales</h2>
                    <p class="company-subtitle">
                        Como parte de nuestro compromiso con la excelencia,
                        hemos habilitado esta sección de ofertas laborales para profesionales de alto impacto en
                        búsqueda de
                        un nuevo desafío en sectores de infraestructura o tecnología.
                    </p>

                    <!-- Acciones principales -->
                    <div class="info-sidebar-actions">
                        <button id="btnSubirCVGeneral" class="btn-primary-sidebar"
                            {{ auth()->check() ? '' : 'disabled' }}
                            style="border: none; width: 100%; display: block; text-align: center; {{ auth()->check() ? '' : 'opacity: 0.5; cursor: not-allowed;' }}">
                            {{ auth()->check() ? 'Subir CV a base general' : 'Inicia sesión para subir CV' }}
                        </button>
                        <button class="btn-secondary-sidebar">Compartir</button>
                    </div>

                    <!-- Preguntas frecuentes -->
                    <div class="info-sidebar-section">
                        <h4>Preguntas frecuentes</h4>

                        <div class="faq-accordion">
                            <!-- FAQ 1 -->
                            <div class="faq-item">
                                <button class="faq-question" type="button">
                                    <span>¿Cómo me postulo?</span>
                                    <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20"
                                        fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <div class="faq-answer">
                                    <p><strong>Postular es rápido y sencillo.</strong></p>
                                    <p>Solo debes ingresar a la oferta laboral de tu interés y hacer clic en el
                                        botón <strong>"Quiero postular"</strong>. Asegúrate de que tu perfil esté
                                        completo y actualizado, ya que la información registrada será la que revisen
                                        las empresas.</p>
                                </div>
                            </div>

                            <!-- FAQ 2 -->
                            <div class="faq-item">
                                <button class="faq-question" type="button">
                                    <span>Actualiza tu perfil</span>
                                    <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20"
                                        fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <div class="faq-answer">
                                    <p><strong>Mantener tu perfil actualizado aumenta tus oportunidades
                                            laborales.</strong></p>
                                    <p>Puedes editar tu información personal, experiencia, estudios y habilidades en
                                        cualquier momento desde la sección <strong>"Actualizar mis datos"</strong>.
                                    </p>
                                    <p>Un perfil completo y actualizado permite a los reclutadores conocerte mejor y
                                        contactarte para oportunidades acordes a tu perfil.</p>
                                </div>
                            </div>

                            <!-- FAQ 3 -->
                            <div class="faq-item">
                                <button class="faq-question" type="button">
                                    <span>Recomendaciones</span>
                                    <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20"
                                        fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <div class="faq-answer">
                                    <p><strong>Para mejorar tus posibilidades de ser seleccionado:</strong></p>
                                    <ul>
                                        <li>Completa todos los campos de tu perfil.</li>
                                        <li>Describe claramente tu experiencia y habilidades.</li>
                                        <li>Revisa que tu información de contacto sea correcta.</li>
                                        <li>Postula solo a vacantes que se ajusten a tu perfil profesional.</li>
                                    </ul>
                                    <p>Un perfil bien estructurado y honesto genera mayor confianza en los
                                        empleadores.</p>
                                </div>
                            </div>

                            <!-- FAQ 4 -->
                            <div class="faq-item">
                                <button class="faq-question" type="button">
                                    <span>Contacto con soporte</span>
                                    <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20"
                                        fill="none">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <div class="faq-answer">
                                    <p><strong>Si tienes dudas o presentas algún inconveniente con la plataforma,
                                            nuestro equipo de soporte está disponible para ayudarte.</strong></p>
                                    <p>Puedes contactarnos a través del siguiente correo: <a
                                            href="mailto:info@jobportal.com"
                                            style="color: #1e3a8a; text-decoration: underline;">info@jobportal.com</a>
                                    </p>
                                    <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una
                                        solución clara y efectiva.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </aside>

            </div>

        </div>

    </main>

    <!-- ========================================
         MODAL DE DETALLES DEL TRABAJO PARA MOVIL
         ======================================== -->
    <div class="modal" id="jobDetailModal" style="display: none;">
        <div class="modal-overlay" id="jobDetailOverlay"></div>
        <div class="modal-content" style="max-height: 90vh; overflow-y: auto;">
            <div class="modal-header">
                <h3>Detalle del Trabajo</h3>
                <button class="modal-close" id="closeJobDetailModal">✕</button>
            </div>
            <div class="modal-body" id="jobDetailModalBody">
                <!-- Se llenará dinámicamente con el contenido del trabajo -->
            </div>
        </div>
    </div>

    <!-- ========================================
         MODAL DE APLICACION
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                <h2>Mis Favoritos</h2>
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
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Acerca de</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Contacto</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Términos de Uso</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Privacidad</a></li>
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
            <div
                style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 1.5rem; text-align: center; color: #6b7280; font-size: 0.875rem;">
                <p>&copy; 2025 JobPortal. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

</body>

</html>
