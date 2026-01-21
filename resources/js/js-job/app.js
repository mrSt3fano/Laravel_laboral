/* ==========================================
   APLICACIÓN PRINCIPAL - JOB PORTAL
   ==========================================
   Archivo de inicialización y configuración global
   ========================================== */

// ==========================================
// CONFIGURACIÓN GLOBAL
// ==========================================
const APP_CONFIG = {
    itemsPerPage: 10,
    maxFileSize: 5 * 1024 * 1024, // 5MB
    acceptedMimeTypes: [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ],
    acceptedExtensions: ['.pdf', '.doc', '.docx']
};

// ==========================================
// ESTADO GLOBAL DE LA APLICACIÓN
// ==========================================
const appState = {
    allJobs: [...jobsData],
    filteredJobs: [],
    currentPage: 0,
    activeFilters: {
        search: '',
        location: '',
        fecha: '',
        categorias: [],
        modalidades: []
    },
    sortBy: 'relevancia',
    selectedJob: null,
    favorites: JSON.parse(localStorage.getItem('favorites') || '[]'),
    applications: JSON.parse(localStorage.getItem('applications') || '[]')
};

// ==========================================
// ELEMENTOS DEL DOM
// ==========================================
const DOM = {
    // Búsqueda
    mainSearch: document.getElementById('mainSearch'),
    locationFilter: document.getElementById('locationFilter'),
    searchBtn: document.getElementById('searchBtn'),
    
    // Filtros
    clearFilters: document.getElementById('clearFilters'),
    sortBy: document.getElementById('sortBy'),
    
    // Ofertas
    jobsList: document.getElementById('jobsList'),
    resultsCount: document.getElementById('resultsCount'),
    loadMoreBtn: document.getElementById('loadMoreJobs'),
    noResults: document.getElementById('noResults'),
    
    // Perfil
    profileBtn: document.getElementById('profileBtn'),
    profileDropdown: document.getElementById('profileDropdown'),
    profileMenu: document.getElementById('profileMenu'),
    notificationsBtn: document.getElementById('notificationsBtn'),
    logoutBtn: document.getElementById('logoutBtn'),
    
    // Modal
    applyModal: document.getElementById('applyModal'),
    modalOverlay: document.getElementById('modalOverlay'),
    closeModal: document.getElementById('closeModal'),
    cancelApply: document.getElementById('cancelApply'),
    submitApplication: document.getElementById('submitApplication'),
    applyJobInfo: document.getElementById('applyJobInfo'),
    
    // CV Upload
    uploadArea: document.getElementById('uploadArea'),
    cvFileInput: document.getElementById('cvFileInput'),
    cvFilePreview: document.getElementById('cvFilePreview'),
    cvFileName: document.getElementById('cvFileName'),
    cvFileSize: document.getElementById('cvFileSize'),
    removeCvBtn: document.getElementById('removeCvBtn'),
    cvProgressContainer: document.getElementById('cvProgressContainer'),
    cvProgressFill: document.getElementById('cvProgressFill'),
    cvProgressText: document.getElementById('cvProgressText'),
    cvMessage: document.getElementById('cvMessage')
};

// ==========================================
// UTILIDADES
// ==========================================
const utils = {
    // Formatear tamaño de archivo
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
    },
    
    // Debounce para búsqueda
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    // Mostrar mensaje
    showMessage(element, text, type = 'error') {
        element.textContent = text;
        element.className = `message ${type}`;
        
        if (type === 'success') {
            setTimeout(() => {
                element.style.display = 'none';
            }, 5000);
        }
    }
};

// ==========================================
// FAVORITOS Y POSTULACIONES
// ==========================================
const userActions = {
    toggleFavorite(jobId) {
        const index = appState.favorites.indexOf(jobId);
        
        if (index > -1) {
            appState.favorites.splice(index, 1);
        } else {
            appState.favorites.push(jobId);
        }
        
        localStorage.setItem('favorites', JSON.stringify(appState.favorites));
        return index === -1; // Retorna true si se agregó
    },
    
    isFavorite(jobId) {
        return appState.favorites.includes(jobId);
    },
    
    addApplication(jobId, cvData) {
        const application = {
            jobId,
            fecha: new Date().toISOString(),
            cv: cvData
        };
        
        appState.applications.push(application);
        localStorage.setItem('applications', JSON.stringify(appState.applications));
    },
    
    hasApplied(jobId) {
        return appState.applications.some(app => app.jobId === jobId);
    }
};

// ==========================================
// TOGGLE DROPDOWN DE PERFIL
// ==========================================
function setupProfileDropdown() {
    DOM.profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        DOM.profileDropdown.classList.toggle('active');
    });
    
    // Cerrar al hacer click fuera
    document.addEventListener('click', (e) => {
        if (!DOM.profileDropdown.contains(e.target)) {
            DOM.profileDropdown.classList.remove('active');
        }
    });
    
    // Manejar opciones del menú
    const profileLinks = DOM.profileMenu.querySelectorAll('[data-section]');
    profileLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const section = link.dataset.section;
            handleProfileSection(section);
            DOM.profileDropdown.classList.remove('active');
        });
    });
}

function handleProfileSection(section) {
    console.log('Navegar a sección:', section);
    
    // Aquí puedes mostrar las secciones correspondientes
    // Por ahora solo logging
    
    switch(section) {
        case 'postulaciones':
            showApplicationsSection();
            break;
        case 'favoritos':
            showFavoritesSection();
            break;
        case 'alertas':
            showNotificationsSection();
            break;
        case 'cv':
            showCVSection();
            break;
        case 'configuracion':
            showSettingsSection();
            break;
    }
}

// Funciones de sección (placeholder)
function showApplicationsSection() {
    console.log('Mostrando postulaciones');
    // Implementar lógica
}

function showFavoritesSection() {
    console.log('Mostrando favoritos');
    // Implementar lógica
}

function showNotificationsSection() {
    console.log('Mostrando notificaciones');
    // Implementar lógica
}

function showCVSection() {
    console.log('Mostrando CV');
    // Implementar lógica
}

function showSettingsSection() {
    console.log('Mostrando configuración');
    // Implementar lógica
}

// ==========================================
// LOGOUT
// ==========================================
DOM.logoutBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        console.log('Cerrando sesión...');
        // Aquí iría la lógica de logout
        // window.location.href = '/logout';
    }
});

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 Aplicación Job Portal iniciada');
    console.log('📊 Total de ofertas:', jobsData.length);
    console.log('⭐ Favoritos:', appState.favorites.length);
    console.log('📄 Postulaciones:', appState.applications.length);
    
    // Configurar dropdown de perfil
    setupProfileDropdown();
    
    // Inicializar ofertas filtradas
    appState.filteredJobs = [...appState.allJobs];
    
    console.log('✅ Inicialización completada');
});