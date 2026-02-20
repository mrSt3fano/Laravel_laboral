<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Perfil Profesional') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">

<div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 shadow-xl rounded-2xl border border-blue-200">
        <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data" id="cvUploadForm">
            @csrf

            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-blue-600 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        Análisis de CV con IA
                    </h3>
                </div>
                <p class="text-gray-600 ml-4">Sube tu currículum en formato PDF para que nuestra IA Gemini extraiga y analice tu información profesional automáticamente.</p>
            </div>

            <!-- Error Messages -->
            <div id="errorContainer" class="mb-6 hidden">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span id="errorMessage" class="text-red-700 text-sm font-medium"></span>
                    </div>
                </div>
            </div>

            <!-- File Upload Area -->
            <div class="mb-8">
                <label for="cv" class="block text-sm font-semibold text-gray-700 mb-4">
                    Documento de CV (Formato PDF)
                </label>
                
                <div id="dropZone" class="relative">
                    <div class="bg-white border-2 border-dashed border-blue-300 rounded-xl p-12 text-center cursor-pointer transition-all duration-300 hover:border-blue-500 hover:bg-blue-50"
                         ondragover="event.preventDefault(); document.getElementById('dropZone').classList.add('border-blue-500', 'bg-blue-50')"
                         ondragleave="document.getElementById('dropZone').classList.remove('border-blue-500', 'bg-blue-50')"
                         ondrop="handleDropZone(event)">
                        
                        <!-- Upload Icon -->
                        <svg id="uploadIcon" class="mx-auto h-16 w-16 text-blue-400 mb-4 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2m0 0l2-2m-2 2v-2.5M7 20H5a2 2 0 01-2-2V9.5A2.5 2.5 0 015.5 7h13A2.5 2.5 0 0121 9.5V18a2 2 0 01-2 2h-2M9 12l2 2m0 0l2-2m-2 2v-2.5M9 12L7 10m2 2l2-2m-2 2v2.5M9 12l2 2m0 0l2-2m-2 2v-2.5" />
                        </svg>
                        
                        <p class="text-lg font-semibold text-gray-700 mb-2">
                            Arrastra tu CV aquí o haz clic para seleccionar
                        </p>
                        <p class="text-sm text-gray-500 mb-4">
                            Máximo 10 MB • Solo archivos PDF
                        </p>
                        
                        <input type="file"
                            id="cv"
                            name="cv"
                            accept=".pdf"
                            class="hidden"
                            onchange="handleFileSelect(event)"
                            required>
                        
                        <button type="button" 
                            onclick="document.getElementById('cv').click()"
                            class="inline-block px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Seleccionar archivo
                        </button>
                    </div>
                </div>

                <!-- File Preview -->
                <div id="filePreview" class="hidden mt-6 bg-white p-4 rounded-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8.5 3.5a2 2 0 00-2 2v10a2 2 0 002 2h7a2 2 0 002-2v-10a2 2 0 00-2-2h-7zM9 6.5a1 1 0 110 2 1 1 0 010-2zm5 2a1 1 0 100-2 1 1 0 000 2z"/>
                            </svg>
                            <div>
                                <p id="fileName" class="font-semibold text-gray-800"></p>
                                <p id="fileSize" class="text-sm text-gray-500"></p>
                            </div>
                        </div>
                        <button type="button" 
                            onclick="clearFile()"
                            class="text-red-500 hover:text-red-700 font-medium transition-colors duration-200">
                            Eliminar
                        </button>
                    </div>

                    <!-- Progress Bar -->
                    <div id="progressContainer" class="hidden mt-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Procesando archivo...</span>
                            <span id="progressPercent" class="text-sm font-semibold text-blue-600">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                            <div id="progressFill" class="bg-gradient-to-r from-blue-500 to-indigo-600 h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm text-blue-800">
                        <p class="font-semibold mb-1">¿Cómo funciona?</p>
                        <ul class="list-disc list-inside space-y-1 text-blue-700 text-xs">
                            <li>Sube tu CV en PDF de máximo 10 MB</li>
                            <li>Nuestra IA analizará tu perfil profesional</li>
                            <li>Se extraerá información de educación y experiencia</li>
                            <li>Los datos se guardarán en tu perfil automáticamente</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3">
                <button type="submit"
                    id="submitBtn"
                    disabled
                    class="flex-1 flex justify-center items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-bold rounded-lg shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-xl hover:-translate-y-0.5">
                    <svg id="submitIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clip-rule="evenodd" />
                    </svg>
                    <span id="submitText">Procesar con IA</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        let selectedFile = null;

        function handleDropZone(e) {
            e.preventDefault();
            document.getElementById('dropZone').classList.remove('border-blue-500', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                validateAndSetFile(files[0]);
            }
        }

        function handleFileSelect(e) {
            const files = e.target.files;
            if (files.length > 0) {
                validateAndSetFile(files[0]);
            }
        }

        function validateAndSetFile(file) {
            const maxSize = 10 * 1024 * 1024; // 10 MB
            const errorContainer = document.getElementById('errorContainer');
            const errorMessage = document.getElementById('errorMessage');

            // Reset error
            errorContainer.classList.add('hidden');

            // Validations
            if (file.type !== 'application/pdf') {
                errorMessage.textContent = 'Por favor selecciona un archivo PDF válido';
                errorContainer.classList.remove('hidden');
                clearFile();
                return;
            }

            if (file.size > maxSize) {
                errorMessage.textContent = 'El archivo excede el límite de 10 MB. Por favor selecciona un archivo más pequeño';
                errorContainer.classList.remove('hidden');
                clearFile();
                return;
            }

            selectedFile = file;
            displayFilePreview(file);
            document.getElementById('submitBtn').disabled = false;
        }

        function displayFilePreview(file) {
            document.getElementById('filePreview').classList.remove('hidden');
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        }

        function clearFile() {
            selectedFile = null;
            document.getElementById('cv').value = '';
            document.getElementById('filePreview').classList.add('hidden');
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('errorContainer').classList.add('hidden');
        }

        // Handle form submission
        document.getElementById('cvUploadForm').addEventListener('submit', function(e) {
            if (!selectedFile) {
                e.preventDefault();
                alert('Por favor selecciona un archivo antes de continuar');
            }
        });
    </script>


    <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-200">
        <form method="POST" action="/reenvia" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-cyan-600 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        Información Personal
                    </h3>
                </div>
                <p class="text-gray-600 ml-4">Actualiza tus datos personales y de ubicación para completar tu perfil.</p>
            </div>

            <!-- Location Info Box -->
            <div class="bg-gradient-to-r from-cyan-50 to-blue-50 border border-cyan-200 rounded-lg p-5 mb-8">
                <div class="flex gap-3">
                    <svg class="w-5 h-5 text-cyan-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L8.586 13.414a1 1 0 01-1.414-1.414l6.364-6.364a7 7 0 00-9.9-9.9L8.586 6.586a1 1 0 101.414-1.414L5.05 4.05z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800 mb-1">Información de contacto</p>
                        <p class="text-gray-700">Esta información será visible en tu perfil público y ayudará a los reclutadores a localizarte.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="flex flex-col">
                    <label for="apellidos" class="text-sm font-semibold text-gray-700 mb-2">
                        Apellidos
                        <span class="text-red-500">*</span>
                    </label>
                    <input value="{{ old('apellidos', $user->apellidos ?? '') }}" 
                           type="text"
                           class="rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm px-4 py-2.5 transition duration-200"
                           id="apellidos" 
                           name="apellidos" 
                           placeholder="Ej: García López"
                           required>
                </div>

                <div class="flex flex-col">
                    <label for="distrito" class="text-sm font-semibold text-gray-700 mb-2">
                        Distrito
                        <span class="text-red-500">*</span>
                    </label>
                    <input value="{{ old('distrito', $ubi->distrito ?? '') }}" 
                           type="text"
                           class="rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm px-4 py-2.5 transition duration-200"
                           id="distrito" 
                           name="distrito" 
                           placeholder="Ej: San Isidro"
                           required>
                </div>

                <div class="flex flex-col md:col-span-2">
                    <label for="departamento" class="text-sm font-semibold text-gray-700 mb-2">
                        Departamento / Provincia
                        <span class="text-red-500">*</span>
                    </label>
                    <input value="{{ old('departamento', $ubi->departamento ?? '') }}" 
                           type="text"
                           class="rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm px-4 py-2.5 transition duration-200"
                           id="departamento" 
                           name="departamento" 
                           placeholder="Ej: Lima"
                           required>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 md:flex-none px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 15a6 6 0 01-6-6v-1h12v1a6 6 0 01-6 6z"/>
                    </svg>
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>




</div>
