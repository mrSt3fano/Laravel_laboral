/* ==========================================
   LÓGICA DE FILTROS - MÓDULO ES6
   ========================================== */

import { appState, DOM, utils } from './app.js';
import { renderJobs, updateResultsCount } from './jobs.js';

// DEBUG TEMPORAL
console.log('📝 filters.js cargado');
console.log('📊 appState inicial:', appState);
console.log('🎯 DOM elements:', {
    mainSearch: !!DOM.mainSearch,
    locationFilter: !!DOM.locationFilter,
    sortBy: !!DOM.sortBy
});

// ==========================================
// APLICAR TODOS LOS FILTROS
// ==========================================
export function applyFilters() {
    let jobs = [...appState.allJobs];

    if (appState.activeFilters.search) {
        const searchTerm = appState.activeFilters.search.toLowerCase();
        jobs = jobs.filter(job =>
            job.titulo.toLowerCase().includes(searchTerm) ||
            job.empresa.toLowerCase().includes(searchTerm) ||
            job.descripcion.toLowerCase().includes(searchTerm) ||
            job.ubicacion.toLowerCase().includes(searchTerm)
        );
    }

    if (appState.activeFilters.location) {
        jobs = jobs.filter(job =>
            job.departamento === appState.activeFilters.location
        );
    }

    if (appState.activeFilters.fecha) {
        jobs = filterByDate(jobs, appState.activeFilters.fecha);
    }

    if (appState.activeFilters.categorias.length > 0) {
        jobs = jobs.filter(job =>
            appState.activeFilters.categorias.includes(job.categoria)
        );
    }

    if (appState.activeFilters.modalidades.length > 0) {
        jobs = jobs.filter(job =>
            appState.activeFilters.modalidades.includes(job.modalidad)
        );
    }

    jobs = sortJobs(jobs, appState.sortBy);

    appState.filteredJobs = jobs;
    appState.currentPage = 0;

    updateResultsCount();
    renderJobs();
}

// ==========================================
// FILTRAR POR FECHA
// ==========================================
function filterByDate(jobs, filterType) {
    const now = new Date();

    return jobs.filter(job => {
        const publishDate = new Date(job.fecha_publicacion);
        const diffDays = Math.floor((now - publishDate) / (1000 * 60 * 60 * 24));

        switch(filterType) {
            case 'urgente':
                return job.urgente === true;
            case 'ayer':
                return diffDays <= 1;
            case '3dias':
                return diffDays <= 3;
            case 'semana':
                return diffDays <= 7;
            case '15dias':
                return diffDays <= 15;
            case 'mes':
                return diffDays <= 30;
            default:
                return true;
        }
    });
}

// ==========================================
// ORDENAR OFERTAS
// ==========================================
function sortJobs(jobs, sortType) {
    const jobsCopy = [...jobs];

    switch(sortType) {
        case 'fecha':
            return jobsCopy.sort((a, b) =>
                new Date(b.fecha_publicacion) - new Date(a.fecha_publicacion)
            );

        case 'salario':
            return jobsCopy.sort((a, b) => {
                const getSalaryValue = (sal) => {
                    if (sal.includes('convenir')) return 0;
                    const match = sal.match(/[\d,]+/);
                    return match ? parseFloat(match[0].replace(',', '')) : 0;
                };
                return getSalaryValue(b.salario) - getSalaryValue(a.salario);
            });

        case 'relevancia':
        default:
            return jobsCopy.sort((a, b) => {
                const scoreA = (a.urgente ? 4 : 0) + (a.nuevo ? 2 : 0) + (a.destacado ? 1 : 0);
                const scoreB = (b.urgente ? 4 : 0) + (b.nuevo ? 2 : 0) + (b.destacado ? 1 : 0);
                return scoreB - scoreA;
            });
    }
}

