/* ==========================================
   SIDEBAR DINÁMICO - DETALLE DE OFERTA
   ========================================== */

import { DOM, appState, utils } from './app.js';

// ==========================================
// DETECTAR SI ES MOVIL O DESKTOP
// ==========================================
function isMobileView() {
    return window.innerWidth < 1024;
}

// ==========================================
// RENDERIZAR DETALLES DE OFERTA
// ==========================================
export function renderJobSidebar(job) {
    // Si es movil, abrir el modal
    if (isMobileView()) {
        openJobDetailModal(job);
        return;
    }

    // Si es desktop, se muestra el sidebar
    const sidebar = document.getElementById('infoSidebar');

    if (!sidebar) {
        return;
    }

    sidebar.innerHTML = `

        <!-- Título del puesto -->
        <h2 class="company-name">${job.titulo}</h2>
        <p class="company-subtitle">${job.empresa}</p>

        <!-- Información básica -->

        <div class="job-main">
                <div class="job-info">
                <p class="job-company"><strong>Área:</strong> ${job.area}</p>
                    <p class="job-company"><strong>Ubicación:</strong> ${job.ubicacion}</p>
                        <div class="job-meta">
                            <span class="meta-item"><strong>Salario:</strong> ${job.salario}</span>
                        </div>
                        <div class="job-tags">
                            <span class="job-tag">${job.detalles.jornada}</span>
                            <span class="job-tag">${job.detalles.modalidad}</span>
                        </div>
                </div>
        </div>

        <div class="job-main">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${job.descripcion || 'General'}</p>
                </div>

                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${job.requisitos}
                    </ul>
                </div>

                <div class="job-requirements">
                    <h4>Web</h4>
                    <ul>
                        ${job.web}
                    </ul>
                </div>

                <div class="job-requirements">
                    <h4>Número de contacto</h4>
                    <ul>
                        ${job.numContacto}
                    </ul>
                </div>



                 <!-- Acciones -->
            <div class="info-sidebar-actions">

                <button class="btn-primary-postular" id="backend" data-jobid="${job.id}"
                    ${!window.isAuthenticated ? 'disabled' : ''}
                    style="${!window.isAuthenticated ? 'opacity: 0.5; cursor: not-allowed;' : ''}">
                    ${window.isAuthenticated ? 'Quiero postular' : 'Inicia sesión para postular'}
                </button>

            </div>

            <div class="info-sidebar-section">
                <h4>Preguntas frecuentes</h4>

                <div class="faq-accordion">
                    <!-- FAQ Item 1 -->
                    <div class="faq-item">
                        <button class="faq-question" type="button">
                            <span>¿Cómo me postulo?</span>
                            <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Postular es rápido y sencillo.</strong></p>
                            <p>Solo debes ingresar a la oferta laboral de tu interés y hacer clic en el botón <strong>"Quiero postular"</strong>. Asegúrate de que tu perfil esté completo y actualizado, ya que la información registrada será la que revisen las empresas.</p>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="faq-item">
                        <button class="faq-question" type="button">
                            <span>Actualiza tu perfil</span>
                            <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Mantener tu perfil actualizado aumenta tus oportunidades laborales.</strong></p>
                            <p>Puedes editar tu información personal, experiencia, estudios y habilidades en cualquier momento desde la sección <strong>"Actualizar mis datos"</strong>.</p>
                            <p>Un perfil completo y actualizado permite a los reclutadores conocerte mejor y contactarte para oportunidades acordes a tu perfil.</p>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="faq-item">
                        <button class="faq-question" type="button">
                            <span>Recomendaciones</span>
                            <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                            <p>Un perfil bien estructurado y honesto genera mayor confianza en los empleadores.</p>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="faq-item">
                        <button class="faq-question" type="button">
                            <span>Contacto con soporte</span>
                            <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            <p><strong>Si tienes dudas o presentas algún inconveniente con la plataforma, nuestro equipo de soporte está disponible para ayudarte.</strong></p>
                            <p>Puedes contactarnos a través del siguiente correo: <a href="mailto:info@jobportal.com" style="color: #1e3a8a; text-decoration: underline;">info@jobportal.com</a></p>
                            <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una solución clara y efectiva.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    `;

    // Reinicializar el acordeón después de actualizar el contenido
    initFAQAccordion();
}

