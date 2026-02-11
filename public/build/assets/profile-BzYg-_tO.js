import{b as i,d,r as m}from"./iniciador-Dcu3q7AB.js";function y(){const e=document.getElementById("postulacionesSection");if(!e)return;const t=i.applications,o=e.querySelector(".section-content");if(t.length===0)o.innerHTML=`
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">📄</p>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">No tienes postulaciones</h3>
                <p style="font-size: 0.875rem;">Las ofertas a las que apliques aparecerán aquí</p>
            </div>
        `;else{const r=t.map(n=>{const s=i.allJobs.find(c=>c.id===n.jobId);return s?`
                <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <h4 style="font-weight: 600; margin-bottom: 0.5rem;">${s.titulo}</h4>
                    <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">${s.empresa}</p>
                    <p style="color: #9ca3af; font-size: 0.75rem;">
                        Postulado el ${s.salario}
                    </p>
                </div>
            `:""}).join("");o.innerHTML=r}e.style.display="block";const a=e.querySelector(".close-section");a.onclick=()=>{e.style.display="none"}}function p(){const e=document.getElementById("favoritosSection");if(!e)return;const t=i.allJobs.filter(r=>i.favorites.includes(r.id)),o=e.querySelector(".section-content");if(t.length===0)o.innerHTML=`
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">No tienes favoritos</h3>
                <p style="font-size: 0.875rem;">Guarda ofertas para verlas más tarde</p>
            </div>
        `;else{const r=t.map(n=>`
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">Trabajo: ${n.titulo}</h4>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">Empresa ${n.empresa}</p>
                        <p style="color: #9ca3af; font-size: 0.75rem;">
                            Departamento: ${n.departamento} • Salario: ${n.salario}
                        </p>
                    </div>
                    <button
                        onclick="removeFavorite(${n.id})"
                        style="background: #fee2e2; border: none; padding: 0.5rem; border-radius: 6px; cursor: pointer; color: #ef4444;"
                        title="Eliminar de favoritos"
                    >
                        ✕
                    </button>
                </div>
            </div>
        `).join("");o.innerHTML=r}e.style.display="block";const a=e.querySelector(".close-section");a.onclick=()=>{e.style.display="none"}}function u(e){d.toggleFavorite(e),p(),m()}function v(){alert("Funcionalidad de notificaciones en desarrollo")}function b(){alert("Funcionalidad de gestión de CV en desarrollo")}function g(){alert("Funcionalidad de configuración en desarrollo")}document.addEventListener("DOMContentLoaded",()=>{l()});function l(){const e=document.querySelector('[data-section="postulaciones"] .count');e&&(e.textContent=i.applications.length);const t=document.querySelector('[data-section="favoritos"] .count');t&&(t.textContent=i.favorites.length);const o=document.querySelector('[data-section="alertas"] .count');o&&(o.textContent="3")}window.removeFavorite=u;document.addEventListener("DOMContentLoaded",()=>{l()});export{u as removeFavorite,y as showApplicationsSection,b as showCVSection,p as showFavoritesSection,v as showNotificationsSection,g as showSettingsSection,l as updateProfileCounters};
