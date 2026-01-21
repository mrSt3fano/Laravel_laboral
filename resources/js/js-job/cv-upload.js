/* ==========================================
   UPLOAD DE CV
   ==========================================
   Maneja la carga de archivos CV:
   - Validación de archivos (MIME + extensión)
   - Drag & drop
   - Vista previa
   - Barra de progreso
   - Envío simulado (preparado para Laravel)
   ========================================== */

// Variable para almacenar el archivo seleccionado
let selectedCVFile = null;

// ==========================================
// VALIDAR ARCHIVO CV
// ==========================================
function validateCVFile(file) {
    // Validación 1: Verificar que existe un archivo
    if (!file) {
        return { valid: false, error: 'No se seleccionó ningún archivo' };
    }
    
    // Validación 2: Verificar extensión del archivo
    const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
    if (!APP_CONFIG.acceptedExtensions.includes(fileExtension)) {
        return { 
            valid: false, 
            error: `Formato no válido. Solo se aceptan: ${APP_CONFIG.acceptedExtensions.join(', ')}` 
        };
    }
    
    // Validación 3: Verificar MIME type (validación real del contenido)
    if (!APP_CONFIG.acceptedMimeTypes.includes(file.type)) {
        return { 
            valid: false, 
            error: 'El archivo no es un documento válido (PDF, DOC o DOCX)' 
        };
    }
    
    // Validación 4: Verificar tamaño del archivo
    if (file.size > APP_CONFIG.maxFileSize) {
        const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
        return { 
            valid: false, 
            error: `El archivo es demasiado grande (${sizeMB} MB). Máximo permitido: 5 MB` 
        };
    }
    
    // Validación 5: Verificar que el archivo no esté vacío
    if (file.size === 0) {
        return { 
            valid: false, 
            error: 'El archivo está vacío' 
        };
    }
    
    return { valid: true };
}

// ==========================================
// PROCESAR ARCHIVO SELECCIONADO
// ==========================================
function handleCVFileSelect(file) {
    // Ocultar mensajes anteriores
    DOM.cvMessage.style.display = 'none';
    
    // Validar archivo
    const validation = validateCVFile(file);
    
    if (!validation.valid) {
        utils.showMessage(DOM.cvMessage, validation.error, 'error');
        selectedCVFile = null;
        DOM.cvFilePreview.style.display = 'none';
        DOM.uploadArea.style.display = 'block';
        return;
    }
    
    // Archivo válido - guardar referencia
    selectedCVFile = file;
    
    // Mostrar información del archivo
    DOM.cvFileName.textContent = file.name;
    DOM.cvFileSize.textContent = utils.formatFileSize(file.size);
    
    // Mostrar vista previa y ocultar área de carga
    DOM.uploadArea.style.display = 'none';
    DOM.cvFilePreview.style.display = 'block';
    DOM.cvProgressContainer.style.display = 'none';
    
    // Habilitar botón de envío
    DOM.submitApplication.disabled = false;
    
    console.log('✅ CV seleccionado:', file.name);
}

// ==========================================
// SIMULAR PROGRESO DE CARGA
// ==========================================
function simulateCVUploadProgress() {
    return new Promise((resolve) => {
        let progress = 0;
        DOM.cvProgressContainer.style.display = 'block';
        DOM.submitApplication.disabled = true;
        DOM.submitApplication.textContent = 'Enviando...';
        
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                
                DOM.cvProgressFill.style.width = '100%';
                DOM.cvProgressText.textContent = '100%';
                
                setTimeout(() => {
                    resolve();
                }, 500);
            } else {
                DOM.cvProgressFill.style.width = progress + '%';
                DOM.cvProgressText.textContent = Math.floor(progress) + '%';
            }
        }, 200);
    });
}

// ==========================================
// PREPARAR FORMDATA PARA LARAVEL
// ==========================================
function prepareCVFormDataForLaravel() {
    if (!selectedCVFile || !appState.selectedJob) return null;
    
    // Crear FormData (compatible con Laravel)
    const formData = new FormData();
    
    // Agregar archivo CV
    formData.append('cv', selectedCVFile);
    
    // Agregar ID de la oferta
    formData.append('job_id', appState.selectedJob.id);
    
    // Datos adicionales
    formData.append('nombre_archivo', selectedCVFile.name);
    formData.append('tipo_archivo', selectedCVFile.type);
    formData.append('tamaño', selectedCVFile.size);
    formData.append('fecha_postulacion', new Date().toISOString());
    
    return formData;
}

