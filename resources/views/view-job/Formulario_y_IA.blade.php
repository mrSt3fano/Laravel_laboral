<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Perfil Profesional') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">

    <div class="max-w-2xl mx-auto bg-white p-8 shadow-sm border border-gray-100 rounded-xl">
    <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex justify-center items-center space-x-8 mb-10">
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center font-semibold border-4 border-emerald-100 text-sm">1</div>
                <div class="h-1 w-12 bg-emerald-500 mt-2 rounded-full"></div>
            </div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 border-2 border-emerald-500 text-emerald-500 rounded-full flex items-center justify-center font-semibold bg-white text-sm">2</div>
                <div class="h-1 w-12 bg-gray-100 mt-2 rounded-full"></div>
            </div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 border-2 border-gray-300 text-gray-400 rounded-full flex items-center justify-center font-semibold bg-white text-sm">3</div>
                <div class="h-1 w-12 bg-gray-100 mt-2 rounded-full"></div>
            </div>
        </div>

        <div class="text-center mb-8">
            <h3 class="text-gray-800 font-bold text-xl">Experiencia y Trayectoria Laboral</h3>
            <p class="text-gray-500 text-sm mt-2 leading-relaxed max-w-sm mx-auto">
                Tu perfil se completará automáticamente con inteligencia artificial utilizando el archivo que subas.
            </p>
        </div>

        <div class="border border-gray-200 rounded-2xl p-6 bg-gray-50/30">

            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>

            <div class="relative border-2 border-dashed border-emerald-200 bg-white rounded-xl p-8 hover:bg-emerald-50 transition-colors group">
                <label for="cv" class="flex flex-col items-center cursor-pointer">
                    <span class="text-emerald-600 font-semibold underline group-hover:text-emerald-700">Haz clic aquí para subir tu CV</span>
                    <span class="text-gray-400 text-xs mt-2 italic">Documento PDF (Máx. 5MB)</span>

                    <input type="file"
                        id="cv"
                        name="cv"
                        accept=".pdf"
                        required
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                </label>
            </div>

            <div class="mt-8">
                <button type="submit"
                    class="w-full flex justify-center items-center gap-3 px-8 py-4 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                    </svg>
                    Quiero que la IA lo lea
                </button>
            </div>
        </div>
    </form>
</div>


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



</div>
