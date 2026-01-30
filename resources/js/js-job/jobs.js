/* ==========================================
   RENDERIZADO DE OFERTAS LABORALES
   ==========================================
   Maneja la visualización de ofertas:
   - Renderizar tarjetas
   - Expandir/colapsar detalles
   - Paginación (cargar más)
   - Acciones: Guardar/Aplicar
   ========================================== */

// ==========================================
// RENDERIZAR OFERTAS
// ==========================================
import { appState, DOM, APP_CONFIG, userActions } from "./app";
import { updateProfileCounters } from "./profile";
import { renderJobSidebar } from "./jobs-info.js";

export function renderJobs() {
    const startIdx = 0;
    const endIdx = (appState.currentPage + 1) * APP_CONFIG.itemsPerPage;
    const jobsToShow = appState.filteredJobs.slice(startIdx, endIdx);

    // Si no hay resultados
    if (appState.filteredJobs.length === 0) {
        DOM.jobsList.innerHTML = '';
        DOM.noResults.style.display = 'block';
        DOM.loadMoreBtn.style.display = 'none';
        return;
    }

    DOM.noResults.style.display = 'none';

    // Generar HTML de las ofertas
    DOM.jobsList.innerHTML = jobsToShow.map(job => createJobCard(job)).join('');

    // Mostrar/ocultar botón "Cargar más"
    if (endIdx >= appState.filteredJobs.length) {
        DOM.loadMoreBtn.style.display = 'none';
    } else {
        DOM.loadMoreBtn.style.display = 'block';
    }

    // Agregar event listeners a las tarjetas
    attachJobCardEvents();
}

//

export function updateResultsCount() {
    const count = appState.filteredJobs.length;
    const text = count === 1
        ? '1 oferta encontrada'
        : `${count.toLocaleString('es-PE')} ofertas encontradas`;

    DOM.resultsCount.textContent = text;
}
//



// ==========================================
// CREAR HTML DE TARJETA DE OFERTA
// ==========================================
function createJobCard(job) {
    const isFavorite = userActions.isFavorite(job.id);
    const hasApplied = userActions.hasApplied(job.id);

    return `
        <article class="job-card" data-job-id="${job.id}">
            ${createJobBadges(job)}

            <div class="job-main">
                <div class="job-info">
                    <h3 class="job-title">${job.titulo}</h3>
                    <p class="job-company">${job.ubicacion}</p>
                    <div class="job-meta">
                        <span class="meta-item">${job.categoria}</span>
                    </div>
                    <div class="job-tags">
                        <span class="job-tag">${job.tipo_contrato}</span>
                        <span class="job-tag">${job.modalidad}</span>
                        ${job.nuevo ? '<span class="badge nuevo">Nuevo</span>' : ''}
                        <span class="meta-item" style="margin-left: auto;">${job.tiempo_publicado}</span>
                    </div>
                </div>
            </div>

            <div class="job-details" style="display: none;">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${job.descripcion}</p>
                </div>

                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${job.requisitos.map(req => `<li>${req}</li>`).join('')}
                    </ul>
                </div>

                ${job.beneficios && job.beneficios.length > 0 ? `
                    <div class="job-benefits">
                        <h4>Beneficios</h4>
                        <ul>
                            ${job.beneficios.map(ben => `<li>${ben}</li>`).join('')}
                        </ul>
                    </div>
                ` : ''}

                <div class="job-actions" style="display: flex; gap: 1rem; margin-top: 1rem;">
                    <button class="btn-save ${isFavorite ? 'saved' : ''}" data-action="save" style="flex: 1;">
                        ${isFavorite ? '⭐ Guardado' : '⭐ Guardar'}
                    </button>
                    <button class="btn-apply ${hasApplied ? 'disabled' : ''}" data-action="apply" ${hasApplied ? 'disabled' : ''} style="flex: 1;">
                        ${hasApplied ? '✓ Postulado' : '📄 Aplicar'}
                    </button>
                </div>
            </div>
        </article>
    `;
}

// ==========================================
// CREAR BADGES DE OFERTA
// ==========================================
export function createJobBadges(job) {
    const badges = [];

    if (job.urgente) badges.push('<span class="badge urgente">URGENTE</span>');
    if (job.nuevo) badges.push('<span class="badge nuevo">NUEVO</span>');
    if (job.destacado) badges.push('<span class="badge destacado">DESTACADO</span>');

    return badges.length > 0
        ? `<div class="job-badges">${badges.join('')}</div>`
        : '';
}

