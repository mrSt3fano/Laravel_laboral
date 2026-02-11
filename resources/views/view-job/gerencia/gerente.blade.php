<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Gerencial - IBHunter</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f4f7;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #1a1f26;
            padding-top: 85px;
        }

        .card-corporate {
            border: 1px solid #d1d5db !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
            background: white;
        }

        .btn-corporate {
            background-color: #1e293b;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s ease;
            color: white;
            text-decoration: none;
            display: block;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
        }

        .btn-corporate:hover {
            background-color: #0f172a;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-1px);
        }

        /* Clase nueva para el botón Panel Principal */
        .btn-principal {
            background-color: #2563eb;
        }

        .btn-principal:hover {
            background-color: #1d4ed8;
        }

        .section-divider {
            border-left: 4px solid #334155;
            padding-left: 12px;
            margin-bottom: 20px;
        }

        .status-badge {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <header class="fixed top-0 left-0 w-full bg-slate-800 py-4 shadow-md z-50">
        <div class="max-w-4xl mx-auto px-4 flex justify-between items-center">
            <div>
                <h2 class="text-white font-bold text-lg tracking-tight uppercase">
                    Panel de Control Gerencial
                </h2>
                <p class="text-slate-400 text-xs font-medium">Sistema Interno de Auditoría y Reportes</p>
            </div>
            <span class="text-slate-500 font-mono text-sm text-right">Bienvenido {{ Auth::user()->name }}</span>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-4 pb-20">

        <div class="p-6 mb-6 card-corporate">
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2 py-0.5 border border-slate-300 text-slate-600 text-[10px] font-bold uppercase tracking-widest">
                    Acceso Restringido
                </span>
                <div class="flex items-center gap-2">
                    <span class="status-badge flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Versión de sistema v.0.1.1
                    </span>
                </div>
            </div>

            <h1 class="text-xl font-bold text-slate-900 border-b pb-2">Consolidado de Registros</h1>

            <div class="grid grid-cols-3 gap-4 mt-4">
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Empresa</p>
                    <p class="text-sm font-bold text-slate-800">IBGROUP</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Unidad de Negocio</p>
                    <p class="text-sm font-bold ">IBHUNTER</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Sede Operativa</p>
                    <p class="text-sm font-bold text-slate-800">CENTRAL - LIMA</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8 card-corporate">

            <section>
                <div class="section-divider">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Protocolo de Salida</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div class="flex flex-col">
                        <label class="text-[11px] font-bold text-slate-500 mb-1 uppercase">Formato Final</label>
                        <input type="text" value="Excel Document (.xlsx)" readonly
                            class="border border-slate-200 bg-slate-50 p-2.5 text-sm text-slate-700">
                    </div>
                    <div class="flex flex-col">
                        <label class="text-[11px] font-bold text-slate-500 mb-1 uppercase">Compresión de Datos</label>
                        <input type="text" value="Exportación de la base de datos en formato excel" readonly
                            class="border border-slate-200 bg-slate-50 p-2.5 text-sm text-slate-700">
                    </div>
                </div>
                <div class="p-3 bg-blue-50 border-l-2 border-blue-400">
                    <p class="text-[11px] text-blue-800 font-bold uppercase mb-1">Nota de Cumplimiento:</p>
                    <p class="text-[11px] text-blue-700 leading-normal">
                        La exportación incluirá: Perfiles Académicos, Historial Laboral Completo y Datos de Contacto Unificados bajo normativa de Protección de Datos Personales.
                    </p>
                </div>
            </section>

            <div class="pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="/gerencia/exportar-usuarios" class="btn-corporate">
                        Exportar Perfil Usuarios
                    </a>
                    <a href="/gerencia/exportar-aplicacion" class="btn-corporate">
                        Exportar Aplicación de Usuarios
                    </a>
                    <a href='/gerencia/exportar-publicador' class="btn-corporate">
                        Exportar Datos Publicador
                    </a>
                    <a href='/trabajos' class="btn-corporate btn-principal">
                        Panel Principal
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>

</html>