// ==========================================
// FAQ ACCORDION
// ==========================================
function initFAQAccordion() {
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        // Remover listeners anteriores clonando el elemento
        const newQuestion = question.cloneNode(true);
        question.parentNode.replaceChild(newQuestion, question);
    });

    // Agregar nuevos listeners
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            const isActive = faqItem.classList.contains('active');

            // Cerrar todos los demás items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });

            // Toggle del item actual
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });
}


// ==========================================
// ABRIR MODAL EN MOVIL CON DETALLE DEL TRABAJO
// ==========================================
function openJobDetailModal(job) {
    const modal = document.getElementById('jobDetailModal');
    const modalBody = document.getElementById('jobDetailModalBody');

    if (!modal || !modalBody) {
        return;
    }

    // generar contenido para el modal
    modalBody.innerHTML = `
        <!-- Título del puesto -->
        <h2 class="company-name">${job.titulo}</h2>
        <p class="company-subtitle">${job.empresa}</p>

        <!-- Información básica -->
        <div class="job-main">
            <div class="job-info">
            <p class="job-company"><strong>Área:</strong> ${job.area}</p>
                <p class="job-company"><strong>Ubicación:</strong> ${job.ubicacion}</p>
                <div class="job-meta">
                    <span class="meta-item"><strong>Salario:</strong> ${job.salario}</span>
                </div>
                <div class="job-tags">
                    <span class="job-tag">${job.detalles.jornada}</span>
                    <span class="job-tag">${job.detalles.modalidad}</span>
                </div>
            </div>
        </div>

        <div class="job-main">
            <div class="job-description">
                <h4>Descripción del puesto</h4>
                <p>${job.descripcion || 'General'}</p>
            </div>

            <div class="job-requirements">
                <h4>Requisitos</h4>
                <ul>
                    ${job.requisitos}
                </ul>
            </div>

            <div class="job-requirements">
                <h4>Web</h4>
                <ul>
                    ${job.web}
                </ul>
            </div>

            <div class="job-requirements">
                <h4>Número de contacto</h4>
                <ul>
                    ${job.numContacto}
                </ul>
            </div>

            <!-- Acciones -->
            <div class="info-sidebar-actions">
                <button class="btn-primary-postular" id="backend" data-jobid="${job.id}"
                    ${!window.isAuthenticated ? 'disabled' : ''}
                    style="${!window.isAuthenticated ? 'opacity: 0.5; cursor: not-allowed;' : ''}">
                    ${window.isAuthenticated ? 'Quiero postular' : 'Inicia sesión para postular'}
                </button>
            </div>
        </div>
    `;

    // Mostrar modal
    modal.classList.add('active');
    modal.style.display = 'flex'; // Asegura que se vea incluso si .active no tiene display:flex
    document.body.style.overflow = 'hidden';
}

// ==========================================
// CERRAR MODAL DE DETALLE PARA MOVIL
// ==========================================
function closeJobDetailModal() {
    const modal = document.getElementById('jobDetailModal');
    if (modal) {
        modal.classList.remove('active');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// eventos para cerrar el modal
document.addEventListener('DOMContentLoaded', () => {
    const closeBtn = document.getElementById('closeJobDetailModal');
    const overlay = document.getElementById('jobDetailOverlay');

    if (closeBtn) {
        closeBtn.addEventListener('click', closeJobDetailModal);
    }

    if (overlay) {
        overlay.addEventListener('click', closeJobDetailModal);
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeJobDetailModal();
        }
    });
});


// ==========================================
// ENVIAR AL BACKEND POSTULACIÓN DE USUARIO
// ==========================================
document.addEventListener('click', function (e) {
    // Verificar si es el botón de subir CV
    if (e.target && e.target.id === 'btnSubirCVGeneral') {
        if (!window.isAuthenticated) {
            e.preventDefault();
            alert('Debes iniciar sesión para subir tu CV.\n\nHaz clic en "Iniciar sesión" en la parte superior de la página.');
            return;
        }
    }

    // Verificamos si lo que se clickeó es el botón 'backend'
    if (e.target && e.target.id === 'backend') {
        e.preventDefault();

        // Verificar autenticación
        if (!window.isAuthenticated) {
            utils.showNotification('Debes iniciar sesión para postular a empleos.', 'error');
            return;
        }

        const idCapturado = e.target.getAttribute('data-jobid');

        if (!idCapturado) {
            return;
        }

        fetch('/postulaciones', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                trabajo_id: idCapturado,
                tipo: 'especifico'
            })
        })
            .then(response => {
                if (!response.ok) throw new Error('Error en el servidor');
                return response.json();
            })
            .then(data => utils.showNotification(data.message, 'success'))
            .catch(error => {
                utils.showNotification('Hubo un problema al procesar la solicitud.', 'error');
            });
    }
});




