import{u as a,b as r,_ as c}from"./iniciador-Blp8vrZ2.js";function l(){document.querySelectorAll(".faq-question").forEach(o=>{const t=o.cloneNode(!0);o.parentNode.replaceChild(t,o)}),document.querySelectorAll(".faq-question").forEach(o=>{o.addEventListener("click",()=>{const t=o.parentElement,i=t.classList.contains("active");document.querySelectorAll(".faq-item").forEach(s=>{s.classList.remove("active")}),i||t.classList.add("active")})})}function n(){const e=document.getElementById("jobDetailModal");e&&(e.classList.remove("active"),e.style.display="none",document.body.style.overflow="auto")}document.addEventListener("DOMContentLoaded",()=>{const e=document.getElementById("closeJobDetailModal"),o=document.getElementById("jobDetailOverlay");e&&e.addEventListener("click",n),o&&o.addEventListener("click",n),document.addEventListener("keydown",t=>{t.key==="Escape"&&n()})});document.addEventListener("click",function(e){if(e.target&&e.target.id==="btnSubirCVGeneral"&&!window.isAuthenticated){e.preventDefault(),alert(`Debes iniciar sesión para subir tu CV.

Haz clic en "Iniciar sesión" en la parte superior de la página.`);return}if(e.target&&e.target.id==="backend"){if(e.preventDefault(),!window.isAuthenticated){a.showNotification("Debes iniciar sesión para postular a empleos.","error");return}const o=e.target.getAttribute("data-jobid");if(!o)return;fetch("/postulaciones",{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({trabajo_id:o,tipo:"especifico"})}).then(t=>{if(!t.ok)throw new Error("Error en el servidor");return t.json()}).then(t=>a.showNotification(t.message,"success")).catch(t=>{a.showNotification("Hubo un problema al procesar la solicitud.","error")})}});function d(){const e=document.getElementById("infoSidebar");e&&(e.innerHTML=`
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
                ${window.isAuthenticated?"":"disabled"}
                style="border: none; width: 100%; display: block; text-align: center; ${window.isAuthenticated?"":"opacity: 0.5; cursor: not-allowed;"}"
                onclick="if(window.isAuthenticated) window.location.href='/subir'">
                ${window.isAuthenticated?"Subir CV a base general":"Inicia sesión para subir CV"}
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
    `,l())}window.aplicarOferta=function(e){const o=r.allJobs.find(t=>t.id===e);o&&c(()=>import("./iniciador-Blp8vrZ2.js").then(t=>t.j),[]).then(t=>{t.openApplyModal(o)})};document.addEventListener("DOMContentLoaded",()=>{d()});
