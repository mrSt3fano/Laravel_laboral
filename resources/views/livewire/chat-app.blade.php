
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Postulación de Empleo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                Aplicar a la oferta
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Sube tu currículum vitae para que nuestra IA procese tu perfil automáticamente.
                            </p>
                        </header>

                        <div class="mt-6 space-y-6">
                            <div id="applyJobInfo" class="p-4 bg-gray-50 rounded-md border border-gray-200">
                                </div>

                            <div class="cv-upload-section">
                                <label class="block font-medium text-sm text-gray-700">Archivo de CV (PDF, DOC, DOCX)</label>

                                <div id="uploadArea" class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md cursor-pointer hover:border-indigo-400 transition-colors">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <span class="relative font-medium text-indigo-600 hover:text-indigo-500">Haz clic para seleccionar</span>
                                            <p class="pl-1">o arrastra tu CV aquí</p>
                                        </div>
                                        <p class="text-xs text-gray-500">Máximo 5MB</p>
                                        <input type="file" id="cvFileInput" class="hidden" accept=".pdf,.doc,.docx">
                                    </div>
                                </div>

                                <div id="cvFilePreview" class="mt-4 p-3 bg-indigo-50 rounded-lg flex items-center justify-between" style="display: none;">
                                    <div class="flex items-center">
                                        <svg class="h-6 w-6 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <div class="ml-3">
                                            <p id="cvFileName" class="text-sm font-medium text-indigo-900"></p>
                                            <p id="cvFileSize" class="text-xs text-indigo-700"></p>
                                        </div>
                                    </div>
                                    <button id="removeCvBtn" class="text-gray-400 hover:text-red-500">✕</button>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <button class="submitApplication" disabled class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Enviar Postulación
                                </button>
                                <button id="cancelApply" class="text-sm text-gray-600 hover:underline">Cancelar</button>
                            </div>

                            <div id="cvMessage" class="mt-2 text-sm"></div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

