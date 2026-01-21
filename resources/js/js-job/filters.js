/* ==========================================
   LÓGICA DE FILTROS
   ==========================================
   Maneja todos los filtros de búsqueda:
   - Búsqueda por texto
   - Ubicación
   - Fecha de publicación
   - Categoría
   - Modalidad
   - Ordenamiento
   ========================================== */

// ==========================================
// APLICAR TODOS LOS FILTROS
// ==========================================
function applyFilters() {
    let jobs = [...appState.allJobs];
    
    // Filtro: Búsqueda por texto
    if (appState.activeFilters.search) {
        const searchTerm = appState.activeFilters.search.toLowerCase();
        jobs = jobs.filter(job => 
            job.titulo.toLowerCase().includes(searchTerm) ||
            job.empresa.toLowerCase().includes(searchTerm) ||
            job.descripcion.toLowerCase().includes(searchTerm) ||
            job.ubicacion.toLowerCase().includes(searchTerm)
        );
    }
    
    // Filtro: Ubicación
    if (appState.activeFilters.location) {
        jobs = jobs.filter(job => 
            job.departamento === appState.activeFilters.location
        );
    }
    
    // Filtro: Fecha de publicación
    if (appState.activeFilters.fecha) {
        jobs = filterByDate(jobs, appState.activeFilters.fecha);
    }
    
    // Filtro: Categorías (puede haber múltiples seleccionadas)
    if (appState.activeFilters.categorias.length > 0) {
        jobs = jobs.filter(job => 
            appState.activeFilters.categorias.includes(job.categoria)
        );
    }
    
    // Filtro: Modalidades
    if (appState.activeFilters.modalidades.length > 0) {
        jobs = jobs.filter(job => 
            appState.activeFilters.modalidades.includes(job.modalidad)
        );
    }
    
    // Aplicar ordenamiento
    jobs = sortJobs(jobs, appState.sortBy);
    
    // Actualizar estado
    appState.filteredJobs = jobs;
    appState.currentPage = 0;
    
    // Actualizar UI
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
                // Extraer números de salario (ej: "S/. 1,500.00" -> 1500)
                const getSalaryValue = (sal) => {
                    if (sal.includes('convenir')) return 0;
                    const match = sal.match(/[\d,]+/);
                    return match ? parseFloat(match[0].replace(',', '')) : 0;
                };
                return getSalaryValue(b.salario) - getSalaryValue(a.salario);
            });
            
        case 'relevancia':
        default:
            // Relevancia: Urgente > Nuevo > Destacado > Normal
            return jobsCopy.sort((a, b) => {
                const scoreA = (a.urgente ? 4 : 0) + (a.nuevo ? 2 : 0) + (a.destacado ? 1 : 0);
                const scoreB = (b.urgente ? 4 : 0) + (b.nuevo ? 2 : 0) + (b.destacado ? 1 : 0);
                return scoreB - scoreA;
            });
    }
}

// ==========================================
// ACTUALIZAR CONTADOR DE RESULTADOS
// ==========================================
function updateResultsCount() {
    const count = appState.filteredJobs.length;
    const text = count === 1 
        ? '1 oferta encontrada' 
        : `${count.toLocaleString('es-PE')} ofertas encontradas`;
    
    DOM.resultsCount.textContent = text;
}

// ==========================================
// EVENTO: BÚSQUEDA PRINCIPAL
// ==========================================
const debouncedSearch = utils.debounce(() => {
    appState.activeFilters.search = DOM.mainSearch.value.trim();
    applyFilters();
}, 300);

DOM.mainSearch.addEventListener('input', debouncedSearch);

DOM.searchBtn.addEventListener('click', () => {
    appState.activeFilters.search = DOM.mainSearch.value.trim();
    appState.activeFilters.location = DOM.locationFilter.value;
    applyFilters();
});

// ==========================================
// EVENTO: FILTRO DE UBICACIÓN
// ==========================================
DOM.locationFilter.addEventListener('change', () => {
    appState.activeFilters.location = DOM.locationFilter.value;
    applyFilters();
});

// ==========================================
// EVENTO: ORDENAMIENTO
// ==========================================
DOM.sortBy.addEventListener('change', (e) => {
    appState.sortBy = e.target.value;
    applyFilters();
});

// ==========================================
// EVENTOS: FILTROS DE FECHA
// ==========================================
document.querySelectorAll('input[name="fecha"]').forEach(radio => {
    radio.addEventListener('change', (e) => {
        if (e.target.checked) {
            appState.activeFilters.fecha = e.target.value;
            applyFilters();
        }
    });
});

// ==========================================
// EVENTOS: FILTROS DE CATEGORÍA
// ==========================================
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
    });
});

// ==========================================
// EVENTOS: FILTROS DE MODALIDAD
// ==========================================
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
    });
});

// ==========================================
// LIMPIAR TODOS LOS FILTROS
// ==========================================
DOM.clearFilters.addEventListener('click', () => {
    // Resetear búsqueda
    DOM.mainSearch.value = '';
    DOM.locationFilter.value = '';
    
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
    
    // Resetear ordenamiento
    DOM.sortBy.value = 'relevancia';
    
    // Resetear estado de filtros
    appState.activeFilters = {
        search: '',
        location: '',
        fecha: '',
        categorias: [],
        modalidades: []
    };
    appState.sortBy = 'relevancia';
    
    // Aplicar filtros (mostrará todas las ofertas)
    applyFilters();
    
    console.log('✨ Filtros limpiados');
});

// ==========================================
// INICIALIZACIÓN DE FILTROS
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🔍 Sistema de filtros inicializado');
    
    // Aplicar filtros iniciales (sin filtros = mostrar todo)
    applyFilters();
});