// ==========================================
// ENVIAR POSTULACIÓN
// ==========================================
async function handleSubmitApplication() {
    if (!selectedCVFile) {
        utils.showMessage(DOM.cvMessage, 'No hay archivo seleccionado', 'error');
        return;
    }
    
    if (!appState.selectedJob) {
        utils.showMessage(DOM.cvMessage, 'No hay oferta seleccionada', 'error');
        return;
    }
    
    try {
        // Simular progreso de carga
        await simulateCVUploadProgress();
        
        // Preparar datos para Laravel
        const formData = prepareCVFormDataForLaravel();
        
        // =============================================
        // AQUÍ IRÍA LA PETICIÓN REAL A LARAVEL
        // =============================================
        /*
        const response = await fetch('/api/jobs/' + appState.selectedJob.id + '/apply', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (response.ok) {
            utils.showMessage(DOM.cvMessage, 'Postulación enviada correctamente', 'success');
            
            // Guardar postulación localmente
            userActions.addApplication(appState.selectedJob.id, {
                nombre: selectedCVFile.name,
                tamaño: selectedCVFile.size
            });
            
            // Actualizar UI
            setTimeout(() => {
                closeApplyModal();
                renderJobs(); // Actualizar botón "Aplicar" a "Postulado"
            }, 2000);
        } else {
            utils.showMessage(DOM.cvMessage, result.message || 'Error al enviar la postulación', 'error');
        }
        */
        
        // SIMULACIÓN (MOCKUP)
        console.log('📤 FormData preparado para Laravel:', {
            job_id: appState.selectedJob.id,
            job_title: appState.selectedJob.titulo,
            archivo: selectedCVFile.name,
            tipo: selectedCVFile.type,
            tamaño: utils.formatFileSize(selectedCVFile.size)
        });
        
        utils.showMessage(DOM.cvMessage, '✅ Postulación enviada correctamente (simulación)', 'success');
        
        // Guardar postulación localmente
        userActions.addApplication(appState.selectedJob.id, {
            nombre: selectedCVFile.name,
            tamaño: selectedCVFile.size
        });
        
        // Actualizar contadores en el perfil
        updateProfileCounters();
        
        // Cerrar modal después de 2 segundos
        setTimeout(() => {
            closeApplyModal();
            renderJobs(); // Actualizar botón "Aplicar" a "Postulado"
        }, 2000);
        
    } catch (error) {
        utils.showMessage(DOM.cvMessage, 'Error al procesar el archivo: ' + error.message, 'error');
        DOM.submitApplication.disabled = false;
        DOM.submitApplication.textContent = 'Enviar Postulación';
    }
}

// ==========================================
// RESETEAR UPLOAD DE CV
// ==========================================
function resetCVUpload() {
    selectedCVFile = null;
    DOM.cvFileInput.value = '';
    DOM.cvFilePreview.style.display = 'none';
    DOM.uploadArea.style.display = 'block';
    DOM.cvProgressContainer.style.display = 'none';
    DOM.cvProgressFill.style.width = '0%';
    DOM.cvProgressText.textContent = '0%';
    DOM.submitApplication.disabled = true;
    DOM.submitApplication.textContent = 'Enviar Postulación';
    DOM.cvMessage.style.display = 'none';
}

// ==========================================
// EVENTOS: SELECCIÓN DE ARCHIVO
// ==========================================
DOM.cvFileInput?.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        handleCVFileSelect(file);
    }
});

// ==========================================
// EVENTOS: DRAG & DROP
// ==========================================
DOM.uploadArea?.addEventListener('dragover', (e) => {
    e.preventDefault();
    DOM.uploadArea.style.borderColor = '#2563eb';
    DOM.uploadArea.style.background = '#eff6ff';
});

DOM.uploadArea?.addEventListener('dragleave', () => {
    DOM.uploadArea.style.borderColor = '#d1d5db';
    DOM.uploadArea.style.background = '#f9fafb';
});

DOM.uploadArea?.addEventListener('drop', (e) => {
    e.preventDefault();
    DOM.uploadArea.style.borderColor = '#d1d5db';
    DOM.uploadArea.style.background = '#f9fafb';
    
    const file = e.dataTransfer.files[0];
    if (file) {
        handleCVFileSelect(file);
        
        // Actualizar el input file
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        DOM.cvFileInput.files = dataTransfer.files;
    }
});

// ==========================================
// EVENTOS: BOTONES
// ==========================================
DOM.removeCvBtn?.addEventListener('click', resetCVUpload);
DOM.submitApplication?.addEventListener('click', handleSubmitApplication);

// ==========================================
// INICIALIZACIÓN
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('📎 Sistema de upload de CV inicializado');
    console.log('📋 Configuración:');
    console.log('   - Tamaño máximo:', utils.formatFileSize(APP_CONFIG.maxFileSize));
    console.log('   - Formatos aceptados:', APP_CONFIG.acceptedExtensions.join(', '));
});