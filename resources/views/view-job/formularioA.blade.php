<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>

<div class="py-6">
    <form method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Identificación y Ubicación</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="apellidos" class="text-sm font-medium text-gray-600 mb-1">Apellidos:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="apellidos" name="apellidos">
                </div>
                <div class="flex flex-col">
                    <label for="distrito" class="text-sm font-medium text-gray-600 mb-1">Distrito:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="distrito" name="distrito">
                </div>
                <div class="flex flex-col md:col-span-2">
                    <label for="departamento" class="text-sm font-medium text-gray-600 mb-1">Departamento / Provincia:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="departamento" name="departamento">
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Perfil Académico</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col md:col-span-2">
                    <label for="carrera_profesional" class="text-sm font-medium text-gray-600 mb-1">Carrera Profesional:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="carrera_profesional" name="carrera_profesional">
                </div>
                <div class="flex flex-col">
                    <label for="grado_academico" class="text-sm font-medium text-gray-600 mb-1">Grado Académico:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="grado_academico" name="grado_academico">
                </div>
                <div class="flex flex-col">
                    <label for="maestria_postgrado" class="text-sm font-medium text-gray-600 mb-1">Maestría o Postgrados:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="maestria_postgrado" name="maestria_postgrado">
                </div>
                <div class="flex flex-col">
                    <label for="fecha_maestria" class="text-sm font-medium text-gray-600 mb-1">Fecha de Maestría/Postgrado:</label>
                    <input type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="fecha_maestria" name="fecha_maestria">
                </div>
                <div class="flex flex-col">
                    <label for="lugar_obtenido" class="text-sm font-medium text-gray-600 mb-1">Lugar donde lo obtuvo:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="lugar_obtenido" name="lugar_obtenido">
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Experiencia y Trayectoria Laboral</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="años_experiencia_general" class="text-sm font-medium text-gray-600 mb-1">Años de Experiencia General:</label>
                    <input type="number" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="años_experiencia_general" name="años_experiencia_general">
                </div>
                <div class="flex flex-col">
                    <label for="años_experiencia_especifica" class="text-sm font-medium text-gray-600 mb-1">Experiencia Específica:</label>
                    <input type="number" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="años_experiencia_especifica" name="años_experiencia_especifica">
                </div>
                <div class="flex flex-col">
                    <label for="ultimo_cargo" class="text-sm font-medium text-gray-600 mb-1">Último Cargo:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="ultimo_cargo" name="ultimo_cargo">
                </div>
                <div class="flex flex-col">
                    <label for="trabajando" class="text-sm font-medium text-gray-600 mb-1">¿Está trabajando?</label>
                    <select class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="trabajando" name="trabajando">
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div class="flex flex-col">
                    <label for="penultimo_cargo" class="text-sm font-medium text-gray-600 mb-1">Penúltimo Cargo:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="penultimo_cargo" name="penultimo_cargo">
                </div>
                <div class="flex flex-col">
                    <label for="antepenultimo_cargo" class="text-sm font-medium text-gray-600 mb-1">Antepenúltimo Cargo:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="antepenultimo_cargo" name="antepenultimo_cargo">
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Contacto y CV</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="celular" class="text-sm font-medium text-gray-600 mb-1">Celular:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="celular" name="celular">
                </div>
                <div class="flex flex-col">
                    <label for="linkedin" class="text-sm font-medium text-gray-600 mb-1">LinkedIn:</label>
                    <input type="url" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="linkedin" name="linkedin">
                </div>
                <div class="flex flex-col md:col-span-2">
                    <label for="cv" class="text-sm font-medium text-gray-600 mb-1">Documento de CV (PDF):</label>
                    <input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" id="cv" name="cv" accept=".pdf">
                </div>
            </div>
        </section>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all transform active:scale-95">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
