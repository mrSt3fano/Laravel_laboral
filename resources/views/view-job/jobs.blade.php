<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    <script>
        window.isAuthenticated = {{auth() -> check() ? 'true' : 'false'}};
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Buscamos el contenedor principal y el botón
        const dropdown = document.querySelector('.profile-dropdown');
        const btn = document.querySelector('.profile-btn');

        if (btn && dropdown) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // 2. Alternamos la clase 'active' en el contenedor
                dropdown.classList.toggle('active');

                // 3. Forzamos el display block por si acaso
                const menu = dropdown.querySelector('.profile-menu');
                if (menu) {
                    menu.style.display = dropdown.classList.contains('active') ? 'block' : 'none';
                }
            });

            // 4. Cerrar el menú si haces clic en cualquier otro lado de la pantalla
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('active');
                    const menu = dropdown.querySelector('.profile-menu');
                    if (menu) menu.style.display = 'none';
                }
            });
        }
    });
    </script>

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
      'resources/js/js-job/profile.js'])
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

    <main class="main-content">
        <div class="container">
            <div class="content-grid-responsive">

                <div>
                    <aside class="filters-sidebar">
                        <h3 class="filters-title">Filtrar por:</h3>
                        <div style="display: flex; gap: 1.5rem; align-items: flex-end; flex-wrap: wrap;">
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
                    <p style="color: #9ca3af; font-size: 0.875rem;">Tu directorio de empleos. Encuentra y conecta con las mejores oportunidades laborales.</p>
                </div>
                <div>
                    <h4 style="font-weight: 600; margin-bottom: 1rem;">Enlaces Rápidos</h4>
                    <ul style="list-style: none; padding: 0; color: #9ca3af; font-size: 0.875rem;">
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Acerca de</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Contacto</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="#" style="color: #9ca3af; text-decoration: none;">Privacidad</a></li>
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
            <div style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 1.5rem; text-align: center; color: #6b7280; font-size: 0.875rem;">
                <p>&copy; 2026 JobPortal. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <div class="modal" id="jobDetailModal" style="display: none;">...</div>
    <div class="modal" id="applyModal">...</div>
    <section class="profile-section" id="postulacionesSection" style="display: none;">...</section>
    <section class="profile-section" id="favoritosSection" style="display: none;">...</section>

</body>
</html>
