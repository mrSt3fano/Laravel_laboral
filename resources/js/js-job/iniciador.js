import {appState,setupProfileDropdown,obtener} from './app'
import { applyFilters } from './filters.js';
import { renderJobs,setupJobsEventListeners } from './jobs.js';

// ==========================================
// INICIA LA IMPORTACION DEL JSON Y RELLENA DATOS
// ==========================================

export function aaa (){



document.addEventListener('DOMContentLoaded', async () => {
    //llamar al JSON
        await obtener();

    console.log("----------------js/js-job/app.js-------------------")
    console.log('🚀 Aplicación Job Portal iniciada');
    console.log('📊 Total de ofertas:', appState.allJobs.length);
    console.log('-----------JSON---------0',obtener())
    console.log('⭐ Favoritos:', appState.favorites.length);
    console.log('📄 Postulaciones:', appState.applications.length);


    // Inicializar ofertas filtradas
    appState.filteredJobs = [...appState.allJobs];

    //llamada a filtros
    applyFilters();

    //codigo de gemini que configura los eventos de los trabajos
    setupJobsEventListeners();

    // Configurar dropdown de perfil
    setupProfileDropdown();



    if (appState.allJobs.length > 0) {
        renderJobs();
    } else {
        console.warn("⚠️ No hay trabajos para mostrar");
    }

    console.log('✅ Inicialización completada');
     console.log("----------------js/js-job/app.js-------------------")
});

}
