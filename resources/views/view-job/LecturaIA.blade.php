<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Generar Perfil') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">

    <div class="max-w-2xl mx-auto bg-white p-8 shadow-sm border border-gray-100 rounded-xl">
        <form action="{{ route('subir.archivo') }}" method="POST" enctype="multipart/form-data">
            @csrf


            <div class="text-center mb-8">
                <h3 class="text-gray-800 font-bold text-xl">Sube tu CV a nuestro sistema</h3>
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

                        Quiero que la IA lo lea
                    </button>
                </div>
            </div>
        </form>
    </div>




</div>
