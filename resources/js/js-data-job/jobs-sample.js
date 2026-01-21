/* ==========================================
   DATOS DE OFERTAS LABORALES - EJEMPLO
   ========================================== 
   
   En producción, estos datos vendrían de:
   GET /api/jobs
   
   Respuesta esperada del backend Laravel:
   {
     "data": [...ofertas],
     "current_page": 1,
     "last_page": 10,
     "total": 200
   }
   ========================================== */

const jobsData = [
    {
        id: 1,
        titulo: "Vendedor de Campo",
        empresa: "RETAIL S.A.C.",
        logo_empresa: "https://ui-avatars.com/api/?name=RETAIL&background=3b82f6&color=fff",
        ubicacion: "Lima, Lima",
        departamento: "Lima",
        salario: "S/. 1,500.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "ventas",
        fecha_publicacion: "2025-01-20",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Importante empresa del sector retail busca vendedores con experiencia en ventas de campo. Ofrecemos un ambiente laboral dinámico y oportunidades de crecimiento.",
        requisitos: [
            "Experiencia mínima de 1 año en ventas",
            "Secundaria completa",
            "Proactivo y orientado a resultados",
            "Disponibilidad inmediata"
        ],
        beneficios: [
            "Beneficios de ley",
            "Comisiones por cumplimiento de metas",
            "Capacitaciones constantes"
        ]
    },
    {
        id: 2,
        titulo: "Operador de CallCenter Bilingüe",
        empresa: "CONTACT CENTER PERU",
        logo_empresa: "https://ui-avatars.com/api/?name=CONTACT&background=10b981&color=fff",
        ubicacion: "Lima, San Isidro",
        departamento: "Lima",
        salario: "S/. 1,800.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "callcenter",
        fecha_publicacion: "2025-01-19",
        urgente: true,
        nuevo: true,
        destacado: false,
        descripcion: "Buscamos operadores con inglés avanzado para atención telefónica a clientes internacionales. Horario rotativo.",
        requisitos: [
            "Inglés avanzado (indispensable)",
            "Experiencia en atención al cliente de 6 meses",
            "Disponibilidad para trabajar en turnos rotativos",
            "Bachiller o estudiante universitario"
        ],
        beneficios: [
            "Planilla desde el primer día",
            "Bonos por desempeño",
            "Seguro de salud",
            "Línea de carrera"
        ]
    },
    {
        id: 3,
        titulo: "Asistente Administrativo",
        empresa: "CORPORACIÓN LIMA SAC",
        logo_empresa: "https://ui-avatars.com/api/?name=CORP&background=6366f1&color=fff",
        ubicacion: "Lima, Miraflores",
        departamento: "Lima",
        salario: "A convenir",
        modalidad: "Híbrido",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-18",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Empresa líder en el sector corporativo requiere asistente administrativo con conocimientos en Office y gestión documental.",
        requisitos: [
            "Estudios técnicos o universitarios en Administración",
            "Dominio de Excel nivel intermedio",
            "Experiencia mínima de 1 año",
            "Excelente capacidad de organización"
        ],
        beneficios: [
            "Trabajo híbrido (3 días presencial, 2 remoto)",
            "Beneficios corporativos",
            "Seguro EPS",
            "Buen ambiente laboral"
        ]
    },
    {
        id: 4,
        titulo: "Auxiliar de Almacén",
        empresa: "LOGÍSTICA EXPRESS",
        logo_empresa: "https://ui-avatars.com/api/?name=LOG&background=f59e0b&color=fff",
        ubicacion: "Lima, Ate",
        departamento: "Lima",
        salario: "S/. 1,200.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "almacen",
        fecha_publicacion: "2025-01-17",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Se requiere personal para el área de almacén con experiencia en inventarios y picking.",
        requisitos: [
            "Secundaria completa",
            "Experiencia de 6 meses en almacén",
            "Disponibilidad para trabajar de lunes a sábado",
            "Residir cerca de Ate Vitarte"
        ],
        beneficios: [
            "Planilla desde el primer día",
            "Movilidad",
            "Refrigerio",
            "Estabilidad laboral"
        ]
    },
    {
        id: 5,
        titulo: "Desarrollador Full Stack",
        empresa: "TECH SOLUTIONS PERU",
        logo_empresa: "https://ui-avatars.com/api/?name=TECH&background=8b5cf6&color=fff",
        ubicacion: "Lima, San Isidro",
        departamento: "Lima",
        salario: "S/. 4,500.00 - S/. 6,000.00",
        modalidad: "Remoto",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-20",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Startup tecnológica busca desarrollador con experiencia en Laravel y React para proyectos innovadores.",
        requisitos: [
            "3+ años de experiencia en desarrollo web",
            "Dominio de Laravel y React",
            "Conocimientos en AWS o GCP",
            "Inglés técnico intermedio"
        ],
        beneficios: [
            "100% remoto",
            "Horario flexible",
            "Laptop de trabajo",
            "Capacitaciones en tecnologías de punta"
        ]
    },
    {
        id: 6,
        titulo: "Asesor de Atención al Cliente",
        empresa: "BANCO NACIONAL",
        logo_empresa: "https://ui-avatars.com/api/?name=BANCO&background=ef4444&color=fff",
        ubicacion: "Arequipa, Arequipa",
        departamento: "Arequipa",
        salario: "S/. 1,650.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "atencion",
        fecha_publicacion: "2025-01-19",
        urgente: false,
        nuevo: true,
        destacado: false,
        descripcion: "Importante entidad bancaria requiere asesores para brindar atención en agencia.",
        requisitos: [
            "Bachiller en carreras afines",
            "Experiencia en atención al cliente de 1 año",
            "Orientación al servicio",
            "Disponibilidad inmediata"
        ],
        beneficios: [
            "Ingreso a planilla",
            "Seguros de salud",
            "Descuentos corporativos",
            "Línea de carrera en el sector bancario"
        ]
    },
    {
        id: 7,
        titulo: "Operario de Producción",
        empresa: "INDUSTRIAS ALIMENTARIAS",
        logo_empresa: "https://ui-avatars.com/api/?name=IND&background=14b8a6&color=fff",
        ubicacion: "Lima, Lurín",
        departamento: "Lima",
        salario: "S/. 1,300.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "produccion",
        fecha_publicacion: "2025-01-16",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Empresa del rubro alimentario necesita operarios para planta de producción en Lurín.",
        requisitos: [
            "Secundaria completa",
            "Experiencia en plantas industriales (deseable)",
            "Disponibilidad para trabajar en turnos",
            "Proactivo y trabajo en equipo"
        ],
        beneficios: [
            "Planilla completa",
            "Movilidad y alimentación",
            "Seguro complementario",
            "Oportunidad de crecimiento"
        ]
    },
    {
        id: 8,
        titulo: "Community Manager",
        empresa: "AGENCIA DIGITAL",
        logo_empresa: "https://ui-avatars.com/api/?name=DIGITAL&background=ec4899&color=fff",
        ubicacion: "Lima, Barranco",
        departamento: "Lima",
        salario: "S/. 2,000.00 - S/. 2,500.00",
        modalidad: "Híbrido",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-20",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Agencia creativa busca community manager con experiencia en manejo de redes sociales y creación de contenido.",
        requisitos: [
            "Experiencia mínima de 2 años en redes sociales",
            "Conocimiento en herramientas de diseño (Canva, Photoshop)",
            "Creatividad y redacción publicitaria",
            "Portfolio de trabajos previos"
        ],
        beneficios: [
            "Trabajo híbrido",
            "Ambiente creativo",
            "Flexibilidad horaria",
            "Proyectos diversos"
        ]
    },
    {
        id: 9,
        titulo: "Practicante de Contabilidad",
        empresa: "ESTUDIO CONTABLE LIMA",
        logo_empresa: "https://ui-avatars.com/api/?name=ESTUDIO&background=64748b&color=fff",
        ubicacion: "Lima, Jesús María",
        departamento: "Lima",
        salario: "S/. 930.00",
        modalidad: "Presencial",
        tipo_contrato: "Part-time",
        categoria: "administracion",
        fecha_publicacion: "2025-01-18",
        urgente: false,
        nuevo: false,
        destacado: false,
        descripcion: "Estudio contable requiere practicante de contabilidad para apoyo en labores administrativas y tributarias.",
        requisitos: [
            "Estudiante de Contabilidad (del 7mo ciclo en adelante)",
            "Conocimientos básicos de tributación",
            "Dominio de Excel nivel intermedio",
            "Disponibilidad de 6 horas diarias"
        ],
        beneficios: [
            "Subvención económica",
            "Convenio con universidad",
            "Aprendizaje en tributación",
            "Posibilidad de contrato posterior"
        ]
    },
    {
        id: 10,
        titulo: "Supervisor de Ventas",
        empresa: "DISTRIBUIDORA NACIONAL",
        logo_empresa: "https://ui-avatars.com/api/?name=DIST&background=f97316&color=fff",
        ubicacion: "Cusco, Cusco",
        departamento: "Cusco",
        salario: "S/. 2,800.00 + comisiones",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "ventas",
        fecha_publicacion: "2025-01-15",
        urgente: true,
        nuevo: false,
        destacado: true,
        descripcion: "Distribuidora líder busca supervisor de ventas con experiencia en manejo de equipos.",
        requisitos: [
            "Experiencia de 2 años en supervisión de ventas",
            "Licencia de conducir A1 vigente",
            "Disponibilidad para viajar",
            "Habilidades de liderazgo"
        ],
        beneficios: [
            "Comisiones atractivas",
            "Movilidad asignada",
            "Seguro de salud",
            "Bonos trimestrales"
        ]
    },
    {
        id: 11,
        titulo: "Recepcionista",
        empresa: "HOTEL BOUTIQUE",
        logo_empresa: "https://ui-avatars.com/api/?name=HOTEL&background=06b6d4&color=fff",
        ubicacion: "Lima, Miraflores",
        departamento: "Lima",
        salario: "S/. 1,400.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "atencion",
        fecha_publicacion: "2025-01-19",
        urgente: false,
        nuevo: true,
        destacado: false,
        descripcion: "Hotel boutique en Miraflores busca recepcionista con inglés para atención a huéspedes.",
        requisitos: [
            "Experiencia de 1 año en hotelería o turismo",
            "Inglés intermedio (indispensable)",
            "Excelente presentación",
            "Disponibilidad para turnos rotativos"
        ],
        beneficios: [
            "Propinas",
            "Alimentación en el hotel",
            "Capacitaciones en hospitalidad",
            "Ambiente grato"
        ]
    },
    {
        id: 12,
        titulo: "Chofer de Reparto",
        empresa: "COURIER EXPRESS",
        logo_empresa: "https://ui-avatars.com/api/?name=COURIER&background=84cc16&color=fff",
        ubicacion: "Lima, Lima",
        departamento: "Lima",
        salario: "S/. 1,500.00 + bonos",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "almacen",
        fecha_publicacion: "2025-01-17",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Empresa de courier requiere choferes con licencia A-IIa para reparto de paquetería.",
        requisitos: [
            "Licencia de conducir A-IIa vigente",
            "Experiencia mínima de 1 año en reparto",
            "Conocimiento de rutas en Lima",
            "Disponibilidad inmediata"
        ],
        beneficios: [
            "Bonos por productividad",
            "Movilidad asignada",
            "Combustible cubierto",
            "Estabilidad laboral"
        ]
    },
    {
        id: 13,
        titulo: "Analista de Marketing Digital",
        empresa: "ECOMMERCE PERU",
        logo_empresa: "https://ui-avatars.com/api/?name=ECOM&background=a855f7&color=fff",
        ubicacion: "Lima, San Isidro",
        departamento: "Lima",
        salario: "S/. 3,000.00 - S/. 3,500.00",
        modalidad: "Remoto",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-20",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Ecommerce en crecimiento busca analista de marketing digital con experiencia en Google Ads y Meta Ads.",
        requisitos: [
            "Experiencia de 2 años en marketing digital",
            "Certificación en Google Ads (deseable)",
            "Conocimiento en analytics y SEO",
            "Inglés intermedio"
        ],
        beneficios: [
            "100% remoto",
            "Horario flexible",
            "Bonos por cumplimiento de KPIs",
            "Capacitaciones constantes"
        ]
    },
    {
        id: 14,
        titulo: "Técnico en Mantenimiento",
        empresa: "SERVICIOS INDUSTRIALES",
        logo_empresa: "https://ui-avatars.com/api/?name=SERV&background=f43f5e&color=fff",
        ubicacion: "Piura, Piura",
        departamento: "Piura",
        salario: "S/. 2,200.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "produccion",
        fecha_publicacion: "2025-01-16",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Empresa de servicios industriales necesita técnico en mantenimiento electromecánico.",
        requisitos: [
            "Formación técnica en Electromecánica o afines",
            "Experiencia de 2 años en mantenimiento industrial",
            "Conocimientos en sistemas hidráulicos y neumáticos",
            "Disponibilidad para trabajar en campo"
        ],
        beneficios: [
            "Planilla completa",
            "EPPs proporcionados",
            "Seguro contra accidentes",
            "Oportunidad de crecimiento"
        ]
    },
    {
        id: 15,
        titulo: "Ejecutivo de Cuentas",
        empresa: "BANCO FINANCIERO",
        logo_empresa: "https://ui-avatars.com/api/?name=BANCO&background=0891b2&color=fff",
        ubicacion: "Lima, San Borja",
        departamento: "Lima",
        salario: "S/. 2,500.00 + comisiones",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "ventas",
        fecha_publicacion: "2025-01-19",
        urgente: false,
        nuevo: true,
        destacado: false,
        descripcion: "Entidad financiera busca ejecutivos de cuentas para captación y gestión de clientes.",
        requisitos: [
            "Experiencia de 1 año en ventas (preferible sector financiero)",
            "Bachiller universitario",
            "Orientación a cumplimiento de metas",
            "Excelentes habilidades comunicativas"
        ],
        beneficios: [
            "Comisiones sin techo",
            "Beneficios corporativos del banco",
            "Capacitación continua",
            "Línea de carrera"
        ]
    },
    {
        id: 16,
        titulo: "Auxiliar de Limpieza",
        empresa: "SERVICIOS GENERALES SAC",
        logo_empresa: "https://ui-avatars.com/api/?name=SERV&background=78716c&color=fff",
        ubicacion: "Lima, Surco",
        departamento: "Lima",
        salario: "S/. 1,100.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "produccion",
        fecha_publicacion: "2025-01-18",
        urgente: false,
        nuevo: false,
        destacado: false,
        descripcion: "Empresa de servicios requiere personal de limpieza para edificios corporativos en Surco.",
        requisitos: [
            "Experiencia de 6 meses en limpieza",
            "Disponibilidad inmediata",
            "Responsable y puntual",
            "Preferible residir en zonas cercanas"
        ],
        beneficios: [
            "Planilla completa",
            "Uniformes e insumos proporcionados",
            "Estabilidad laboral",
            "Buen trato"
        ]
    },
    {
        id: 17,
        titulo: "Diseñador Gráfico",
        empresa: "CREATIVA AGENCIA",
        logo_empresa: "https://ui-avatars.com/api/?name=CREA&background=db2777&color=fff",
        ubicacion: "Lima, Barranco",
        departamento: "Lima",
        salario: "S/. 2,200.00 - S/. 2,800.00",
        modalidad: "Híbrido",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-20",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Agencia creativa busca diseñador gráfico con experiencia en branding y publicidad digital.",
        requisitos: [
            "Experiencia de 2 años en diseño gráfico",
            "Dominio de Adobe Creative Suite",
            "Portfolio actualizado",
            "Creatividad y atención al detalle"
        ],
        beneficios: [
            "Ambiente creativo",
            "Trabajo híbrido",
            "Proyectos variados",
            "Crecimiento profesional"
        ]
    },
    {
        id: 18,
        titulo: "Enfermero/a",
        empresa: "CLÍNICA SALUD TOTAL",
        logo_empresa: "https://ui-avatars.com/api/?name=SALUD&background=dc2626&color=fff",
        ubicacion: "Trujillo, Trujillo",
        departamento: "La Libertad",
        salario: "S/. 2,400.00",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "atencion",
        fecha_publicacion: "2025-01-17",
        urgente: true,
        nuevo: false,
        destacado: false,
        descripcion: "Clínica privada requiere enfermeros titulados con experiencia en hospitalización.",
        requisitos: [
            "Título profesional de Enfermería",
            "Colegiatura vigente",
            "Experiencia de 1 año en clínicas u hospitales",
            "Disponibilidad para turnos rotativos"
        ],
        beneficios: [
            "Planilla completa",
            "Seguro de salud",
            "Capacitaciones médicas",
            "Estabilidad laboral"
        ]
    },
    {
        id: 19,
        titulo: "Vendedor Mostrador",
        empresa: "FERRETERÍA INDUSTRIAL",
        logo_empresa: "https://ui-avatars.com/api/?name=FERRE&background=eab308&color=fff",
        ubicacion: "Lima, La Victoria",
        departamento: "Lima",
        salario: "S/. 1,350.00 + comisiones",
        modalidad: "Presencial",
        tipo_contrato: "Tiempo completo",
        categoria: "ventas",
        fecha_publicacion: "2025-01-16",
        urgente: false,
        nuevo: false,
        destacado: false,
        descripcion: "Ferretería en crecimiento busca vendedores de mostrador con conocimiento en materiales de construcción.",
        requisitos: [
            "Secundaria completa",
            "Experiencia de 6 meses en ferreterías (deseable)",
            "Conocimiento de productos de construcción",
            "Buena atención al cliente"
        ],
        beneficios: [
            "Comisiones por ventas",
            "Planilla desde el inicio",
            "Capacitación en productos",
            "Estabilidad"
        ]
    },
    {
        id: 20,
        titulo: "Contador Senior",
        empresa: "CONSULTORA TRIBUTARIA",
        logo_empresa: "https://ui-avatars.com/api/?name=CONSULT&background=0d9488&color=fff",
        ubicacion: "Lima, San Isidro",
        departamento: "Lima",
        salario: "S/. 4,000.00 - S/. 5,000.00",
        modalidad: "Híbrido",
        tipo_contrato: "Tiempo completo",
        categoria: "administracion",
        fecha_publicacion: "2025-01-20",
        urgente: false,
        nuevo: true,
        destacado: true,
        descripcion: "Consultora tributaria requiere contador senior para asesoría a clientes corporativos.",
        requisitos: [
            "Contador Público Colegiado",
            "Experiencia de 5 años en tributación",
            "Conocimiento actualizado de normativa SUNAT",
            "Especialización en auditoría tributaria (deseable)"
        ],
        beneficios: [
            "Salario competitivo",
            "Trabajo híbrido",
            "Bonos por proyectos",
            "Crecimiento profesional"
        ]
    }
];

// Calcular días desde publicación
jobsData.forEach(job => {
    const publicado = new Date(job.fecha_publicacion);
    const hoy = new Date();
    const diff = Math.floor((hoy - publicado) / (1000 * 60 * 60 * 24));
    
    if (diff === 0) {
        job.tiempo_publicado = "Hace unas horas";
    } else if (diff === 1) {
        job.tiempo_publicado = "Hace 1 día";
    } else {
        job.tiempo_publicado = `Hace ${diff} días`;
    }
});