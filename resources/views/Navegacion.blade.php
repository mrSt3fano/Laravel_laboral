<style>
    /* VARIABLES Y ESTILOS BASE DEL NAVBAR */
    :root {
        --nav-bg: #071e40;
        --nav-blue: #3b82f6;
        --nav-text: #ffffff;
        --gray-50: #f9fafb;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-500: #6b7280;
        --gray-700: #374151;
        --gray-900: #111827;
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .main-header {
        background: var(--nav-bg);
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        padding: 0.8rem 0;
        font-family: "Montserrat", sans-serif;
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    /* Navegación Central */
    .nav-container-center {
        flex: 1;
        display: flex;
        justify-content: center;
    }

    .nav-list {
        list-style: none;
        display: flex;
        gap: 1.5rem;
        margin: 0;
        padding: 0;
        align-items: center;
        flex-wrap: nowrap;
    }

    .nav-list li a {
        color: var(--nav-text);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.85rem;
        white-space: nowrap;
        transition: opacity 0.3s;
    }

    .nav-list li a:hover {
        opacity: 0.8;
        text-decoration: none;
        color: var(--nav-text);
    }

    /* Link especial de Trabajos */
    .nav-link-jobs {
        color: var(--nav-blue) !important;
        font-weight: 600 !important;
    }

    /* Navegación Derecha / Redes */
    .header-nav-right {
        display: flex;
        gap: 0.8rem;
        align-items: center;
        flex-shrink: 0;
    }

    .header-nav-right a {
        color: var(--nav-text);
        font-size: 1rem;
        transition: transform 0.2s;
    }

    .header-nav-right a:hover {
        transform: scale(1.1);
        color: var(--nav-blue);
    }

    /* Estilos del Dropdown de Perfil (Opcional, incluido por si se activa) */
    .profile-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: var(--gray-50);
        border: 1px solid var(--gray-300);
        border-radius: 8px;
        text-decoration: none;
        color: var(--gray-700);
        font-size: 0.875rem;
    }
</style>

<header class="main-header">
    <div class="container">
        <div class="header-content">
            <a class="navbar-brand" href="{{ url('/') }}" style="min-width: 200px;">
                <img src="{{ asset('img/executivesearch.png') }}" width="180" height="45" class="d-inline-block align-top" alt="IBHunters Logo">
            </a>

            <nav class="nav-container-center">
                <ul class="nav-list">
                    <li><a href="{{ url('/') }}">INICIO</a></li>
                    <li><a href="#nosotros">NOSOTROS</a></li>
                    <li><a href="#metodologia">METODOLOGÍA</a></li>
                    <li><a href="#diferencia">¿QUÉ NOS DIFERENCIA?</a></li>
                    <li><a href="#contacto">CONTACTO</a></li>
                    <li><a href="{{ route('usuarioName') }}" class="nav-link-jobs">TRABAJOS</a></li>
                </ul>
            </nav>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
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
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Actualizar mi Login') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('actualizarDatos')">{{ __('Actualizar mis Datos') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('actualizarCV')">{{ __('Actualizar mi CV') }}</x-dropdown-link>

                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-white text-sm font-medium hover:text-blue-400">Iniciar sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Regístrate</a>
                        @endif
                    </div>
                @endauth
            </div>


        </div>
    </div>
</header>
