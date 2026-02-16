<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Perfil del Postulante Extraído') }}
    </h2>
</x-slot>

<section class="space-y-6">
    <div class="bg-gray-900 p-6 rounded-lg shadow-lg border border-gray-800">
        <h2 class="text-xl font-bold text-green-400 mb-4">{{ $datosParaVista['mensaje'] }}</h2>

        <p class="text-gray-400 mb-6">
            ID de Drive: <span class="text-blue-400 font-mono">{{ $datosParaVista['drive_id'] }}</span>
        </p>

        @if(isset($datosParaVista['datos_extraidos']))
            @php $extraidos = $datosParaVista['datos_extraidos']; @endphp

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-blue-300 border-b border-gray-700 mb-3 pb-1">I. Identificación y Ubicación</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Nombres Completos:</span>
                        <p class="text-gray-200">{{ $extraidos['identificacion_ubicacion']['nombres_completos'] ?? 'No encontrado' }}</p>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Apellidos:</span>
                        <p class="text-gray-200">{{ $extraidos['identificacion_ubicacion']['apellidos_todos'] ?? 'No encontrado' }}</p>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Ubicación:</span>
                        <p class="text-gray-200">
                            {{ $extraidos['identificacion_ubicacion']['distrito'] ?? 'S/D' }},
                            {{ $extraidos['identificacion_ubicacion']['departamento_provincia'] ?? 'S/D' }}
                        </p>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Contacto Directo:</span>
                        <p class="text-gray-200">{{ $extraidos['contacto']['celular'] ?? 'No encontrado' }}</p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-blue-300 border-b border-gray-700 mb-3 pb-1">II. Perfil Académico</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Carrera Profesional:</span>
                        <p class="text-gray-200">{{ $extraidos['perfil_academico']['carrera_profesional'] ?? 'No encontrado' }}</p>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-500">Grado Académico:</span>
                        <p class="text-gray-200">{{ $extraidos['perfil_academico']['grado_academico'] ?? 'No encontrado' }}</p>
                    </div>
                    <div class="flex flex-col md:col-span-2">
                        <span class="text-sm font-medium text-gray-500">Postgrado / Maestría:</span>
                        <p class="text-gray-200">
                            {{ $extraidos['perfil_academico']['maestria_postgrados'] ?? 'Ninguno' }}
                            @if(isset($extraidos['perfil_academico']['lugar_obtencion']))
                                en {{ $extraidos['perfil_academico']['lugar_obtencion'] }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-blue-300 border-b border-gray-700 mb-3 pb-1">III. Experiencia y Trayectoria Laboral</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 bg-gray-800 rounded border border-gray-700">
                            <span class="text-xs text-gray-500 block">Exp. General</span>
                            <span class="text-green-400 font-bold">{{ $extraidos['trayectoria_laboral']['anios_experiencia_general'] ?? '0' }} años</span>
                        </div>
                        <div class="p-3 bg-gray-800 rounded border border-gray-700">
                            <span class="text-xs text-gray-500 block">¿Trabajando actualmente?</span>
                            <span class="text-yellow-400 font-bold">{{ $extraidos['trayectoria_laboral']['esta_trabajando'] ?? 'No indica' }}</span>
                        </div>
                    </div>

                    @php
                        $cargos = [
                            'Último Cargo' => $extraidos['trayectoria_laboral']['ultimo_cargo'],
                            'Penúltimo Cargo' => $extraidos['trayectoria_laboral']['penultimo_cargo'],
                            'Antepenúltimo Cargo' => $extraidos['trayectoria_laboral']['antepenultimo_cargo']
                        ];
                    @endphp

                    @foreach($cargos as $titulo => $cargo)
                        @if(isset($cargo['puesto']))
                        <div class="pl-4 border-l-2 border-blue-600">
                            <span class="text-xs font-bold text-blue-500 uppercase">{{ $titulo }}</span>
                            <p class="text-gray-200 font-semibold">{{ $cargo['puesto'] }}</p>
                            <p class="text-sm text-gray-400">{{ $cargo['empresa'] }} | {{ $cargo['periodo'] }}</p>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-semibold text-blue-300 border-b border-gray-700 mb-3 pb-1">IV. Canales Digitales</h3>
                <div class="flex flex-col space-y-2">
                    <p class="text-gray-200"><span class="text-gray-500">Email:</span> {{ $extraidos['contacto']['correo_personal'] ?? 'No encontrado' }}</p>
                    @if(isset($extraidos['contacto']['linkedin']))
                        <a href="{{ $extraidos['contacto']['linkedin'] }}" target="_blank" class="text-blue-400 hover:underline">Ver Perfil de LinkedIn</a>
                    @endif
                </div>
            </div>

        @else
            <div class="p-4 bg-red-900/20 border border-red-900 rounded text-red-400">
                No se pudieron extraer los datos o el formato del CV no es legible.
            </div>
        @endif
    </div>
</section>
