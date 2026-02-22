const $="modulepreload",P=function(e){return"/build/"+e},y={},h=function(t,o,i){let a=Promise.resolve();if(o&&o.length>0){document.getElementsByTagName("link");const r=document.querySelector("meta[property=csp-nonce]"),l=(r==null?void 0:r.nonce)||(r==null?void 0:r.getAttribute("nonce"));a=Promise.allSettled(o.map(u=>{if(u=P(u),u in y)return;y[u]=!0;const f=u.endsWith(".css"),j=f?'[rel="stylesheet"]':"";if(document.querySelector(`link[href="${u}"]${j}`))return;const p=document.createElement("link");if(p.rel=f?"stylesheet":$,f||(p.as="script"),p.crossOrigin="",p.href=u,l&&p.setAttribute("nonce",l),document.head.appendChild(p),f)return new Promise((M,F)=>{p.addEventListener("load",M),p.addEventListener("error",()=>F(new Error(`Unable to preload CSS for ${u}`)))})}))}function d(r){const l=new Event("vite:preloadError",{cancelable:!0});if(l.payload=r,window.dispatchEvent(l),!l.defaultPrevented)throw r}return a.then(r=>{for(const l of r||[])l.status==="rejected"&&d(l.reason);return t().catch(d)})},J={itemsPerPage:10};async function L(){try{const t=await(await fetch("/axvbsdhe")).json();return n.allJobs=t,t}catch{}}const n={allJobs:[],filteredJobs:[],currentPage:0,activeFilters:{search:"",location:"",fecha:"",categorias:[],modalidades:[]},sortBy:"relevancia",selectedJob:null,favorites:JSON.parse(localStorage.getItem("favorites")||"[]"),applications:JSON.parse(localStorage.getItem("applications")||"[]")},s={mainSearch:document.getElementById("mainSearch"),locationFilter:document.getElementById("locationFilter"),searchBtn:document.getElementById("searchBtn"),clearFilters:document.getElementById("clearFilters"),sortBy:document.getElementById("sortBy"),jobsList:document.getElementById("jobsList"),resultsCount:document.getElementById("resultsCount"),loadMoreBtn:document.getElementById("loadMoreJobs"),noResults:document.getElementById("noResults"),profileBtn:document.getElementById("profileBtn"),profileDropdown:document.getElementById("profileDropdown"),profileMenu:document.getElementById("profileMenu"),notificationsBtn:document.getElementById("notificationsBtn"),logoutBtn:document.getElementById("logoutBtn"),applyModal:document.getElementById("applyModal"),modalOverlay:document.getElementById("modalOverlay"),closeModal:document.getElementById("closeModal"),cancelApply:document.getElementById("cancelApply"),submitApplication:document.getElementById("submitApplication"),applyJobInfo:document.getElementById("applyJobInfo")},v={formatFileSize(e){if(e===0)return"0 Bytes";const t=1024,o=["Bytes","KB","MB"],i=Math.floor(Math.log(e)/Math.log(t));return Math.round(e/Math.pow(t,i)*100)/100+" "+o[i]},debounce(e,t){let o;return function(...a){const d=()=>{clearTimeout(o),e(...a)};clearTimeout(o),o=setTimeout(d,t)}},showMessage(e,t,o="error"){e.textContent=t,e.className=`message ${o}`,o==="success"&&setTimeout(()=>{e.style.display="none"},5e3)},showNotification(e,t="success"){let o=document.querySelector(".toast-container");o||(o=document.createElement("div"),o.className="toast-container",document.body.appendChild(o));const i=document.createElement("div");i.className=`toast ${t}`;let a="";t==="success"?a="✅":t==="error"?a="❌":a="ℹ️",i.innerHTML=`
            <span class="toast-icon">${a}</span>
            <span class="toast-message">${e}</span>
        `,o.appendChild(i),setTimeout(()=>{i.classList.add("hiding"),setTimeout(()=>{i.remove()},300)},5e3)}},w={toggleFavorite(e){const t=n.favorites.indexOf(e);return t>-1?n.favorites.splice(t,1):n.favorites.push(e),localStorage.setItem("favorites",JSON.stringify(n.favorites)),t===-1},isFavorite(e){return n.favorites.includes(e)},addApplication(e,t){const o={jobId:e,fecha:new Date().toISOString(),cv:t};n.applications.push(o),localStorage.setItem("applications",JSON.stringify(n.applications))},hasApplied(e){return n.applications.some(t=>t.jobId===e)}};function D(){if(!s.profileBtn||!s.profileDropdown)return;s.profileBtn.addEventListener("click",t=>{t.stopPropagation(),s.profileDropdown.classList.toggle("active")}),document.addEventListener("click",t=>{s.profileDropdown&&!s.profileDropdown.contains(t.target)&&s.profileDropdown.classList.remove("active")}),s.profileMenu.querySelectorAll("[data-section]").forEach(t=>{t.addEventListener("click",o=>{o.preventDefault();const i=t.dataset.section;O(i),s.profileDropdown.classList.remove("active")})})}function O(e){h(()=>import("./profile-Bq1YJsT3.js"),[]).then(t=>{switch(e){case"postulaciones":t.showApplicationsSection();break;case"favoritos":t.showFavoritesSection();break;case"alertas":t.showNotificationsSection();break;case"cv":t.showCVSection();break;case"configuracion":t.showSettingsSection();break}})}var E;(E=s.logoutBtn)==null||E.addEventListener("click",e=>{e.preventDefault(),confirm("¿Estás seguro de que deseas cerrar sesión?")});U();function T(){return window.innerWidth<1024}function q(e){if(T()){x(e);return}const t=document.getElementById("infoSidebar");t&&(t.innerHTML=`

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
                        <p>Solo debes ingresar a la oferta laboral de tu interés y hacer clic en el botón <strong>"Quiero postular"</strong>. Es recomendable subir tu CV o actualizar tu perfil ahora mismo para que los reclutadores lo vean cuanto antes.</p>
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
                        <p>Puedes editar tu información personal faltante, experiencia, estudios y habilidades en cualquier momento desde la sección <strong>"Actualizar mi Perfil"</strong>.</p>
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
                        <p><strong>Para familiarizarte con el sistema:</strong></p>
                        <ul>
                            <li>Sube tu CV como pdf para que nuestro sistema lo lea automáticamente.</li>
                            <li>Cuando subas tu archivo sé específico con las fechas en tu CV para un almacenamiento completo.</li>
                            <li>Si olvidate tus credenciales contacta con nosotros.</li>
                            <li>Si nuestro sistema no recopila todos tus datos, puedes actualizar sólo los datos que faltan manualmente.</li>
                            <li>Un perfil bien estructurado y honesto genera mayor confianza en los empleadores.</li>
                        </ul>
                        <p>Te deseamos éxitos en tu futuro empleo.</p>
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
                        <p>Puedes contactarnos a través del siguiente correo: <a href="gestion@corporacionibgroup.pe" style="color: #1e3a8a; text-decoration: underline;">gestion@corporacionibgroup.pe</a></p>
                        <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una solución clara y efectiva.</p>
                    </div>
                </div>
            </div>
        </div>







                </div>
            </div>

        </div>

    `,S())}function S(){document.querySelectorAll(".faq-question").forEach(t=>{const o=t.cloneNode(!0);t.parentNode.replaceChild(o,t)}),document.querySelectorAll(".faq-question").forEach(t=>{t.addEventListener("click",()=>{const o=t.parentElement,i=o.classList.contains("active");document.querySelectorAll(".faq-item").forEach(a=>{a.classList.remove("active")}),i||o.classList.add("active")})})}function x(e){const t=document.getElementById("jobDetailModal"),o=document.getElementById("jobDetailModalBody");!t||!o||(o.innerHTML=`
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
    `,t.classList.add("active"),t.style.display="flex",document.body.style.overflow="hidden")}function b(){const e=document.getElementById("jobDetailModal");e&&(e.classList.remove("active"),e.style.display="none",document.body.style.overflow="auto")}document.addEventListener("DOMContentLoaded",()=>{const e=document.getElementById("closeJobDetailModal"),t=document.getElementById("jobDetailOverlay");e&&e.addEventListener("click",b),t&&t.addEventListener("click",b),document.addEventListener("keydown",o=>{o.key==="Escape"&&b()})});document.addEventListener("click",function(e){if(e.target&&e.target.id==="btnSubirCVGeneral"&&!window.isAuthenticated){e.preventDefault(),alert(`Debes iniciar sesión para subir tu CV.

Haz clic en "Iniciar sesión" en la parte superior de la página.`);return}if(e.target&&e.target.id==="backend"){if(e.preventDefault(),!window.isAuthenticated){v.showNotification("Debes iniciar sesión para postular a empleos.","error");return}const t=e.target.getAttribute("data-jobid");if(!t)return;fetch("/postulaciones",{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').content},body:JSON.stringify({trabajo_id:t,tipo:"especifico"})}).then(o=>{if(!o.ok)throw new Error("Error en el servidor");return o.json()}).then(o=>v.showNotification(o.message,"success")).catch(o=>{v.showNotification("Hubo un problema al procesar la solicitud.","error")})}});function B(){const e=document.getElementById("infoSidebar");e&&(e.innerHTML=`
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
                        <p>Solo debes ingresar a la oferta laboral de tu interés y hacer clic en el botón <strong>"Quiero postular"</strong>. Es recomendable subir tu CV o actualizar tu perfil ahora mismo para que los reclutadores lo vean cuanto antes.</p>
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
                        <p>Puedes editar tu información personal faltante, experiencia, estudios y habilidades en cualquier momento desde la sección <strong>"Actualizar mi Perfil"</strong>.</p>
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
                        <p><strong>Para familiarizarte con el sistema:</strong></p>
                        <ul>
                            <li>Sube tu CV como pdf para que nuestro sistema lo lea automáticamente.</li>
                            <li>Cuando subas tu archivo sé específico con las fechas en tu CV para un almacenamiento completo.</li>
                            <li>Si olvidate tus credenciales contacta con nosotros.</li>
                            <li>Si nuestro sistema no recopila todos tus datos, puedes actualizar sólo los datos que faltan manualmente.</li>
                            <li>Un perfil bien estructurado y honesto genera mayor confianza en los empleadores.</li>
                        </ul>
                        <p>Te deseamos éxitos en tu futuro empleo.</p>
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
                        <p>Puedes contactarnos a través del siguiente correo: <a href="gestion@corporacionibgroup.pe" style="color: #1e3a8a; text-decoration: underline;">gestion@corporacionibgroup.pe</a></p>
                        <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una solución clara y efectiva.</p>
                    </div>
                </div>
            </div>
        </div>

    `,S())}window.aplicarOferta=function(e){const t=n.allJobs.find(o=>o.id===e);t&&h(()=>Promise.resolve().then(()=>V),void 0).then(o=>{o.openApplyModal(t)})};document.addEventListener("DOMContentLoaded",()=>{B()});const _=Object.freeze(Object.defineProperty({__proto__:null,clearJobSidebar:B,renderJobSidebar:q},Symbol.toStringTag,{value:"Module"}));function g(){const t=(n.currentPage+1)*J.itemsPerPage,o=n.filteredJobs.slice(0,t);if(n.filteredJobs.length===0){s.jobsList.innerHTML="",s.noResults.style.display="block",s.loadMoreBtn.style.display="none";return}s.noResults.style.display="none",s.jobsList.innerHTML=o.map(i=>z(i)).join(""),t>=n.filteredJobs.length?s.loadMoreBtn.style.display="none":s.loadMoreBtn.style.display="block",C()}function k(){const e=n.filteredJobs.length,t=e===1?"1 oferta encontrada":`${e.toLocaleString("es-PE")} ofertas encontradas`;s.resultsCount.textContent=t}function z(e){var t,o,i;return w.isFavorite(e.id),w.hasApplied(e.id),`
        <article class="job-card" data-job-id="${e.id}">
            ${A(e)}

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
    `}function A(e){const t=[];return e.urgente&&t.push('<span class="badge urgente">URGENTE</span>'),e.nuevo&&t.push('<span class="badge nuevo">NUEVO</span>'),e.destacado&&t.push('<span class="badge destacado">DESTACADO</span>'),t.length>0?`<div class="job-badges">${t.join("")}</div>`:""}function C(){document.querySelectorAll(".job-card").forEach(e=>{e.addEventListener("click",t=>{t.target.closest(".btn-save")||t.target.closest(".btn-apply")||N(e)})}),document.querySelectorAll(".btn-save").forEach(e=>{e.addEventListener("click",t=>{t.stopPropagation(),handleSaveJob(e)})}),document.querySelectorAll(".btn-apply").forEach(e=>{e.addEventListener("click",t=>{t.stopPropagation(),e.disabled||handleApplyJob(e)})})}async function N(e){const t=e.querySelector(".job-details"),o=parseInt(e.dataset.jobId);await L();const i=n.allJobs.find(a=>a.id===o);t.style.display==="none"?(document.querySelectorAll(".job-details").forEach(a=>{a.style.display="none"}),document.querySelectorAll(".job-card").forEach(a=>{a.style.background="white"}),i&&q(i)):(t.style.display="none",e.style.background="white",h(()=>Promise.resolve().then(()=>_),void 0).then(a=>{a.clearJobSidebar()}))}function m(){s.applyModal.classList.remove("active"),document.body.style.overflow="auto",n.selectedJob=null}function I(){var e,t,o;(e=s.closeModal)==null||e.addEventListener("click",m),(t=s.cancelApply)==null||t.addEventListener("click",m),(o=s.modalOverlay)==null||o.addEventListener("click",m),s.loadMoreBtn&&(s.loadMoreBtn.onclick=()=>{n.currentPage++,g()})}document.addEventListener("keydown",e=>{e.key==="Escape"&&s.applyModal.classList.contains("active")&&m()});document.addEventListener("DOMContentLoaded",()=>{});const V=Object.freeze(Object.defineProperty({__proto__:null,attachJobCardEvents:C,closeApplyModal:m,createJobBadges:A,renderJobs:g,setupJobsEventListeners:I,updateResultsCount:k},Symbol.toStringTag,{value:"Module"}));function c(){let e=[...n.allJobs];if(n.activeFilters.search){const t=n.activeFilters.search.toLowerCase();e=e.filter(o=>o.titulo.toLowerCase().includes(t)||o.empresa.toLowerCase().includes(t)||o.descripcion.toLowerCase().includes(t)||o.ubicacion.toLowerCase().includes(t))}if(n.activeFilters.location&&(e=e.filter(t=>{const o=String(t.departamento||"").toLowerCase(),i=String(n.activeFilters.location).toLowerCase();return o===i})),n.activeFilters.tipo){const t=n.activeFilters.tipo.toLowerCase();e=e.filter(o=>{var a;return String(((a=o.detalles)==null?void 0:a.jornada)||"").toLowerCase()===t})}if(n.activeFilters.modalidades.length>0){const t=n.activeFilters.modalidades[0].toLowerCase();e=e.filter(o=>{var a;return String(((a=o.detalles)==null?void 0:a.modalidad)||"").toLowerCase()===t})}n.activeFilters.categorias.length>0&&(e=e.filter(t=>{const o=t.area;return n.activeFilters.categorias.includes(o)})),n.activeFilters.modalidades.length>0&&(e=e.filter(t=>{var i;const o=(i=t.detalles)==null?void 0:i.modalidad;return n.activeFilters.modalidades.includes(o)})),e=R(e,n.sortBy),n.filteredJobs=e,n.currentPage=0,k(),g()}function R(e,t){const o=[...e];switch(t){case"fecha":return o.sort((i,a)=>new Date(a.fecha_publicacion)-new Date(i.fecha_publicacion));case"salario":return o.sort((i,a)=>{const d=r=>{if(r.includes("convenir"))return 0;const l=r.match(/[\d,]+/);return l?parseFloat(l[0].replace(",","")):0};return d(a.salario)-d(i.salario)});case"relevancia":default:return o.sort((i,a)=>{const d=(i.urgente?4:0)+(i.nuevo?2:0)+(i.destacado?1:0);return(a.urgente?4:0)+(a.nuevo?2:0)+(a.destacado?1:0)-d})}}function Q(){const e=document.getElementById("filterUbicacion");e&&e.addEventListener("change",a=>{n.activeFilters.location=a.target.value,c()});const t=document.getElementById("filterArea");t&&t.addEventListener("change",a=>{n.activeFilters.categorias=a.target.value?[a.target.value]:[],c()});const o=document.getElementById("filterTipo");o&&o.addEventListener("change",a=>{n.activeFilters.tipo=a.target.value,c()});const i=document.getElementById("filterModalidad");if(i&&i.addEventListener("change",a=>{n.activeFilters.modalidades=a.target.value?[a.target.value]:[],c()}),s.mainSearch){const a=v.debounce(()=>{n.activeFilters.search=s.mainSearch.value.trim(),c()},300);s.mainSearch.addEventListener("input",a)}s.searchBtn&&s.searchBtn.addEventListener("click",()=>{n.activeFilters.search=s.mainSearch.value.trim(),n.activeFilters.location=s.locationFilter.value,c()}),s.locationFilter&&s.locationFilter.addEventListener("change",()=>{n.activeFilters.location=s.locationFilter.value,c()}),s.sortBy&&s.sortBy.addEventListener("change",a=>{n.sortBy=a.target.value,c()}),s.clearFilters&&s.clearFilters.addEventListener("click",()=>{s.mainSearch&&(s.mainSearch.value=""),s.locationFilter&&(s.locationFilter.value=""),document.querySelectorAll('input[name="fecha"]').forEach(a=>{a.checked=!1}),document.querySelectorAll('input[name="categoria"]').forEach(a=>{a.checked=!1}),document.querySelectorAll('input[name="modalidad"]').forEach(a=>{a.checked=!1}),e&&(e.value=""),t&&(t.value=""),o&&(o.value=""),i&&(i.value=""),s.sortBy&&(s.sortBy.value="relevancia"),n.activeFilters={search:"",location:"",fecha:"",categorias:[],modalidades:[],tipo:""},n.sortBy="relevancia",c()})}document.addEventListener("DOMContentLoaded",()=>{setTimeout(()=>{document.querySelectorAll('input[name="fecha"]'),document.querySelectorAll('input[name="categoria"]'),document.querySelectorAll('input[name="modalidad"]')},500),Q()});function U(){document.addEventListener("DOMContentLoaded",async()=>{await L(),n.filteredJobs=[...n.allJobs],c(),I(),D(),n.allJobs.length>0&&g()})}export{s as D,h as _,U as a,n as b,k as c,V as j,g as r,v as u};
