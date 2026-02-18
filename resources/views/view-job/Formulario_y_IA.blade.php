<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Perfil Profesional') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">

<div class="bg-gray-50 p-6 shadow-md rounded-lg border border-gray-200">
        <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <h3 class="text-xl font-LEctorIA text-gray-800 border-b-2 border-gray-300 pb-2">
                    Experiencia y Trayectoria Laboral
                </h3>
                <p class="text-sm text-gray-600 mt-1">Sube tu CV actualizado para que nuestra IA analice tu perfil.</p>
            </div>

            <div class="bg-white p-6 rounded-md border border-dashed border-gray-400">
                <div class="flex flex-col">
                    <label for="cv" class="text-sm font-bold text-gray-700 mb-3">Documento de CV (Formato PDF):</label>
                    <input type="file"
                        class="block w-full text-sm text-gray-500
                               file:mr-4 file:py-2.5 file:px-6
                               file:rounded-full file:border-0
                               file:text-sm file:font-bold
                               file:bg-blue-50 file:text-blue-700
                               hover:file:bg-blue-100 cursor-pointer"
                        id="cv"
                        name="cv"
                        accept=".pdf"
                        required>
                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="w-full flex justify-center items-center gap-2 px-8 py-4 bg-indigo-600 text-white font-black rounded-lg hover:bg-indigo-700 shadow-md transition-all duration-200">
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
