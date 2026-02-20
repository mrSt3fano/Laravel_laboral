<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis de CV - IBHunter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
        }

        .slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-card {
            animation: slideIn 0.5s ease-out forwards;
        }

        .badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 min-h-screen">

    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-12">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center gap-4 mb-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-lg backdrop-blur">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2m0 0l2-2m-2 2v-2.5M9 12l2 2m0 0l2-2m-2 2v-2.5M9 12L7 10m2 2l2-2m-2 2v2.5M9 12l2 2m0 0l2-2m-2 2v-2.5"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold">CV Analizado Correctamente</h1>
            </div>
            <p class="text-indigo-100 text-lg">Tu currículum ha sido procesado y analizado por nuestra IA Gemini</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto px-4 py-12">

        <!-- Success Alert -->
        <div class="slide-in mb-8 bg-green-50 border-l-4 border-green-500 p-6 rounded-lg">
            <div class="flex gap-4">
                <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <h3 class="font-bold text-green-800 text-lg mb-1">✓ Datos Extraídos Exitosamente</h3>
                    <p class="text-green-700">Se ha completado el análisis de tu CV. Los datos a continuación se guardarán en tu perfil.</p>
                </div>
            </div>
        </div>

        <!-- ID and Location Section -->
        <div class="section-card mb-8">
            <div class="bg-white rounded-xl shadow-xl p-8 border-t-4 border-indigo-600">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-indigo-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Identificación y Ubicación</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Nombres</label>
                        <p class="text-xl font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['nombres_completos'] ?? 'No proporcionado' }}</p>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Apellidos</label>
                        <p class="text-xl font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['apellidos_todos'] ?? 'No proporcionado' }}</p>
                    </div>

                    <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-cyan-600 uppercase tracking-wide">Distrito</label>
                        <p class="text-xl font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['distrito'] ?? 'No proporcionado' }}</p>
                    </div>

                    <div class="bg-gradient-to-br from-cyan-50 to-cyan-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-cyan-600 uppercase tracking-wide">Departamento/Provincia</label>
                        <p class="text-xl font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['departamento_provincia'] ?? 'No proporcionado' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Profile Section -->
        <div class="section-card mb-8">
            <div class="bg-white rounded-xl shadow-xl p-8 border-t-4 border-emerald-600">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-emerald-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Perfil Académico</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Carrera Profesional</label>
                        <p class="text-lg font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['perfil_academico']['carrera_profesional'] ?? 'No proporcionado' }}</p>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Grado Académico</label>
                        <p class="text-lg font-bold text-gray-800 mt-1">
                            <span class="badge badge-success">{{ $datosParaVista['datos_extraidos']['perfil_academico']['grado_academico'] ?? 'No especificado' }}</span>
                        </p>
                    </div>

                    @if($datosParaVista['datos_extraidos']['perfil_academico']['maestria_postgrados'] ?? null)
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-4 rounded-lg md:col-span-2">
                        <label class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Maestría/Postgrados</label>
                        <p class="text-lg font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['perfil_academico']['maestria_postgrados'] ?? 'No proporcionado' }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Work Experience Section -->
        <div class="section-card mb-8">
            <div class="bg-white rounded-xl shadow-xl p-8 border-t-4 border-orange-600">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A4.5 4.5 0 0016 13H4a2 2 0 01-2-2V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Trayectoria Laboral</h2>
                </div>

                <!-- Experience Summary -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="stat-box rounded-lg p-6 text-center">
                        <div class="text-4xl font-bold mb-2">{{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['anios_experiencia_general'] ?? 0 }}</div>
                        <div class="text-indigo-100">Años de Experiencia Global</div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 text-center">
                        <div class="text-3xl font-bold text-orange-600 mb-2">
                            {{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['esta_trabajando'] ?? 0) == 1 ? '✓' : '○' }}
                        </div>
                        <div class="text-gray-700 font-semibold">
                            {{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['esta_trabajando'] ?? 0) == 1 ? 'Actualmente en Búsqueda' : 'Disponible' }}
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6">
                        <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-2">Estado Laboral</div>
                        <span class="badge badge-info">
                            {{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['esta_trabajando'] ?? 0) == 1 ? 'En búsqueda activa' : 'Disponible inmediatamente' }}
                        </span>
                    </div>
                </div>

                <!-- Current Position -->
                <div class="bg-gradient-to-r from-orange-50 to-red-50 border-l-4 border-orange-500 p-6 rounded-lg mb-6">
                    <h3 class="text-sm font-bold text-orange-600 uppercase tracking-wide mb-4">Experiencia Actual</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Cargo</div>
                            <p class="text-lg font-bold text-gray-800">
                                {{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['cargo'] ?? 'No especificado' }}
                            </p>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Empresa</div>
                            <p class="text-lg font-bold text-gray-800">
                                {{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['empresa'] ?? 'No especificada' }}
                            </p>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Sector</div>
                            <p class="text-lg font-bold text-gray-800">
                                {{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['sector'] ?? 'No especificado' }}
                            </p>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Período</div>
                            <p class="text-sm text-gray-700">
                                {{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['fecha_inicio'] ?? 'N/A' }} 
                                →
                                {{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['fecha_fin'] ?? 'Actualidad' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information Section -->
        <div class="section-card mb-8">
            <div class="bg-white rounded-xl shadow-xl p-8 border-t-4 border-purple-600">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Información de Contacto</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-purple-600 uppercase tracking-wide">📧 Email Personal</label>
                        <p class="text-lg font-mono text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['contacto']['correo_personal'] ?? 'No proporcionado' }}</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-purple-600 uppercase tracking-wide">📱 Celular</label>
                        <p class="text-lg font-bold text-gray-800 mt-1">{{ $datosParaVista['datos_extraidos']['contacto']['celular'] ?? 'No proporcionado' }}</p>
                    </div>

                    <a href="{{ $datosParaVista['datos_extraidos']['contacto']['linkedin'] ?? '#' }}" class="md:col-span-2 bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg hover:shadow-md transition-shadow duration-200 {{ is_null($datosParaVista['datos_extraidos']['contacto']['linkedin'] ?? null) ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }}">
                        <label class="text-xs font-semibold text-blue-600 uppercase tracking-wide">🔗 LinkedIn</label>
                        <p class="text-lg font-mono text-blue-800 mt-1 break-all">{{ $datosParaVista['datos_extraidos']['contacto']['linkedin'] ?? 'No proporcionado' }}</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="{{ route('usuarioName') }}" class="flex-1 md:flex-none bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-bold py-4 px-8 rounded-lg hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 text-center">
                <svg class="inline-block w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H3a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Ver Empleos
            </a>
            <a href="javascript:history.back()" class="flex-1 md:flex-none bg-gray-100 text-gray-800 font-bold py-4 px-8 rounded-lg hover:bg-gray-200 transition-colors duration-200 text-center">
                <svg class="inline-block w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                </svg>
                Volver Atrás
            </a>
        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-slate-800 text-white py-8 mt-16">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p class="text-slate-400">© 2025 IBHunter - Plataforma de Análisis de Currículums con IA</p>
        </div>
    </footer>

</body>

</html>
