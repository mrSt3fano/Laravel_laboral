/* ==========================================
   SIDEBAR DINÁMICO - DETALLE DE OFERTA
   ========================================== */

import { DOM, appState } from './app.js';

// ==========================================
// RENDERIZAR DETALLES DE OFERTA AL LADO DERECHO
// ==========================================
export function renderJobSidebar(job) {
    const sidebar = document.getElementById('infoSidebar');

    if (!sidebar) {
        console.error('❌ No se encontró #infoSidebar');
        return;
    }

    sidebar.innerHTML = `

        <!-- Título del puesto -->
        <h2 class="company-name">${job.titulo}</h2>
        <p class="company-subtitle">${job.empresa}</p>

        <!-- Información básica -->

        <div class="job-main">
                <div class="job-info">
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

                <button class="btn-primary-postular" id="backend" data-jobid="${job.id}">
                    Quiero postular
                </button>
                <button class="btn-secondary-sidebar" onclick="window.guardarOferta(${job.id})">
                    ${appState.favorites.includes(job.id) ? ' Guardado' : ' Guardar'}
                </button>
            </div>

            <div class="info-sidebar-section">
            <h4>Preguntas frecuentes</h4>
            <ul>
                <li><a href="#" onclick="alert('¿Cómo me postulo?')">¿Cómo me postulo?</a></li>
                <li><a href="#" onclick="alert('Actualiza tu perfil')">Actualiza tu perfil</a></li>
                <li><a href="#" onclick="alert('Recomendaciones')">Recomendaciones</a></li>
                <li><a href="#" onclick="alert('Contacto con soporte')">Contacto con soporte</a></li>
            </ul>
        </div>

        </div>

    `;

    console.log(' Sidebar actualizado con:', job.titulo);
}


// ==========================================
// ENVIAR AL BACKEND POSTULACIÓN DE USUARIO
// ==========================================
document.addEventListener('click', function (e) {
    // Verificamos si lo que se clickeó es el botón 'backend'
    if (e.target && e.target.id === 'backend') {
        e.preventDefault();
        const idCapturado = e.target.getAttribute('data-jobid');

        console.log("Botón detectado, iniciando envío...");
        if (!idCapturado) {
            console.error("No se pudo obtener el ID del trabajo");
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
            .then(data => alert(data.message))
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un problema al procesar la solicitud.');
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
            <button id="btnSubirCVGeneral" class="btn-primary-sidebar" style="border: none; width: 100%; display: block; text-align: center;">
                Subir CV a base general
            </button>
            <button class="btn-secondary-sidebar" onclick="alert('Función de compartir')">Compartir</button>
        </div>

        <!-- Preguntas frecuentes -->
        <div class="info-sidebar-section">
            <h4>Preguntas frecuentes</h4>
            <ul>
                <li><a href="#" onclick="alert('¿Cómo me postulo?')">¿Cómo me postulo?</a></li>
                <li><a href="#" onclick="alert('Actualiza tu perfil')">Actualiza tu perfil</a></li>
                <li><a href="#" onclick="alert('Recomendaciones')">Recomendaciones</a></li>
                <li><a href="#" onclick="alert('Contacto con soporte')">Contacto con soporte</a></li>
            </ul>
        </div>
    `;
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
    console.log('📱 Sistema de sidebar dinámico inicializado');
    clearJobSidebar(); // Restaurar estado inicial
});