// ==========================================
// FUNCIÓN PARA INICIALIZAR EVENT LISTENERS
// ==========================================
function initializeFilterEventListeners() {

    // ==========================================
    // NUEVOS DROPDOWNS (DENTRO DE LA FUNCIÓN)
    // ==========================================

    // Filtro: Ubicación (dropdown)
    const filterUbicacion = document.getElementById('filterUbicacion');
    if (filterUbicacion) {
        filterUbicacion.addEventListener('change', (e) => {
            appState.activeFilters.location = e.target.value;
            applyFilters();
            console.log('✅ Filtro ubicación:', e.target.value);
        });
        console.log('✅ Event listener Ubicación agregado');
    } else {
        console.warn('⚠️ No se encontró #filterUbicacion');
    }

    // Filtro: Área (dropdown)
    const filterArea = document.getElementById('filterArea');
    if (filterArea) {
        filterArea.addEventListener('change', (e) => {
            appState.activeFilters.categorias = e.target.value ? [e.target.value] : [];
            applyFilters();
            console.log('✅ Filtro área:', e.target.value);
        });
        console.log('✅ Event listener Área agregado');
    } else {
        console.warn('⚠️ No se encontró #filterArea');
    }

    // Filtro: Tipo de empleo (dropdown)
    const filterTipo = document.getElementById('filterTipo');
    if (filterTipo) {
        filterTipo.addEventListener('change', (e) => {
            appState.activeFilters.tipo = e.target.value;
            applyFilters();
            console.log('✅ Filtro tipo:', e.target.value);
        });
        console.log('✅ Event listener Tipo agregado');
    } else {
        console.warn('⚠️ No se encontró #filterTipo');
    }

    // Filtro: Modalidad (dropdown)
    const filterModalidad = document.getElementById('filterModalidad');
    if (filterModalidad) {
        filterModalidad.addEventListener('change', (e) => {
            appState.activeFilters.modalidades = e.target.value ? [e.target.value] : [];
            applyFilters();
            console.log('✅ Filtro modalidad:', e.target.value);
        });
        console.log('✅ Event listener Modalidad agregado');
    } else {
        console.warn('⚠️ No se encontró #filterModalidad');
    }

    // ==========================================
    // BÚSQUEDA Y ORDENAMIENTO (EXISTENTES)
    // ==========================================

    // Búsqueda con debounce (si existe)
    if (DOM.mainSearch) {
        const debouncedSearch = utils.debounce(() => {
            appState.activeFilters.search = DOM.mainSearch.value.trim();
            applyFilters();
        }, 300);
        DOM.mainSearch.addEventListener('input', debouncedSearch);
    }

    // Botón de búsqueda (si existe)
    if (DOM.searchBtn) {
        DOM.searchBtn.addEventListener('click', () => {
            appState.activeFilters.search = DOM.mainSearch.value.trim();
            appState.activeFilters.location = DOM.locationFilter.value;
            applyFilters();
        });
    }

    // Filtro de ubicación (si existe)
    if (DOM.locationFilter) {
        DOM.locationFilter.addEventListener('change', () => {
            appState.activeFilters.location = DOM.locationFilter.value;
            applyFilters();
        });
    }

    // Ordenamiento
    if (DOM.sortBy) {
        DOM.sortBy.addEventListener('change', (e) => {
            appState.sortBy = e.target.value;
            applyFilters();
        });
    }

    // ==========================================
    // FILTROS ANTIGUOS (RADIOS Y CHECKBOXES)
    // ==========================================

    // Filtros de FECHA (radio buttons)
    document.querySelectorAll('input[name="fecha"]').forEach(radio => {
        radio.addEventListener('change', (e) => {
            if (e.target.checked) {
                appState.activeFilters.fecha = e.target.value;
                applyFilters();
                console.log('✅ Filtro de fecha aplicado:', e.target.value);
            }
        });
    });

    // Filtros de CATEGORÍA (checkboxes)
    document.querySelectorAll('input[name="categoria"]').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const categoria = e.target.value;

            if (e.target.checked) {
                if (!appState.activeFilters.categorias.includes(categoria)) {
                    appState.activeFilters.categorias.push(categoria);
                }
            } else {
                appState.activeFilters.categorias = appState.activeFilters.categorias.filter(
                    c => c !== categoria
                );
            }

            applyFilters();
            console.log('✅ Filtro de categoría aplicado:', appState.activeFilters.categorias);
        });
    });

    // Filtros de MODALIDAD (checkboxes)
    document.querySelectorAll('input[name="modalidad"]').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const modalidad = e.target.value;

            if (e.target.checked) {
                if (!appState.activeFilters.modalidades.includes(modalidad)) {
                    appState.activeFilters.modalidades.push(modalidad);
                }
            } else {
                appState.activeFilters.modalidades = appState.activeFilters.modalidades.filter(
                    m => m !== modalidad
                );
            }

            applyFilters();
            console.log('✅ Filtro de modalidad aplicado:', appState.activeFilters.modalidades);
        });
    });

    // ==========================================
    // BOTÓN BORRAR TODO - INCLUYE NUEVOS DROPDOWNS
    // ==========================================
    if (DOM.clearFilters) {
        DOM.clearFilters.addEventListener('click', () => {
            console.log('🧹 Limpiando todos los filtros...');

            // Resetear campos de búsqueda antiguos (si existen)
            if (DOM.mainSearch) DOM.mainSearch.value = '';
            if (DOM.locationFilter) DOM.locationFilter.value = '';

            // Resetear radios de fecha
            document.querySelectorAll('input[name="fecha"]').forEach(radio => {
                radio.checked = false;
            });

            // Resetear checkboxes de categoría
            document.querySelectorAll('input[name="categoria"]').forEach(checkbox => {
                checkbox.checked = false;
            });

            // Resetear checkboxes de modalidad
            document.querySelectorAll('input[name="modalidad"]').forEach(checkbox => {
                checkbox.checked = false;
            });

            // ✅ RESETEAR NUEVOS DROPDOWNS
            if (filterUbicacion) {
                filterUbicacion.value = '';
                console.log('✅ Dropdown Ubicación reseteado');
            }
            if (filterArea) {
                filterArea.value = '';
                console.log('✅ Dropdown Área reseteado');
            }
            if (filterTipo) {
                filterTipo.value = '';
                console.log('✅ Dropdown Tipo reseteado');
            }
            if (filterModalidad) {
                filterModalidad.value = '';
                console.log('✅ Dropdown Modalidad reseteado');
            }

            // Resetear ordenamiento
            if (DOM.sortBy) DOM.sortBy.value = 'relevancia';

            // Resetear estado de filtros
            appState.activeFilters = {
                search: '',
                location: '',
                fecha: '',
                categorias: [],
                modalidades: [],
                tipo: ''
            };
            appState.sortBy = 'relevancia';

            // Aplicar filtros (mostrará todas las ofertas)
            applyFilters();

            console.log('✨ Filtros limpiados completamente');
        });

        console.log('✅ Event listener Borrar Todo agregado');
    } else {
        console.error('❌ No se encontró el botón #clearFilters');
    }

    console.log('🔍 Event listeners de filtros inicializados');
}

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🔍 Sistema de filtros inicializado');

    // Verificar que existan los inputs de filtros
    setTimeout(() => {
        const fechaInputs = document.querySelectorAll('input[name="fecha"]');
        const categoriaInputs = document.querySelectorAll('input[name="categoria"]');
        const modalidadInputs = document.querySelectorAll('input[name="modalidad"]');

        console.log('🔍 Inputs antiguos encontrados:', {
            fecha: fechaInputs.length,
            categoria: categoriaInputs.length,
            modalidad: modalidadInputs.length
        });

        console.log('🔍 Dropdowns encontrados:', {
            ubicacion: !!document.getElementById('filterUbicacion'),
            area: !!document.getElementById('filterArea'),
            tipo: !!document.getElementById('filterTipo'),
            modalidad: !!document.getElementById('filterModalidad')
        });
    }, 500);

    // Inicializar event listeners DESPUÉS de que el DOM esté listo
    initializeFilterEventListeners();

    // Aplicar filtros iniciales
    applyFilters();
});
