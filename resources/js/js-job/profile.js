/* ==========================================
   GESTIÓN DE PERFIL Y SECCIONES
   ==========================================
   Maneja:
   - Secciones de perfil (Postulaciones, Favoritos, etc.)
   - Mostrar/ocultar secciones
   - Renderizado de contenido
   ========================================== */

// ==========================================
// MOSTRAR SECCIÓN DE POSTULACIONES
// ==========================================
import { appState, userActions } from './app.js'
import { renderJobs } from './jobs.js'

export function showApplicationsSection() {
    const section = document.getElementById('postulacionesSection');
    if (!section) return;

    const applications = appState.applications;

    const content = section.querySelector('.section-content');

    if (applications.length === 0) {
        content.innerHTML = `
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">📄</p>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">No tienes postulaciones</h3>
                <p style="font-size: 0.875rem;">Las ofertas a las que apliques aparecerán aquí</p>
            </div>
        `;
    } else {
        const applicationsHTML = applications.map(app => {
            const job = appState.allJobs.find(j => j.id === app.jobId);
            if (!job) return '';

            return `
                <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <h4 style="font-weight: 600; margin-bottom: 0.5rem;">${job.titulo}</h4>
                    <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">${job.empresa}</p>
                    <p style="color: #9ca3af; font-size: 0.75rem;">
                        Postulado el ${new Date(app.fecha).toLocaleDateString('es-PE')}
                    </p>
                </div>
            `;
        }).join('');

        content.innerHTML = applicationsHTML;
    }

    section.style.display = 'block';

    // Event listener para cerrar
    const closeBtn = section.querySelector('.close-section');
    closeBtn.onclick = () => {
        section.style.display = 'none';
    };
}

// ==========================================
// MOSTRAR SECCIÓN DE FAVORITOS
// ==========================================
export function showFavoritesSection() {
    const section = document.getElementById('favoritosSection');
    if (!section) return;

    const favoriteJobs = appState.allJobs.filter(job =>
        appState.favorites.includes(job.id)
    );

    const content = section.querySelector('.section-content');

    if (favoriteJobs.length === 0) {
        content.innerHTML = `
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">⭐</p>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">No tienes favoritos</h3>
                <p style="font-size: 0.875rem;">Guarda ofertas para verlas más tarde</p>
            </div>
        `;
    } else {
        const favoritesHTML = favoriteJobs.map(job => `
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">${job.titulo}</h4>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">${job.empresa}</p>
                        <p style="color: #9ca3af; font-size: 0.75rem;">
                            📍 ${job.ubicacion} • 💰 ${job.salario}
                        </p>
                    </div>
                    <button
                        onclick="removeFavorite(${job.id})"
                        style="background: #fee2e2; border: none; padding: 0.5rem; border-radius: 6px; cursor: pointer; color: #ef4444;"
                        title="Eliminar de favoritos"
                    >
                        ✕
                    </button>
                </div>
            </div>
        `).join('');

        content.innerHTML = favoritesHTML;
    }

    section.style.display = 'block';

    // Event listener para cerrar
    const closeBtn = section.querySelector('.close-section');
    closeBtn.onclick = () => {
        section.style.display = 'none';
    };
}

// ==========================================
// ELIMINAR DE FAVORITOS
// ==========================================
export function removeFavorite(jobId) {
    userActions.toggleFavorite(jobId);
    showFavoritesSection(); // Recargar la sección
    renderJobs(); // Actualizar tarjetas principales

    console.log('❌ Oferta removida de favoritos:', jobId);
}

// ==========================================
// MOSTRAR SECCIÓN DE NOTIFICACIONES
// ==========================================
export function showNotificationsSection() {
    alert('Funcionalidad de notificaciones en desarrollo');

    // Placeholder para futuras notificaciones
    const notifications = [
        {
            id: 1,
            tipo: 'nueva_oferta',
            titulo: 'Nueva oferta que te puede interesar',
            mensaje: 'Desarrollador Full Stack en TECH SOLUTIONS',
            fecha: new Date(),
            leida: false
        },
        {
            id: 2,
            tipo: 'postulacion',
            titulo: 'Tu postulación fue vista',
            mensaje: 'La empresa RETAIL S.A.C. vio tu CV',
            fecha: new Date(Date.now() - 86400000),
            leida: true
        }
    ];

    console.log('🔔 Notificaciones:', notifications);
}

// ==========================================
// MOSTRAR SECCIÓN DE CV
// ==========================================
export function showCVSection() {
    alert('Funcionalidad de gestión de CV en desarrollo');

    // Aquí se podría mostrar:
    // - CV actual del usuario
    // - Opción para subir nuevo CV
    // - Opción para editar CV en línea

    console.log('📝 Gestión de CV');
}

// ==========================================
// MOSTRAR SECCIÓN DE CONFIGURACIÓN
// ==========================================
export function showSettingsSection() {
    alert('Funcionalidad de configuración en desarrollo');

    // Aquí se podrían configurar:
    // - Preferencias de notificaciones
    // - Alertas de empleo
    // - Privacidad
    // - Cambiar contraseña

    console.log('⚙️ Configuración');
}

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('👤 Sistema de perfil inicializado');

    // Actualizar contadores en el menú de perfil
    updateProfileCounters();
});

// ==========================================
// ACTUALIZAR CONTADORES EN MENÚ
// ==========================================
export function updateProfileCounters() {
    // Actualizar contador de postulaciones
    const postulacionesCount = document.querySelector('[data-section="postulaciones"] .count');
    if (postulacionesCount) {
        postulacionesCount.textContent = appState.applications.length;
    }

    // Actualizar contador de favoritos
    const favoritosCount = document.querySelector('[data-section="favoritos"] .count');
    if (favoritosCount) {
        favoritosCount.textContent = appState.favorites.length;
    }

    // Actualizar contador de notificaciones (simulado)
    const alertasCount = document.querySelector('[data-section="alertas"] .count');
    if (alertasCount) {
        alertasCount.textContent = '3'; // Placeholder
    }
}

// Exponer función globalmente para uso en HTML inline
window.removeFavorite = removeFavorite;

document.addEventListener('DOMContentLoaded', () => {
    console.log('👤 Sistema de perfil inicializado');
    updateProfileCounters();
});
