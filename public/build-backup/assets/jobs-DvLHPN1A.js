function c(){const a=(appState.currentPage+1)*APP_CONFIG.itemsPerPage,s=appState.filteredJobs.slice(0,a);if(appState.filteredJobs.length===0){DOM.jobsList.innerHTML="",DOM.noResults.style.display="block",DOM.loadMoreBtn.style.display="none";return}DOM.noResults.style.display="none",DOM.jobsList.innerHTML=s.map(t=>r(t)).join(""),a>=appState.filteredJobs.length?DOM.loadMoreBtn.style.display="none":DOM.loadMoreBtn.style.display="block",u()}function r(e){const a=userActions.isFavorite(e.id),s=userActions.hasApplied(e.id);return`
        <article class="job-card" data-job-id="${e.id}">
            ${p(e)}
            
            <div class="job-main">
                <div class="job-company-logo">
                    <img src="${e.logo_empresa}" alt="${e.empresa}">
                </div>
                <div class="job-info">
                    <h3 class="job-title">${e.titulo}</h3>
                    <p class="job-company">${e.empresa}</p>
                    <div class="job-meta">
                        <span class="meta-item">📍 ${e.ubicacion}</span>
                        <span class="meta-item">💰 ${e.salario}</span>
                        <span class="meta-item">🕒 ${e.tiempo_publicado}</span>
                    </div>
                </div>
            </div>
            
            <div class="job-actions">
                <button class="btn-save ${a?"saved":""}" data-action="save">
                    ${a?"⭐ Guardado":"⭐ Guardar"}
                </button>
                <button class="btn-apply ${s?"disabled":""}" data-action="apply" ${s?"disabled":""}>
                    ${s?"✓ Postulado":"📄 Aplicar"}
                </button>
            </div>
            
            <!-- Detalles expandibles (ocultos por defecto) -->
            <div class="job-details" style="display: none;">
                <div class="job-description">
                    <h4>Descripción del puesto</h4>
                    <p>${e.descripcion}</p>
                </div>
                
                <div class="job-requirements">
                    <h4>Requisitos</h4>
                    <ul>
                        ${e.requisitos.map(t=>`<li>${t}</li>`).join("")}
                    </ul>
                </div>
                
                ${e.beneficios&&e.beneficios.length>0?`
                    <div class="job-benefits">
                        <h4>Beneficios</h4>
                        <ul>
                            ${e.beneficios.map(t=>`<li>${t}</li>`).join("")}
                        </ul>
                    </div>
                `:""}
            </div>
        </article>
    `}function p(e){const a=[];return e.urgente&&a.push('<span class="badge urgente">URGENTE</span>'),e.nuevo&&a.push('<span class="badge nuevo">NUEVO</span>'),e.destacado&&a.push('<span class="badge destacado">DESTACADO</span>'),a.length>0?`<div class="job-badges">${a.join("")}</div>`:""}function u(){document.querySelectorAll(".job-card").forEach(e=>{e.addEventListener("click",a=>{a.target.closest(".btn-save")||a.target.closest(".btn-apply")||b(e)})}),document.querySelectorAll(".btn-save").forEach(e=>{e.addEventListener("click",a=>{a.stopPropagation(),v(e)})}),document.querySelectorAll(".btn-apply").forEach(e=>{e.addEventListener("click",a=>{a.stopPropagation(),e.disabled||f(e)})})}function b(e){const a=e.querySelector(".job-details");a.style.display==="none"?(document.querySelectorAll(".job-details").forEach(s=>{s.style.display="none"}),a.style.display="block",e.style.background="#f9fafb"):(a.style.display="none",e.style.background="white")}function v(e){const a=e.closest(".job-card"),s=parseInt(a.dataset.jobId),t=userActions.toggleFavorite(s);t?(e.classList.add("saved"),e.textContent="⭐ Guardado"):(e.classList.remove("saved"),e.textContent="⭐ Guardar"),console.log(t?"⭐ Oferta guardada":"❌ Oferta removida de favoritos")}function f(e){const a=e.closest(".job-card"),s=parseInt(a.dataset.jobId),t=appState.allJobs.find(d=>d.id===s);if(!t){console.error("Oferta no encontrada");return}appState.selectedJob=t,y(t)}function y(e){DOM.applyJobInfo.innerHTML=`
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
    `,DOM.applyModal.classList.add("active"),document.body.style.overflow="hidden",console.log("📄 Modal de aplicación abierto para:",e.titulo)}function o(){DOM.applyModal.classList.remove("active"),document.body.style.overflow="auto",resetCVUpload(),appState.selectedJob=null,console.log("❌ Modal de aplicación cerrado")}var i;(i=DOM.closeModal)==null||i.addEventListener("click",o);var l;(l=DOM.cancelApply)==null||l.addEventListener("click",o);var n;(n=DOM.modalOverlay)==null||n.addEventListener("click",o);document.addEventListener("keydown",e=>{e.key==="Escape"&&DOM.applyModal.classList.contains("active")&&o()});DOM.loadMoreBtn.addEventListener("click",()=>{appState.currentPage++,c(),console.log(`📄 Página ${appState.currentPage+1} cargada`)});document.addEventListener("DOMContentLoaded",()=>{console.log("💼 Sistema de ofertas inicializado")});
