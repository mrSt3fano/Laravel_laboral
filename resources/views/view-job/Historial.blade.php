<div class="max-w-4xl mx-auto py-10 px-4">
    
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2 flex items-center gap-3">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white p-3 rounded-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 12a6 6 0 01-6-6v1h12v-1a6 6 0 01-6 6zM0 16c0-1.657.895-3.108 2.226-3.889a.75.75 0 1 1 .671 1.354A5.002 5.002 0 00.5 16c0 .826.335 1.613.943 2.165a.75.75 0 1 1-1.086 1.038A6.99 6.99 0 010 16z"/>
                </svg>
            </div>
            Completar Perfil Profesional
        </h1>
        <p class="text-gray-600 text-lg">Actualiza tu información académica, laboral y de contacto para optimizar tu perfil.</p>
    </div>

    @if ($errors->any())
    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
        <div class="flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="font-bold text-red-800 mb-2">Errores detectados:</h3>
                <ul class="text-sm text-red-700 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="/reenvia2" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Academic Profile Section -->
        <section class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl shadow-lg border border-blue-200">
            <div class="flex items-center gap-4 mb-8">
                <div class="bg-gradient-to-br from-indigo-500 to-blue-600 text-white p-3.5 rounded-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Perfil Académico</h3>
                    <p class="text-sm text-gray-600 mt-1">Información sobre tu educación y formación profesional</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="carrera_profesional" class="block text-sm font-bold text-gray-700 mb-2">Carrera Profesional <span class="text-red-500">*</span></label>
                    <input value="{{ old('carrera_profesional', $perfil->carrera ?? '') }}" 
                           type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                           id="carrera_profesional" 
                           name="carrera_profesional" 
                           placeholder="Ej: Ingeniería de Sistemas, Administración de Empresas"
                           required>
                </div>

                <div>
                    <label for="grado_academico" class="block text-sm font-bold text-gray-700 mb-2">Grado Académico <span class="text-red-500">*</span></label>
                    <select class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                            id="grado_academico" 
                            name="grado_academico"
                            required>
                        <option value="">Seleccione...</option>
                        <option value="Bachiller" {{ old('grado_academico', $perfil->grado ?? '') === 'Bachiller' ? 'selected' : '' }}>Bachiller</option>
                        <option value="Titulado" {{ old('grado_academico', $perfil->grado ?? '') === 'Titulado' ? 'selected' : '' }}>Titulado</option>
                        <option value="Licenciado" {{ old('grado_academico', $perfil->grado ?? '') === 'Licenciado' ? 'selected' : '' }}>Licenciado</option>
                    </select>
                </div>

                <div>
                    <label for="maestria_postgrado" class="block text-sm font-bold text-gray-700 mb-2">Maestría o Postgrados</label>
                    <input value="{{ old('maestria_postgrado', $perfil->posgrado ?? '') }}" 
                           type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                           id="maestria_postgrado" 
                           name="maestria_postgrado"
                           placeholder="Ej: MBA, Maestría en Gestión">
                </div>

                <div>
                    <label for="fecha_maestria" class="block text-sm font-bold text-gray-700 mb-2">Fecha de Maestría/Postgrado</label>
                    <input value="{{ old('fecha_maestria', $perfil->fechaPosgrado ?? '') }}" 
                           type="month" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                           id="fecha_maestria" 
                           name="fecha_maestria">
                </div>

                <div class="md:col-span-2">
                    <label for="lugar_obtenido" class="block text-sm font-bold text-gray-700 mb-2">Universidad o Instituto</label>
                    <input value="{{ old('lugar_obtenido', $perfil->universidad ?? '') }}" 
                           type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                           id="lugar_obtenido" 
                           name="lugar_obtenido" 
                           placeholder="Nombre de la Universidad o Instituto">
                </div>

                <div>
                    <label for="trabajando" class="block text-sm font-bold text-gray-700 mb-2">¿Está trabajando actualmente? <span class="text-red-500">*</span></label>
                    <select class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                            id="trabajando" 
                            name="trabajando"
                            required>
                        <option value="">Seleccione...</option>
                        <option value="1">Sí, actualmente estoy trabajando</option>
                        <option value="0">No, estoy disponible</option>
                    </select>
                </div>

                <div>
                    <label for="años_experiencia_general" class="block text-sm font-bold text-gray-700 mb-2">Años de Experiencia General <span class="text-red-500">*</span></label>
                    <input value="{{ old('años_experiencia_general', $perfil->añosExperienciaGeneral ?? '') }}"
                        type="number"
                        class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                        id="años_experiencia_general"
                        name="años_experiencia_general"
                        min="0"
                        placeholder="Ej: 5"
                        required>
                </div>
            </div>
        </section>

        <!-- Work Experience Section -->
        <section class="bg-gradient-to-br from-orange-50 to-red-50 p-8 rounded-2xl shadow-lg border border-orange-200">
            <div class="flex items-center gap-4 mb-8">
                <div class="bg-gradient-to-br from-orange-500 to-red-600 text-white p-3.5 rounded-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A4.5 4.5 0 0016 13H4a2 2 0 01-2-2V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Experiencia Laboral</h3>
                    <p class="text-sm text-gray-600 mt-1">Detalla su experiencia laboral más relevante</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="cargo" class="block text-sm font-bold text-gray-700 mb-2">Cargo Desempeñado <span class="text-red-500">*</span></label>
                    <input type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                           id="cargo" 
                           name="cargo"
                           placeholder="Ej: Gerente de Proyectos"
                           required>
                </div>

                <div>
                    <label for="empresa" class="block text-sm font-bold text-gray-700 mb-2">Nombre de la Empresa <span class="text-red-500">*</span></label>
                    <input type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                           id="empresa" 
                           name="empresa"
                           placeholder="Ej: Acme Corporation"
                           required>
                </div>

                <div>
                    <label for="sector" class="block text-sm font-bold text-gray-700 mb-2">Sector de la Empresa <span class="text-red-500">*</span></label>
                    <input type="text" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                           id="sector" 
                           name="sector" 
                           placeholder="Ej: Minería, Tecnología, Banca"
                           required>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="fecha_inicio" class="block text-sm font-bold text-gray-700 mb-2">Fecha Inicio <span class="text-red-500">*</span></label>
                        <input type="month" 
                               class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                               id="fecha_inicio" 
                               name="fecha_inicio"
                               required>
                    </div>
                    <div>
                        <label for="fecha_fin" class="block text-sm font-bold text-gray-700 mb-2">Fecha Fin <span class="text-red-500">*</span></label>
                        <input type="month" 
                               class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-orange-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                               id="fecha_fin" 
                               name="fecha_fin"
                               required>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Information Section -->
        <section class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg border border-purple-200">
            <div class="flex items-center gap-4 mb-8">
                <div class="bg-gradient-to-br from-purple-500 to-pink-600 text-white p-3.5 rounded-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Datos de Contacto</h3>
                    <p class="text-sm text-gray-600 mt-1">Información para que los reclutadores puedan comunicarse contigo</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="celular" class="block text-sm font-bold text-gray-700 mb-2">Número de Celular <span class="text-red-500">*</span></label>
                    <div class="flex items-center">
                        <span class="text-gray-500 font-semibold mr-2">+51</span>
                        <input value="{{ old('celular', $contacto->celular ?? '') }}"
                            type="tel"
                            class="flex-1 rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200"
                            id="celular"
                            name="celular"
                            placeholder="999 999 999"
                            pattern="[0-9]{9}"
                            maxlength="9"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            required>
                    </div>
                </div>

                <div>
                    <label for="linkedin" class="block text-sm font-bold text-gray-700 mb-2">Perfil de LinkedIn <span class="text-red-500">*</span></label>
                    <input value="{{ old('linkedin', $contacto->linkedin ?? '') }}" 
                           type="url" 
                           class="w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-purple-500 focus:border-transparent shadow-sm px-4 py-3 transition duration-200" 
                           id="linkedin" 
                           name="linkedin" 
                           placeholder="https://linkedin.com/in/tuperfil"
                           required>
                </div>
            </div>
        </section>

        <!-- Submit Button -->
        <div class="flex justify-center md:justify-end pt-8">
            <button type="submit" class="w-full md:w-auto px-12 py-4 bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl transition-all duration-200 transform hover:-translate-y-0.5 active:scale-95 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Guardar y Actualizar Perfil
            </button>
        </div>
    </form>
</div>