// ==========================================
// LIMPIAR SIDEBAR (ESTADO INICIAL) DESACTIVADO
// ==========================================

//CODIGO DESACTIVADO
export function clearJobSidebar() {
    const sidebar = document.getElementById('infoSidebar');

    if (!sidebar) return;

    sidebar.innerHTML = `
        <!-- Logo de la Empresa -->
        <img src="img/IBGroup.png"
             alt="Logo Empresa"
             class="company-logo">

        <!-- Nombre de la Empresa -->
        <h2 class="company-name">Explora Nuestras Ofertas Laborales</h2>
        <p class="company-subtitle">
            Como parte de nuestro compromiso con la excelencia,
            hemos habilitado esta sección de ofertas laborales para profesionales de alto impacto en búsqueda de
            un nuevo desafío en sectores de infraestructura o tecnología.
        </p>

        <!-- Acciones principales -->
        <div class="info-sidebar-actions">
            <button id="btnSubirCVGeneral" class="btn-primary-sidebar"
                ${!window.isAuthenticated ? 'disabled' : ''}
                style="border: none; width: 100%; display: block; text-align: center; ${!window.isAuthenticated ? 'opacity: 0.5; cursor: not-allowed;' : ''}"
                onclick="if(window.isAuthenticated) window.location.href='/actualizarDatos'">
                ${window.isAuthenticated ? 'Subir CV a base general' : 'Inicia sesión para subir CV'}
            </button>
        </div>

        <!-- Preguntas frecuentes -->
        <div class="info-sidebar-section">
            <h4>Preguntas frecuentes</h4>

            <div class="faq-accordion">
                <!-- FAQ Item 1 -->
                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>¿Cómo me postulo?</span>
                        <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p><strong>Postular es rápido y sencillo.</strong></p>
                        <p>Solo debes ingresar a la oferta laboral de tu interés y hacer clic en el botón <strong>"Quiero postular"</strong>. Asegúrate de que tu perfil esté completo y actualizado, ya que la información registrada será la que revisen las empresas.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>Actualiza tu perfil</span>
                        <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p><strong>Mantener tu perfil actualizado aumenta tus oportunidades laborales.</strong></p>
                        <p>Puedes editar tu información personal, experiencia, estudios y habilidades en cualquier momento desde la sección <strong>"Actualizar mis datos"</strong>.</p>
                        <p>Un perfil completo y actualizado permite a los reclutadores conocerte mejor y contactarte para oportunidades acordes a tu perfil.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>Recomendaciones</span>
                        <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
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
                        <p>Un perfil bien estructurado y honesto genera mayor confianza en los empleadores.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>Contacto con soporte</span>
                        <svg class="faq-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p><strong>Si tienes dudas o presentas algún inconveniente con la plataforma, nuestro equipo de soporte está disponible para ayudarte.</strong></p>
                        <p>Puedes contactarnos a través del siguiente correo: <a href="mailto:info@jobportal.com" style="color: #1e3a8a; text-decoration: underline;">info@jobportal.com</a></p>
                        <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una solución clara y efectiva.</p>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Inicializar el acordeón
    initFAQAccordion();
}

// ==========================================
// FUNCIONES GLOBALES PARA BOTONES
// ==========================================
window.aplicarOferta = function (jobId) {
    const job = appState.allJobs.find(j => j.id === jobId);
    if (job) {
        // Importar dinámicamente la función de jobs.js
        import('./jobs.js').then(module => {
            module.openApplyModal(job);
        });
    }
};

window.subirCV = function () {
    // Importar dinámicamente la función de jobs.js
    DOM.applyModal.classList.add('active');
    document.body.style.overflow = 'hidden';

};

window.guardarOferta = function (jobId) {
    // Importar dinámicamente userActions de app.js
    import('./app.js').then(module => {
        const wasAdded = module.userActions.toggleFavorite(jobId);

        // Actualizar botón en sidebar
        const btn = document.querySelector('.btn-secondary-sidebar');
        if (btn) {
            btn.textContent = wasAdded ? '⭐ Guardado' : '⭐ Guardar';
        }

        // Actualizar contadores
        import('./profile.js').then(profileModule => {
            profileModule.updateProfileCounters();
        });

        // Re-renderizar ofertas para actualizar estado visual
        import('./jobs.js').then(jobsModule => {
            jobsModule.renderJobs();
        });
    });
};

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    clearJobSidebar(); // Restaurar estado inicial
});
