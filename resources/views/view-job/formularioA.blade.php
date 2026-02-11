<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>

<div class="py-6">
    <form method="POST" action="/reenvia" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">SECCIÓN PARA GENERAR PERFIL</h2>
        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Identificación y Ubicación</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label for="apellidos" class="text-sm font-medium text-gray-600 mb-1">Apellidos:</label>
                    <input value="{{ old('apellidos', $user->apellidos ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="apellidos" name="apellidos" required>
                </div>
                <div class="flex flex-col">
                    <label for="distrito" class="text-sm font-medium text-gray-600 mb-1">Distrito:</label>
                    <input value="{{ old('distrito', $ubi->distrito ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="distrito" name="distrito" required>
                </div>
                <div class="flex flex-col md:col-span-2">
                    <label for="departamento" class="text-sm font-medium text-gray-600 mb-1">Departamento / Provincia:</label>
                    <input value="{{ old('departamento', $ubi->departamento ?? '') }}" type="text" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition duration-200" id="departamento" name="departamento" required>
                </div>
            </div>
        </section>


        <div class="flex justify-end pt-4">
            <button type="submit" class="w-full md:w-auto px-6 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-300 transition-colors duration-200">
                Guardar Cambios
            </button>
        </div>
    </form>

    <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <section class="space-y-4">
            <div class="border-b border-gray-200 pb-2 flex items-center gap-2">
                <h3 class="text-xl font-bold text-gray-700">Experiencia y Trayectoria Laboral</h3>
            </div>


        </section>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="flex flex-col md:col-span-2">
                <label for="cv" class="text-sm font-medium text-gray-400 mb-1">Documento de CV (PDF):</label>
                <input type="file"
                    class="block w-full text-sm
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-md file:border-0
                       file:text-sm file:font-semibold
                       file:bg-gray-290 file:text-black"
                    id="cv"
                    name="cv"
                    accept=".pdf"
                    required>
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                    class="w-full md:w-auto px-6 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-300 transition-colors duration-200">
                    Subir CV a Drive
                </button>
            </div>

        </div>
    </form>
</div>
