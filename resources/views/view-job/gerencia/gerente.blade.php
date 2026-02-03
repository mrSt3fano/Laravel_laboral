<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Panel de Control Gerencial
    </h2>
    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Administrador de Reportes</p>
</x-slot>

<div class="py-10 max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 flex flex-col md:flex-row gap-6 items-start">

        <div class="flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md uppercase tracking-wider">
                    Panel de Control Gerencial
                </span>
                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md uppercase tracking-wider">
                    Actualizado
                </span>
            </div>
            <h1 class="text-2xl font-black text-gray-900">Consolidado de Postulaciones IBHunter</h1>
            <p class="text-lg font-medium text-blue-600">Sede Central - Operaciones</p>
            <div class="flex gap-4 mt-2 text-sm text-gray-500 font-medium">
                <span>Periodo: Ene - Mar 2026</span>
                <span>Filtro: Todos los departamentos</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 space-y-10">

        <section class="space-y-6">
            <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                <h3 class="text-xl font-extrabold text-gray-800">Parámetros de Filtrado</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase tracking-tight">Rango de Fecha:</label>
                    <input type="text" placeholder="01/01/2026 - 02/02/2026" readonly
                        class="rounded-xl border-gray-200 bg-gray-50 focus:ring-0 shadow-sm py-3 cursor-default">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase tracking-tight">Área Seleccionada:</label>
                    <input type="text" placeholder="Todas las Áreas" readonly
                        class="rounded-xl border-gray-200 bg-gray-50 focus:ring-0 shadow-sm py-3 cursor-default">
                </div>
            </div>
        </section>

        <section class="space-y-6">
            <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                <div class="w-2 h-8 bg-green-500 rounded-full"></div>
                <h3 class="text-xl font-extrabold text-gray-800">Opciones de Descarga</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase tracking-tight">Formato de Archivo:</label>
                    <input type="text" placeholder="Excel (.xlsx)" readonly
                        class="rounded-xl border-gray-200 bg-gray-50 py-3 cursor-default">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase tracking-tight">Incluir Anexos (PDF):</label>
                    <input type="text" placeholder="No habilitado para este rol" readonly
                        class="rounded-xl border-gray-200 bg-gray-50 py-3 cursor-default">
                </div>
            </div>
        </section>

        <div class="flex flex-col gap-4 pt-6">
            <button type="button" class="w-full py-4 bg-gray-400 text-white text-lg font-black rounded-2xl shadow-2xl opacity-75 cursor-not-allowed uppercase tracking-widest">
                Exportar Datos a Excel
            </button>
            <p class="text-center text-xs text-gray-400 font-medium">
                La exportación masiva de datos está limitada a usuarios con privilegios de Gerencia General.
            </p>
        </div>
    </div>
</div>
