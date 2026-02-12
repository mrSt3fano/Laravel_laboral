<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>

<section class="space-y-4">
    <div class="bg-gray-900 p-6 rounded-lg shadow-lg border border-gray-800">
        <h2 class="text-xl font-bold text-green-400 mb-4">{{ $datosParaVista['mensaje'] }}</h2>

        <p class="text-gray-400 mb-6">
            ID de Drive: <span class="text-blue-400 font-mono">{{ $datosParaVista['drive_id'] }}</span>
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if(isset($datosParaVista['datos_extraidos']))
            <div class="flex flex-col">
                <span class="text-sm font-medium text-gray-500">Nombre Completo:</span>
                <p class="text-gray-200">{{ $datosParaVista['datos_extraidos']['nombre_completo'] ?? 'No encontrado' }}</p>
            </div>

            <div class="flex flex-col">
                <span class="text-sm font-medium text-gray-500">Correo:</span>
                <p class="text-gray-200">{{ $datosParaVista['datos_extraidos']['email'] ?? 'No encontrado' }}</p>
            </div>

            <div class="flex flex-col md:col-span-2">
                <span class="text-sm font-medium text-gray-500">Habilidades:</span>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($datosParaVista['datos_extraidos']['habilidades'] ?? [] as $skill)
                    <span class="px-3 py-1 bg-blue-900 text-blue-200 text-xs rounded-full border border-blue-700">
                        {{ $skill }}
                    </span>
                    @endforeach
                </div>
            </div>
            @else
            <p class="text-red-400">No se pudieron extraer los datos.</p>
            @endif
        </div>
    </div>
</section>