// ==========================================
// AGREGAR EVENT LISTENERS A TARJETAS
// ==========================================
export function attachJobCardEvents() {
    // Click en tarjeta para expandir/colapsar detalles
    document.querySelectorAll('.job-card').forEach(card => {
        card.addEventListener('click', (e) => {
            // No expandir si se hizo click en un botón
            if (e.target.closest('.btn-save') || e.target.closest('.btn-apply')) {
                return;
            }

            toggleJobDetails(card);
        });
    });

    // Botones de guardar
    document.querySelectorAll('.btn-save').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            handleSaveJob(btn);
        });
    });

    // Botones de aplicar
    document.querySelectorAll('.btn-apply').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!btn.disabled) {
                handleApplyJob(btn);
            }
        });
    });


}







// ==========================================
// EXPANDIR/COLAPSAR DETALLES
// ==========================================
function toggleJobDetails(card) {
    const details = card.querySelector('.job-details');
    const jobId = parseInt(card.dataset.jobId);
    const job = appState.allJobs.find(j => j.id === jobId);

    if (details.style.display === 'none') {
        // Colapsar otros detalles abiertos
        document.querySelectorAll('.job-details').forEach(d => {
           d.style.display = 'none';
        });
        document.querySelectorAll('.job-card').forEach(c => {
            c.style.background = 'white';
        });

        // Expandir este
        //details.style.display = 'block';
        //card.style.background = '#f9fafb';

        // ✅ ACTUALIZAR SIDEBAR CON INFO DE LA OFERTA
        if (job) {
            renderJobSidebar(job);
        }
    } else {
        details.style.display = 'none';
        card.style.background = 'white';

        // ✅ LIMPIAR SIDEBAR (volver a estado inicial)
        import('./jobs-info.js').then(module => {
            module.clearJobSidebar();
        });
    }
}

// ==========================================
// MANEJAR GUARDAR OFERTA
// ==========================================
export function handleSaveJob(btn) {
    const card = btn.closest('.job-card');
    const jobId = parseInt(card.dataset.jobId);

    const wasAdded = userActions.toggleFavorite(jobId);

    // Actualizar UI del botón
    if (wasAdded) {
        btn.classList.add('saved');
        btn.textContent = '⭐ Guardado';
    } else {
        btn.classList.remove('saved');
        btn.textContent = '⭐ Guardar';
    }

    console.log(wasAdded ? '⭐ Oferta guardada' : '❌ Oferta removida de favoritos');
}

// ==========================================
// MANEJAR APLICAR A OFERTA
// ==========================================
export function handleApplyJob(btn) {
    const card = btn.closest('.job-card');
    const jobId = parseInt(card.dataset.jobId);
    const job = appState.allJobs.find(j => j.id === jobId);

    if (!job) {
        console.error('Oferta no encontrada');
        return;
    }

    // Guardar oferta seleccionada
    appState.selectedJob = job;

    // Abrir modal de aplicación
    openApplyModal(job);
}

// ==========================================
// ABRIR MODAL DE APLICACIÓN
// ==========================================
export function openApplyModal(job) {
    // Actualizar información de la oferta en el modal
    DOM.applyJobInfo.innerHTML = `
        <div style="padding: 1rem; background: #f9fafb; border-radius: 8px; margin-bottom: 1rem;">
            <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">
                ${job.titulo}
            </h4>
            <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">
                ${job.empresa}
            </p>
            <p style="color: #9ca3af; font-size: 0.75rem;">
                📍 ${job.ubicacion} • 💰 ${job.salario}
            </p>
        </div>
    `;

    // Mostrar modal
    DOM.applyModal.classList.add('active');
    document.body.style.overflow = 'hidden';

    console.log('📄 Modal de aplicación abierto para:', job.titulo);
}

// ==========================================
// CERRAR MODAL DE APLICACIÓN
// ==========================================
export function closeApplyModal() {
    DOM.applyModal.classList.remove('active');
    document.body.style.overflow = 'auto';

    // Resetear CV upload - importación dinámica
    import('./cv-upload.js').then(module => {
        module.resetCVUpload();
    });

    appState.selectedJob = null;
}

// Event listeners para cerrar modal
DOM.closeModal?.addEventListener('click', closeApplyModal);
DOM.cancelApply?.addEventListener('click', closeApplyModal);
DOM.modalOverlay?.addEventListener('click', closeApplyModal);

// Cerrar con tecla ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && DOM.applyModal.classList.contains('active')) {
        closeApplyModal();
    }
});

// ==========================================
// CARGAR MÁS OFERTAS
// ==========================================
DOM.loadMoreBtn.addEventListener('click', () => {
    appState.currentPage++;
    renderJobs();

    console.log(`📄 Página ${appState.currentPage + 1} cargada`);
});

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('💼 Sistema de ofertas inicializado');
});
