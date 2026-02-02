function s(){const e=document.getElementById("favoritosSection");if(!e)return;const t=appState.allJobs.filter(i=>appState.favorites.includes(i.id)),o=e.querySelector(".section-content");if(t.length===0)o.innerHTML=`
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                <p style="font-size: 3rem; margin-bottom: 1rem;">⭐</p>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">No tienes favoritos</h3>
                <p style="font-size: 0.875rem;">Guarda ofertas para verlas más tarde</p>
            </div>
        `;else{const i=t.map(n=>`
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <h4 style="font-weight: 600; margin-bottom: 0.5rem;">${n.titulo}</h4>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.25rem;">${n.empresa}</p>
                        <p style="color: #9ca3af; font-size: 0.75rem;">
                            📍 ${n.ubicacion} • 💰 ${n.salario}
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
        `).join("");o.innerHTML=i}e.style.display="block";const r=e.querySelector(".close-section");r.onclick=()=>{e.style.display="none"}}function a(e){userActions.toggleFavorite(e),s(),renderJobs(),console.log("❌ Oferta removida de favoritos:",e)}document.addEventListener("DOMContentLoaded",()=>{console.log("👤 Sistema de perfil inicializado"),l()});function l(){const e=document.querySelector('[data-section="postulaciones"] .count');e&&(e.textContent=appState.applications.length);const t=document.querySelector('[data-section="favoritos"] .count');t&&(t.textContent=appState.favorites.length);const o=document.querySelector('[data-section="alertas"] .count');o&&(o.textContent="3")}window.removeFavorite=a;
