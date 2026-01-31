<div class="py-6">
    <form method="POST" action="/reenvia2" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">SECCIÓN PARA AÑADIR MÁS DATOS DE CONTACTOS E HISTORIAL LABORAL</h2>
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
                <div class="flex flex-col">
                    <label for="trabajando" class="text-sm font-medium text-gray-600 mb-1">¿Está trabajando?</label>
                    <select class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="trabajando" name="trabajando">
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div class="flex flex-col">

                </div>
                <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                    <h3 class="text-xl font-bold text-gray-700">Cuentenos sobre todos sus trabajos (Envie cuantas veces quiera)</h3>
                </div>
                <div class="flex flex-col">

                </div>
                <div class="flex flex-col">
                    <label for="cargo" class="text-sm font-medium text-gray-600 mb-1">Cargo:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="cargo" name="cargo">
                </div>
                <div class="flex flex-col">
                    <label for="empresa" class="text-sm font-medium text-gray-600 mb-1">Empresa:</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="empresa" name="empresa">
                </div>
                <div class="flex flex-col">
                    <label for="sector" class="text-sm font-medium text-gray-600 mb-1">Sector</label>
                    <input type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="sector" name="sector">
                </div>
                <div class="flex flex-col">
                    <label for="fecha_inicio" class="text-sm font-medium text-gray-600 mb-1">Fecha de Inicio:</label>
                    <input type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="fecha_inicio" name="fecha_inicio">
                </div>
                <div class="flex flex-col">
                    <label for="fecha_fin" class="text-sm font-medium text-gray-600 mb-1">Fecha de Fin:</label>
                    <input type="month" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm" id="fecha_fin" name="fecha_fin">
                </div>

            </div>
        </section>


        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Datos de Contacto(Envie cuantas veces quiera)</h3>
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

            </div>
        </section>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all transform active:scale-95">
                Enviar Datos
            </button>
        </div>
    </form>
</div>
