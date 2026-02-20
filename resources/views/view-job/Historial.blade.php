<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="bg-white p-6 shadow-md rounded-lg border border-gray-100">
        <form method="POST" action="/reenvia" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <h3 class="text-xl font-bold text-blue-800 border-b-2 border-blue-100 pb-2">
                    Identificación y Ubicación
                </h3>
                <p class="text-sm text-gray-500 mt-1">Completa tus datos básicos para generar tu perfil.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="apellidos" class="text-sm font-semibold text-gray-700 mb-1">Apellidos:</label>
                    <input value="{{ old('apellidos', $user->apellidos ?? '') }}" type="text"
                        class="rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200"
                        id="apellidos" name="apellidos" required>
                </div>

                <div class="flex flex-col">
                    <label for="distrito" class="text-sm font-semibold text-gray-700 mb-1">Distrito:</label>
                    <input value="{{ old('distrito', $ubi->distrito ?? '') }}" type="text"
                        class="rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200"
                        id="distrito" name="distrito" required>
                </div>

                <div class="flex flex-col md:col-span-2">
                    <label for="departamento" class="text-sm font-semibold text-gray-700 mb-1">Departamento / Provincia:</label>
                    <input value="{{ old('departamento', $ubi->departamento ?? '') }}" type="text"
                        class="rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200"
                        id="departamento" name="departamento" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="w-full md:w-auto px-8 py-3 bg-blue-700 text-white font-bold rounded-lg hover:bg-blue-800 shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>

    <form method="POST" action="/reenvia2" enctype="multipart/form-data" class="space-y-12">
        @csrf
        @method('PUT')

        <div class="border-b-2 border-blue-500 pb-4">
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">
                SECCIÓN PARA AÑADIR MÁS DATOS DE CONTACTOS E HISTORIAL LABORAL
            </h2>
        </div>

        <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-6">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-6 bg-blue-600 rounded-full"></div>
                    <h3 class="text-xl font-bold text-gray-700">Perfil Académico</h3>
                </div>
                <p class="text-sm text-blue-600 font-medium italic">Estos datos se actualizan con cada envío.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col md:col-span-2">
                    <label for="carrera_profesional" class="text-sm font-semibold text-gray-600 mb-2">Carrera Profesional:</label>
                    <input value="{{ old('carrera_profesional', $perfil->carrera ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="carrera_profesional" name="carrera_profesional" placeholder="Aquí irá su profesión" required>
                </div>

                <div class="flex flex-col">
                    <label for="grado_academico" class="text-sm font-semibold text-gray-600 mb-2">Grado Académico:</label>
                    <input value="{{ old('grado_academico', $perfil->grado ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="grado_academico" name="grado_academico" placeholder="Aquí irá su bachiller" required>
                </div>

                <div class="flex flex-col">
                    <label for="maestria_postgrado" class="text-sm font-semibold text-gray-600 mb-2">Maestría o Postgrados:</label>
                    <input value="{{ old('maestria_postgrado', $perfil->posgrado ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="maestria_postgrado" name="maestria_postgrado" required>
                </div>

                <div class="flex flex-col">
                    <label for="fecha_maestria" class="text-sm font-semibold text-gray-600 mb-2">Fecha de Maestría/Postgrado:</label>
                    <input value="{{ old('fecha_maestria', $perfil->fechaPosgrado ?? '') }}" type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="fecha_maestria" name="fecha_maestria" required>
                </div>

                <div class="flex flex-col">
                    <label for="lugar_obtenido" class="text-sm font-semibold text-gray-600 mb-2">Lugar donde lo obtuvo:</label>
                    <input value="{{ old('lugar_obtenido', $perfil->universidad ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="lugar_obtenido" name="lugar_obtenido" placeholder="Nombre de la Universidad" required>
                </div>

                <div class="flex flex-col">
                    <label for="trabajando" class="text-sm font-semibold text-gray-600 mb-2">¿Está trabajando actualmente?</label>
                    <select class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="trabajando" name="trabajando" required>
                        <option value="">Seleccione...</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div class="flex flex-col">
                    <label for="años_experiencia_general" class="text-sm font-medium text-gray-600 mb-1">Años de Experiencia General:</label>
                    <input value="{{ old('años_experiencia_general', $perfil->añosExperienciaGeneral ?? '') }}"
                        type="number"
                        class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                        id="años_experiencia_general"
                        name="años_experiencia_general"
                        min="0"
                        required>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 p-6 rounded-2xl border border-gray-200 space-y-6">
            <div class="flex flex-col gap-1 border-b border-gray-200 pb-4">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-6 bg-blue-600 rounded-full"></div>
                    <h3 class="text-xl font-bold text-gray-700">Cuéntenos sobre todos sus trabajos</h3>
                </div>
                <p class="text-sm text-blue-600 font-medium italic">Esta sección crea nuevos datos con cada envío.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="cargo" class="text-sm font-semibold text-gray-600 mb-2">Cargo desempeñado:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="cargo" name="cargo" required>
                </div>

                <div class="flex flex-col">
                    <label for="empresa" class="text-sm font-semibold text-gray-600 mb-2">Nombre de la Empresa:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="empresa" name="empresa" required>
                </div>

                <div class="flex flex-col">
                    <label for="sector" class="text-sm font-semibold text-gray-600 mb-2">Sector de la empresa:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="sector" name="sector" placeholder="Ej: Minería, Banca, IT" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col">
                        <label for="fecha_inicio" class="text-sm font-semibold text-gray-600 mb-2">Fecha Inicio:</label>
                        <input type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="fecha_inicio" name="fecha_inicio" required>
                    </div>
                    <div class="flex flex-col">
                        <label for="fecha_fin" class="text-sm font-semibold text-gray-600 mb-2">Fecha Fin:</label>
                        <input type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="fecha_fin" name="fecha_fin" required>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-6">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <div class="w-1 h-6 bg-blue-600 rounded-full"></div>
                    <h3 class="text-xl font-bold text-gray-700">Datos de Contacto</h3>
                </div>
                <p class="text-sm text-blue-600 font-medium italic">Estos datos se actualizan con cada envío.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="celular" class="text-sm font-semibold text-gray-600 mb-2">Número de Celular:</label>
                    <input value="{{ old('celular', $contacto->celular ?? '') }}"
                        type="tel"
                        class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5"
                        id="celular"
                        name="celular"
                        placeholder="+51 999 999 999"
                        pattern="[0-9]{9}"
                        maxlength="9"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        required>
                </div>

                <div class="flex flex-col">
                    <label for="linkedin" class="text-sm font-semibold text-gray-600 mb-2">Enlace de LinkedIn (URL):</label>
                    <input value="{{ old('linkedin', $contacto->linkedin ?? '') }}" type="url" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm p-2.5" id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/tuperfil" required>
                </div>
            </div>
        </section>

        <div class="flex justify-center md:justify-end pt-6">
            <button type="submit" class="w-full md:w-auto px-12 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all transform active:scale-95">
                ENVIAR Y GUARDAR DATOS
            </button>
        </div>
    </form>
</div>
