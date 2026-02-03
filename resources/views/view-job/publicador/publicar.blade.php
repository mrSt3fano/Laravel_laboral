<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Postulación a Vacante
    </h2>
    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nombre del Usuario</p>
</x-slot>

<div class="py-10 max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8 flex flex-col md:flex-row gap-6 items-start">
        <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400 font-bold">LOGO</div>
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md uppercase">Presencial</span>
                <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md uppercase">Urgente</span>
            </div>
            <h1 class="text-2xl font-black text-gray-900">Desarrollador Web Junior</h1>
            <p class="text-lg font-medium text-blue-600">Empresa de Tecnología S.A.</p>
            <div class="flex gap-4 mt-2 text-sm text-gray-500 font-medium">
                <span>Lima, Perú</span>
                <span>S/. 2,500 - S/. 3,000</span>
            </div>
        </div>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 space-y-10">

        <section class="space-y-6">
            <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                <h3 class="text-xl font-extrabold text-gray-800">Identificación y Residencia</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Apellidos Completos:</label>
                    <input type="text" placeholder="Ej: Pérez García" class="rounded-xl border-gray-200 bg-gray-50 py-3">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Distrito Actual:</label>
                    <input type="text" placeholder="Ej: Miraflores" class="rounded-xl border-gray-200 bg-gray-50 py-3">
                </div>
            </div>
        </section>

        <section class="space-y-6">
            <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                <div class="w-2 h-8 bg-green-500 rounded-full"></div>
                <h3 class="text-xl font-extrabold text-gray-800">Medios de Contacto</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Número de Celular:</label>
                    <input type="tel" placeholder="999888777" class="rounded-xl border-gray-200 bg-gray-50 py-3">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">LinkedIn:</label>
                    <input type="text" placeholder="https://linkedin.com/in/usuario" class="rounded-xl border-gray-200 bg-gray-50 py-3">
                </div>
            </div>
        </section>

        <div class="flex flex-col gap-4 pt-6">
            <button class="w-full py-4 bg-blue-600 text-white text-lg font-black rounded-2xl shadow-lg uppercase tracking-widest">
                Enviar mi Postulación
            </button>
            <p class="text-center text-xs text-gray-400 font-medium">
                Al postular, tus datos serán compartidos con el equipo de reclutamiento.
            </p>
        </div>
    </div>
</div>
