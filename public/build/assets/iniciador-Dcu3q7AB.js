const __vite__mapDeps=(i,m=__vite__mapDeps,d=(m.f||(m.f=["assets/cv-upload-CDRHM6c4.js","assets/profile-BzYg-_tO.js"])))=>i.map(i=>d[i]);
const J="modulepreload",O=function(e){return"/build/"+e},w={},m=function(t,o,i){let a=Promise.resolve();if(o&&o.length>0){document.getElementsByTagName("link");const r=document.querySelector("meta[property=csp-nonce]"),l=(r==null?void 0:r.nonce)||(r==null?void 0:r.getAttribute("nonce"));a=Promise.allSettled(o.map(u=>{if(u=O(u),u in w)return;w[u]=!0;const v=u.endsWith(".css"),_=v?'[rel="stylesheet"]':"";if(document.querySelector(`link[href="${u}"]${_}`))return;const p=document.createElement("link");if(p.rel=v?"stylesheet":J,v||(p.as="script"),p.crossOrigin="",p.href=u,l&&p.setAttribute("nonce",l),document.head.appendChild(p),v)return new Promise(($,D)=>{p.addEventListener("load",$),p.addEventListener("error",()=>D(new Error(`Unable to preload CSS for ${u}`)))})}))}function d(r){const l=new Event("vite:preloadError",{cancelable:!0});if(l.payload=r,window.dispatchEvent(l),!l.defaultPrevented)throw r}return a.then(r=>{for(const l of r||[])l.status==="rejected"&&d(l.reason);return t().catch(d)})},L={itemsPerPage:10,maxFileSize:5242880,acceptedMimeTypes:["application/pdf","application/msword","application/vnd.openxmlformats-officedocument.wordprocessingml.document"],acceptedExtensions:[".pdf",".doc",".docx"]};async function h(){try{const t=await(await fetch("/mostrarr")).json();return s.allJobs=t,t}catch{}}const s={allJobs:[],filteredJobs:[],currentPage:0,activeFilters:{search:"",location:"",fecha:"",categorias:[],modalidades:[]},sortBy:"relevancia",selectedJob:null,favorites:JSON.parse(localStorage.getItem("favorites")||"[]"),applications:JSON.parse(localStorage.getItem("applications")||"[]")},n={mainSearch:document.getElementById("mainSearch"),locationFilter:document.getElementById("locationFilter"),searchBtn:document.getElementById("searchBtn"),clearFilters:document.getElementById("clearFilters"),sortBy:document.getElementById("sortBy"),jobsList:document.getElementById("jobsList"),resultsCount:document.getElementById("resultsCount"),loadMoreBtn:document.getElementById("loadMoreJobs"),noResults:document.getElementById("noResults"),profileBtn:document.getElementById("profileBtn"),profileDropdown:document.getElementById("profileDropdown"),profileMenu:document.getElementById("profileMenu"),notificationsBtn:document.getElementById("notificationsBtn"),logoutBtn:document.getElementById("logoutBtn"),applyModal:document.getElementById("applyModal"),modalOverlay:document.getElementById("modalOverlay"),closeModal:document.getElementById("closeModal"),cancelApply:document.getElementById("cancelApply"),submitApplication:document.getElementById("submitApplication"),applyJobInfo:document.getElementById("applyJobInfo"),uploadArea:document.getElementById("uploadArea"),cvFileInput:document.getElementById("cvFileInput"),cvFilePreview:document.getElementById("cvFilePreview"),cvFileName:document.getElementById("cvFileName"),cvFileSize:document.getElementById("cvFileSize"),removeCvBtn:document.getElementById("removeCvBtn"),cvProgressContainer:document.getElementById("cvProgressContainer"),cvProgressFill:document.getElementById("cvProgressFill"),cvProgressText:document.getElementById("cvProgressText"),cvMessage:document.getElementById("cvMessage")},q={formatFileSize(e){if(e===0)return"0 Bytes";const t=1024,o=["Bytes","KB","MB"],i=Math.floor(Math.log(e)/Math.log(t));return Math.round(e/Math.pow(t,i)*100)/100+" "+o[i]},debounce(e,t){let o;return function(...a){const d=()=>{clearTimeout(o),e(...a)};clearTimeout(o),o=setTimeout(d,t)}},showMessage(e,t,o="error"){e.textContent=t,e.className=`message ${o}`,o==="success"&&setTimeout(()=>{e.style.display="none"},5e3)}},g={toggleFavorite(e){const t=s.favorites.indexOf(e);return t>-1?s.favorites.splice(t,1):s.favorites.push(e),localStorage.setItem("favorites",JSON.stringify(s.favorites)),t===-1},isFavorite(e){return s.favorites.includes(e)},addApplication(e,t){const o={jobId:e,fecha:new Date().toISOString(),cv:t};s.applications.push(o),localStorage.setItem("applications",JSON.stringify(s.applications))},hasApplied(e){return s.applications.some(t=>t.jobId===e)}};function B(){if(!n.profileBtn||!n.profileDropdown)return;n.profileBtn.addEventListener("click",t=>{t.stopPropagation(),n.profileDropdown.classList.toggle("active")}),document.addEventListener("click",t=>{n.profileDropdown&&!n.profileDropdown.contains(t.target)&&n.profileDropdown.classList.remove("active")}),n.profileMenu.querySelectorAll("[data-section]").forEach(t=>{t.addEventListener("click",o=>{o.preventDefault();const i=t.dataset.section;x(i),n.profileDropdown.classList.remove("active")})})}function x(e){m(()=>import("./profile-BzYg-_tO.js"),[]).then(t=>{switch(e){case"postulaciones":t.showApplicationsSection();break;case"favoritos":t.showFavoritesSection();break;case"alertas":t.showNotificationsSection();break;case"cv":t.showCVSection();break;case"configuracion":t.showSettingsSection();break}})}var E;(E=n.logoutBtn)==null||E.addEventListener("click",e=>{e.preventDefault(),confirm("¿Estás seguro de que deseas cerrar sesión?")});W();const T=Object.freeze(Object.defineProperty({__proto__:null,APP_CONFIG:L,DOM:n,appState:s,obtener:h,setupProfileDropdown:B,userActions:g,utils:q},Symbol.toStringTag,{value:"Module"}));function z(){return window.innerWidth<1024}function S(e){if(z()){R(e);return}const t=document.getElementById("infoSidebar");t&&(t.innerHTML=`

        <!-- Título del puesto -->
        <h2 class="company-name">${e.titulo}</h2>
        <p class="company-subtitle">${e.empresa}</p>

        <!-- Información básica -->

        <div class="job-main">
                <div class="job-info">
                <p class="job-company"><strong>Área:</strong> ${e.area}</p>
                    <p class="job-company"><strong>Ubicación:</strong> ${e.ubicacion}</p>
                        <div class="job-meta">
                            <span class="meta-item"><strong>Salario:</strong> ${e.salario}</span>
                        </div>
                        <div class="job-tags">
                            <span class="job-tag">${e.detalles.jornada}</span>
                            <span class="job-tag">${e.detalles.modalidad}</span>
                        </div>
                </div>
        </div>

        <div class="job-main">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${e.descripcion||"General"}</p>
                </div>

                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${e.requisitos}
                    </ul>
                </div>

                <div class="job-requirements">
                    <h4>Web</h4>
                    <ul>
                        ${e.web}
                    </ul>
                </div>

                <div class="job-requirements">
                    <h4>Número de contacto</h4>
                    <ul>
                        ${e.numContacto}
                    </ul>
                </div>



                 <!-- Acciones -->
            <div class="info-sidebar-actions">

                <button class="btn-primary-postular" id="backend" data-jobid="${e.id}"
                    ${window.isAuthenticated?"":"disabled"}
                    style="${window.isAuthenticated?"":"opacity: 0.5; cursor: not-allowed;"}">
                    ${window.isAuthenticated?"Quiero postular":"Inicia sesión para postular"}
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

    `,I())}function I(){document.querySelectorAll(".faq-question").forEach(t=>{const o=t.cloneNode(!0);t.parentNode.replaceChild(o,t)}),document.querySelectorAll(".faq-question").forEach(t=>{t.addEventListener("click",()=>{const o=t.parentElement,i=o.classList.contains("active");document.querySelectorAll(".faq-item").forEach(a=>{a.classList.remove("active")}),i||o.classList.add("active")})})}function R(e){const t=document.getElementById("jobDetailModal"),o=document.getElementById("jobDetailModalBody");!t||!o||(o.innerHTML=`
        <!-- Título del puesto -->
        <h2 class="company-name">${e.titulo}</h2>
        <p class="company-subtitle">${e.empresa}</p>

        <!-- Información básica -->
        <div class="job-main">
            <div class="job-info">
            <p class="job-company"><strong>Área:</strong> ${e.area}</p>
                <p class="job-company"><strong>Ubicación:</strong> ${e.ubicacion}</p>
                <div class="job-meta">
                    <span class="meta-item"><strong>Salario:</strong> ${e.salario}</span>
                </div>
                <div class="job-tags">
                    <span class="job-tag">${e.detalles.jornada}</span>
                    <span class="job-tag">${e.detalles.modalidad}</span>
                </div>
            </div>
        </div>

        <div class="job-main">
            <div class="job-description">
                <h4>Descripción del puesto</h4>
                <p>${e.descripcion||"General"}</p>
            </div>

            <div class="job-requirements">
                <h4>Requisitos</h4>
                <ul>
                    ${e.requisitos}
                </ul>
            </div>

            <div class="job-requirements">
                <h4>Web</h4>
                <ul>
                    ${e.web}
                </ul>
            </div>

            <div class="job-requirements">
                <h4>Número de contacto</h4>
                <ul>
                    ${e.numContacto}
                </ul>
            </div>

            <!-- Acciones -->
            <div class="info-sidebar-actions">
                <button class="btn-primary-postular" id="backend" data-jobid="${e.id}"
                    ${window.isAuthenticated?"":"disabled"}
                    style="${window.isAuthenticated?"":"opacity: 0.5; cursor: not-allowed;"}">
                    ${window.isAuthenticated?"Quiero postular":"Inicia sesión para postular"}
                </button>
            </div>
        </div>
    `,t.style.display="block",document.body.style.overflow="hidden")}function y(){const e=document.getElementById("jobDetailModal");e&&(e.style.display="none",document.body.style.overflow="auto")}document.addEventListener("DOMContentLoaded",()=>{const e=document.getElementById("closeJobDetailModal"),t=document.getElementById("jobDetailOverlay");e&&e.addEventListener("click",y),t&&t.addEventListener("click",y),document.addEventListener("keydown",o=>{o.key==="Escape"&&y()})});document.addEventListener("click",function(e){if(e.target&&e.target.id==="btnSubirCVGeneral"&&!window.isAuthenticated){e.preventDefault(),alert(`Debes iniciar sesión para subir tu CV.

Haz clic en "Iniciar sesión" en la parte superior de la página.`);return}if(e.target&&e.target.id==="backend"){if(e.preventDefault(),!window.isAuthenticated){alert(`Debes iniciar sesión para postular a empleos.

Haz clic en "Iniciar sesión" en la parte superior de la página.`);return}const t=e.target.getAttribute("data-jobid");if(!t)return;fetch("/postulaciones",{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({trabajo_id:t,tipo:"especifico"})}).then(o=>{if(!o.ok)throw new Error("Error en el servidor");return o.json()}).then(o=>alert(o.message)).catch(o=>{alert("Hubo un problema al procesar la solicitud.")})}});function A(){const e=document.getElementById("infoSidebar");e&&(e.innerHTML=`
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
                style="border: none; width: 100%; display: block; text-align: center; ${window.isAuthenticated?"":"opacity: 0.5; cursor: not-allowed;"}">
                ${window.isAuthenticated?"Subir CV a base general":"Inicia sesión para subir CV"}
            </button>
            <button class="btn-secondary-sidebar" onclick="alert('Función de compartir en desarrollo')">Compartir</button>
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
    `,I())}window.aplicarOferta=function(e){const t=s.allJobs.find(o=>o.id===e);t&&m(()=>Promise.resolve().then(()=>P),void 0).then(o=>{o.openApplyModal(t)})};window.subirCV=function(){n.applyModal.classList.add("active"),document.body.style.overflow="hidden"};window.guardarOferta=function(e){m(()=>Promise.resolve().then(()=>T),void 0).then(t=>{const o=t.userActions.toggleFavorite(e),i=document.querySelector(".btn-secondary-sidebar");i&&(i.textContent=o?" Guardado":" Guardar"),m(()=>import("./profile-BzYg-_tO.js"),[]).then(a=>{a.updateProfileCounters()}),m(()=>Promise.resolve().then(()=>P),void 0).then(a=>{a.renderJobs()})})};document.addEventListener("DOMContentLoaded",()=>{A()});const N=Object.freeze(Object.defineProperty({__proto__:null,clearJobSidebar:A,renderJobSidebar:S},Symbol.toStringTag,{value:"Module"}));function b(){const t=(s.currentPage+1)*L.itemsPerPage,o=s.filteredJobs.slice(0,t);if(s.filteredJobs.length===0){n.jobsList.innerHTML="",n.noResults.style.display="block",n.loadMoreBtn.style.display="none";return}n.noResults.style.display="none",n.jobsList.innerHTML=o.map(i=>V(i)).join(""),t>=s.filteredJobs.length?n.loadMoreBtn.style.display="none":n.loadMoreBtn.style.display="block",C()}function k(){const e=s.filteredJobs.length,t=e===1?"1 oferta encontrada":`${e.toLocaleString("es-PE")} ofertas encontradas`;n.resultsCount.textContent=t}function V(e){var t,o,i;return g.isFavorite(e.id),g.hasApplied(e.id),`
        <article class="job-card" data-job-id="${e.id}">
            ${j(e)}

            <div class="job-main">
                <div class="job-info">
                    <h3 class="job-title">${e.titulo}</h3>
                    <p class="job-company">${e.departamento}</p>
                    <p class="job-company">${e.ubicacion}</p>
                    <div class="job-meta">
                        <span class="meta-item">${((t=e.detalles)==null?void 0:t.categoria)||"General"}</span>
                    </div>
                    <div class="job-tags">
                        <span class="job-tag">${((o=e.detalles)==null?void 0:o.jornada)||"General"}</span>
                        <span class="job-tag">${((i=e.detalles)==null?void 0:i.modalidad)||"General"}</span>

                    </div>
                </div>
            </div>

            <div class="job-details" style="display: none;">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${e.descripcion||"General"}</p>
                </div>

                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${e.requisitos}
                    </ul>
                </div>



                <div class="job-actions" style="display: flex; gap: 1rem; margin-top: 1rem;">

                </div>
            </div>
        </article>
    `}function j(e){const t=[];return e.urgente&&t.push('<span class="badge urgente">URGENTE</span>'),e.nuevo&&t.push('<span class="badge nuevo">NUEVO</span>'),e.destacado&&t.push('<span class="badge destacado">DESTACADO</span>'),t.length>0?`<div class="job-badges">${t.join("")}</div>`:""}function C(){document.querySelectorAll(".job-card").forEach(e=>{e.addEventListener("click",t=>{t.target.closest(".btn-save")||t.target.closest(".btn-apply")||Q(e)})}),document.querySelectorAll(".btn-save").forEach(e=>{e.addEventListener("click",t=>{t.stopPropagation(),F(e)})}),document.querySelectorAll(".btn-apply").forEach(e=>{e.addEventListener("click",t=>{t.stopPropagation(),e.disabled||handleApplyJob(e)})})}async function Q(e){const t=e.querySelector(".job-details"),o=parseInt(e.dataset.jobId);await h();const i=s.allJobs.find(a=>a.id===o);t.style.display==="none"?(document.querySelectorAll(".job-details").forEach(a=>{a.style.display="none"}),document.querySelectorAll(".job-card").forEach(a=>{a.style.background="white"}),i&&S(i)):(t.style.display="none",e.style.background="white",m(()=>Promise.resolve().then(()=>N),void 0).then(a=>{a.clearJobSidebar()}))}function F(e){const t=e.closest(".job-card"),o=parseInt(t.dataset.jobId);g.toggleFavorite(o)?(e.classList.add("saved"),e.textContent="Guardado"):(e.classList.remove("saved"),e.textContent="Guardar")}function G(e){n.applyJobInfo.innerHTML=`
        <div style="padding: 1rem; background: #f9fafb; border-radius: 8px; margin-bottom: 1rem;">
            <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">
                ${e.titulo}
            </h4>
            <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">
                ${e.empresa}
            </p>
            <p style="color: #9ca3af; font-size: 0.75rem;">
                📍 ${e.ubicacion} • 💰 ${e.salario}
            </p>
        </div>
    `,n.applyModal.classList.add("active"),document.body.style.overflow="hidden"}function f(){n.applyModal.classList.remove("active"),document.body.style.overflow="auto",m(()=>import("./cv-upload-CDRHM6c4.js"),__vite__mapDeps([0,1])).then(e=>{e.resetCVUpload()}),s.selectedJob=null}function M(){var e,t,o;(e=n.closeModal)==null||e.addEventListener("click",f),(t=n.cancelApply)==null||t.addEventListener("click",f),(o=n.modalOverlay)==null||o.addEventListener("click",f),n.loadMoreBtn&&(n.loadMoreBtn.onclick=()=>{s.currentPage++,b()})}document.addEventListener("keydown",e=>{e.key==="Escape"&&n.applyModal.classList.contains("active")&&f()});document.addEventListener("DOMContentLoaded",()=>{});const P=Object.freeze(Object.defineProperty({__proto__:null,attachJobCardEvents:C,closeApplyModal:f,createJobBadges:j,handleSaveJob:F,openApplyModal:G,renderJobs:b,setupJobsEventListeners:M,updateResultsCount:k},Symbol.toStringTag,{value:"Module"}));function c(){let e=[...s.allJobs];if(s.activeFilters.search){const t=s.activeFilters.search.toLowerCase();e=e.filter(o=>o.titulo.toLowerCase().includes(t)||o.empresa.toLowerCase().includes(t)||o.descripcion.toLowerCase().includes(t)||o.ubicacion.toLowerCase().includes(t))}if(s.activeFilters.location&&(e=e.filter(t=>{const o=String(t.departamento||"").toLowerCase(),i=String(s.activeFilters.location).toLowerCase();return o===i})),s.activeFilters.tipo){const t=s.activeFilters.tipo.toLowerCase();e=e.filter(o=>{var a;return String(((a=o.detalles)==null?void 0:a.jornada)||"").toLowerCase()===t})}if(s.activeFilters.modalidades.length>0){const t=s.activeFilters.modalidades[0].toLowerCase();e=e.filter(o=>{var a;return String(((a=o.detalles)==null?void 0:a.modalidad)||"").toLowerCase()===t})}s.activeFilters.categorias.length>0&&(e=e.filter(t=>{const o=t.area;return s.activeFilters.categorias.includes(o)})),s.activeFilters.modalidades.length>0&&(e=e.filter(t=>{var i;const o=(i=t.detalles)==null?void 0:i.modalidad;return s.activeFilters.modalidades.includes(o)})),e=U(e,s.sortBy),s.filteredJobs=e,s.currentPage=0,k(),b()}function U(e,t){const o=[...e];switch(t){case"fecha":return o.sort((i,a)=>new Date(a.fecha_publicacion)-new Date(i.fecha_publicacion));case"salario":return o.sort((i,a)=>{const d=r=>{if(r.includes("convenir"))return 0;const l=r.match(/[\d,]+/);return l?parseFloat(l[0].replace(",","")):0};return d(a.salario)-d(i.salario)});case"relevancia":default:return o.sort((i,a)=>{const d=(i.urgente?4:0)+(i.nuevo?2:0)+(i.destacado?1:0);return(a.urgente?4:0)+(a.nuevo?2:0)+(a.destacado?1:0)-d})}}function H(){const e=document.getElementById("filterUbicacion");e&&e.addEventListener("change",a=>{s.activeFilters.location=a.target.value,c()});const t=document.getElementById("filterArea");t&&t.addEventListener("change",a=>{s.activeFilters.categorias=a.target.value?[a.target.value]:[],c()});const o=document.getElementById("filterTipo");o&&o.addEventListener("change",a=>{s.activeFilters.tipo=a.target.value,c()});const i=document.getElementById("filterModalidad");if(i&&i.addEventListener("change",a=>{s.activeFilters.modalidades=a.target.value?[a.target.value]:[],c()}),n.mainSearch){const a=q.debounce(()=>{s.activeFilters.search=n.mainSearch.value.trim(),c()},300);n.mainSearch.addEventListener("input",a)}n.searchBtn&&n.searchBtn.addEventListener("click",()=>{s.activeFilters.search=n.mainSearch.value.trim(),s.activeFilters.location=n.locationFilter.value,c()}),n.locationFilter&&n.locationFilter.addEventListener("change",()=>{s.activeFilters.location=n.locationFilter.value,c()}),n.sortBy&&n.sortBy.addEventListener("change",a=>{s.sortBy=a.target.value,c()}),n.clearFilters&&n.clearFilters.addEventListener("click",()=>{n.mainSearch&&(n.mainSearch.value=""),n.locationFilter&&(n.locationFilter.value=""),document.querySelectorAll('input[name="fecha"]').forEach(a=>{a.checked=!1}),document.querySelectorAll('input[name="categoria"]').forEach(a=>{a.checked=!1}),document.querySelectorAll('input[name="modalidad"]').forEach(a=>{a.checked=!1}),e&&(e.value=""),t&&(t.value=""),o&&(o.value=""),i&&(i.value=""),n.sortBy&&(n.sortBy.value="relevancia"),s.activeFilters={search:"",location:"",fecha:"",categorias:[],modalidades:[],tipo:""},s.sortBy="relevancia",c()})}document.addEventListener("DOMContentLoaded",()=>{setTimeout(()=>{document.querySelectorAll('input[name="fecha"]'),document.querySelectorAll('input[name="categoria"]'),document.querySelectorAll('input[name="modalidad"]')},500),H()});function W(){document.addEventListener("DOMContentLoaded",async()=>{await h(),s.filteredJobs=[...s.allJobs],c(),M(),B(),s.allJobs.length>0&&b()})}export{L as A,n as D,m as _,W as a,s as b,k as c,g as d,f as e,T as f,P as j,b as r,q as u};
