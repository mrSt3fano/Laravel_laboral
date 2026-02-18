<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    <script>
        window.isAuthenticated = {{auth()->check() ? 'true' : 'false'}};
    </script>

    @vite([
        'resources/css/app.css',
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
        'resources/js/js-job/profile.js'
    ])
</head>

<body>

    <nav x-data="{ open: false }" class="sticky top-0 z-50 w-full shadow-md transition-all duration-300"
        style="background-color:#071e40;">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <div class="flex shrink-0 items-center">
                    <a class="navbar-brand" href="{{ route('index') }}">
                        <img src="{{ asset('img/executivesearch.png') }}" width="185" height="50"
                            class="d-inline-block align-top" alt="Logo">
                    </a>
                </div>

                <div class="hidden sm:flex flex-1 justify-center">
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
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="block px-4 py-2 text-xs text-gray-400 border-b border-gray-100">
                                    <strong>{{ Auth::user()->name }}</strong><br>
                                    <span>{{ Auth::user()->email }}</span>
                                </div>

                                @if (Auth::user()->rol == 1 || Auth::user()->rol == 2)
                                    <x-dropdown-link :href="route('administradorName')">{{ __('Publicar') }}</x-dropdown-link>
                                @else
                                    <x-dropdown-link :href="route('pregunta')">{{ __('¿Desea publicar?') }}</x-dropdown-link>
                                @endif

                                @if (Auth::user()->rol == 1)
                                    <x-dropdown-link :href="route('gerenciaName')">{{ __('Gerencia') }}</x-dropdown-link>
                                @endif

                                <div class="border-t border-gray-100"></div>
                                <x-dropdown-link
                                    :href="route('profile.edit')">{{ __('Actualizar mi Login') }}</x-dropdown-link>
                                <x-dropdown-link
                                    :href="route('actualizarDatos')">{{ __('Actualizar mis Datos') }}</x-dropdown-link>
                                <x-dropdown-link
                                    :href="route('actualizarCV')">{{ __('Actualizar mi CV') }}</x-dropdown-link>

                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Cerrar Sesión') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <div class="space-x-4">
                            <a href="{{ route('login') }}"
                                class="text-white text-sm font-medium hover:text-blue-400">Iniciar sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Regístrate</a>
                            @endif
                        </div>
                    @endauth
                </div>

                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="url('/')">{{ __('INICIO') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('usuarioName')">{{ __('TRABAJOS') }}</x-responsive-nav-link>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="content-grid-responsive">

                <div>
                    <aside class="filters-sidebar">
                        <h3 class="filters-title">Filtrar por:</h3>
                        <div>
                            <div class="filters-container">
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterUbicacion">Ubicación</label>
                                    <select id="filterUbicacion" class="filter-select">
                                        <option value="">Todas</option>
                                        <option value="Amazonas">Amazonas</option>
                                        <option value="Lima">Lima</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterArea">Área</label>
                                    <select id="filterArea" class="filter-select">
                                        <option value="">Todas las áreas</option>
                                        <option value="ventas">Ventas</option>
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
                                    </select>
                                </div>
                            </div>

                            <div class="filter-actions">
                                <button class="btn-clear-filters" id="clearFilters">Limpiar filtros</button>
                                @auth
                                    @if (Auth::user()->email === 'mendozajhunior90@gmail.com' || (isset(Auth::user()->rol_id) && Auth::user()->rol_id == 1))
                                        <a href="{{ route('exportar.postulaciones') }}" class="btn-excel"
                                            style="background: #10b981; color: white; padding: 0 1.25rem; border-radius: 8px; text-decoration: none; font-size: 0.875rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; height: 44px;">Reporte
                                            Excel</a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </aside>

                    <section class="jobs-section">
                        <div class="jobs-header">
                            <div class="results-info">
                                <h2 id="resultsCount">0 ofertas encontradas</h2>
                            </div>
                            <div class="sort-options">
                                <label for="sortBy">Ordenar por:</label>
                                <select id="sortBy">
                                    <option value="relevancia">Relevancia</option>
                                    <option value="fecha">Más recientes</option>
                                </select>
                            </div>
                        </div>
                        <div class="jobs-list" id="jobsList"></div>
                        <div class="no-results" id="noResults" style="display: none;">
                            <div class="no-results-content">
                                <h3>No se encontraron ofertas</h3>
                            </div>
                        </div>
                        <div class="load-more-container">
                            <button class="btn-load-more" id="loadMoreJobs">Cargar más ofertas</button>
                        </div>
                    </section>
                </div>

                <aside id="infoSidebar" class="info-sidebar hidden lg:block">
                    <img src="img/IBGroup.png" alt="Logo Empresa" class="company-logo">
                    <h2 class="company-name">Explora Nuestras Ofertas Laborales</h2>
                    <p class="company-subtitle">Oportunidades laborales para profesionales de alto impacto.</p>
                    <div class="info-sidebar-actions">
                        <button id="btnSubirCVGeneral" class="btn-primary-sidebar" {{ auth()->check() ? '' : 'disabled' }}>
                            {{ auth()->check() ? 'Subir CV a base general' : 'Inicia sesión para subir CV' }}
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <footer class="main-footer" style="background: #1f2937; color: white; padding: 3rem 0; margin-top: 4rem;">
        <div class="container" style="max-width: 80rem; margin: 0 auto; px: 1rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 1rem;">JobPortal</h3>
                    <p style="color: #9ca3af; font-size: 0.875rem;">Tu directorio de empleos. Encuentra y conecta con
                        las mejores oportunidades laborales.</p>
                </div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 1rem;">Enlaces Rápidos</h4>
                    <ul style="list-style: none; padding: 0; color: #9ca3af; font-size: 0.875rem;">
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Acerca de</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Contacto</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#"
                                style="color: #9ca3af; text-decoration: none;">Privacidad</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 1rem;">Contacto</h4>
                    <ul style="list-style: none; padding: 0; color: #9ca3af; font-size: 0.875rem;">
                        <li style="margin-bottom: 0.5rem;">Email: info@jobportal.com</li>
                        <li style="margin-bottom: 0.5rem;">Teléfono: +51 999 888 777</li>
                    </ul>
                </div>
            </div>
            <div
                style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 1.5rem; text-align: center; color: #6b7280; font-size: 0.875rem;">
                <p>&copy; 2026 JobPortal. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal de Detalle de Trabajo (Móvil) -->
    <div class="modal" id="jobDetailModal" style="display: none;">
        <div class="modal-overlay" id="jobDetailOverlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="jobDetailTitle">Detalle de la Oferta</h3>
                <button class="modal-close" id="closeJobDetailModal">&times;</button>
            </div>
            <div class="modal-body" id="jobDetailModalBody">
                <!-- Se puebla dinámicamente desde jobs-info.js -->
            </div>
        </div>
    </div>

    <!-- Modal de Aplicación (Subir CV) -->
    <div class="modal" id="applyModal" style="display: none;">
        <div class="modal-overlay" id="modalOverlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Postular a la oferta</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="applyJobInfo"></div>
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div class="upload-text">
                        <p><strong>Haz clic para subir</strong> o arrastra y suelta</p>
                        <p>PDF, DOC o DOCX (Máx. 5MB)</p>
                    </div>
                    <input type="file" id="cvFileInput" accept=".pdf,.doc,.docx">
                </div>

                <div id="cvFilePreview" style="display: none;">
                    <div class="file-info">
                        <div class="file-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="file-details">
                            <div class="file-name" id="cvFileName"></div>
                            <div class="file-size" id="cvFileSize"></div>
                        </div>
                        <button class="remove-btn" id="removeCvBtn">&times;</button>
                    </div>
                    <div class="progress-container" id="cvProgressContainer" style="display: none;">
                        <div class="progress-bar">
                            <div class="progress-fill" id="cvProgressFill"></div>
                        </div>
                        <div class="progress-text" id="cvProgressText">0%</div>
                    </div>
                </div>

                <div id="cvMessage" class="message"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelApply">Cancelar</button>
                <button class="btn-submit" id="submitApplication">Enviar postulación</button>
            </div>
        </div>
    </div>
    <section class="profile-section" id="postulacionesSection" style="display: none;">...</section>
    <section class="profile-section" id="favoritosSection" style="display: none;">...</section>

</body>

</html>