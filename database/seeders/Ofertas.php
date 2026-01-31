<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trabajo;

class Ofertas extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'id' => 1,
                'titulo' => 'Vendedor de Campo',
                'descripcion' => 'Importante empresa del sector retail busca vendedores con experiencia en ventas de campo. Ofrecemos un ambiente laboral dinámico y oportunidades de crecimiento.',
                'ubicacion' => 'Lima, Lima',
                'area' => 'ventas',
                'web' => 'https://retail-sac.com',
                'numContacto' => '945888777',
                'estado' => 'activo'
            ],
            [
                'id' => 2,
                'titulo' => 'Operador de CallCenter Bilingüe',
                'descripcion' => 'Buscamos operadores con inglés avanzado para atención telefónica a clientes internacionales. Horario rotativo.',
                'ubicacion' => 'Lima, San Isidro',
                'area' => 'callcenter',
                'web' => 'https://contact-center.com',
                'numContacto' => '912444555',
                'estado' => 'activo'
            ],
            [
                'id' => 3,
                'titulo' => 'Asistente Administrativo',
                'descripcion' => 'Empresa líder en el sector corporativo requiere asistente administrativo con conocimientos en Office y gestión documental.',
                'ubicacion' => 'Lima, Miraflores',
                'area' => 'administracion',
                'web' => 'https://corp-lima.pe',
                'numContacto' => '987333222',
                'estado' => 'activo'
            ],
            [
                'id' => 4,
                'titulo' => 'Auxiliar de Almacén',
                'descripcion' => 'Se requiere personal para el área de almacén con experiencia en inventarios y picking.',
                'ubicacion' => 'Lima, Ate',
                'area' => 'almacen',
                'web' => 'https://logistica-express.com',
                'numContacto' => '954111222',
                'estado' => 'activo'
            ],
            [
                'id' => 5,
                'titulo' => 'Desarrollador Full Stack',
                'descripcion' => 'Startup tecnológica busca desarrollador con experiencia en Laravel y React para proyectos innovadores.',
                'ubicacion' => 'Lima, San Isidro',
                'area' => 'administracion',
                'web' => 'https://tech-solutions.io',
                'numContacto' => '966555444',
                'estado' => 'activo'
            ],
            [
                'id' => 6,
                'titulo' => 'Asesor de Atención al Cliente',
                'descripcion' => 'Importante entidad bancaria requiere asesores para brindar atención en agencia.',
                'ubicacion' => 'Arequipa, Arequipa',
                'area' => 'atencion',
                'web' => 'https://banco-nacional.pe',
                'numContacto' => '944333222',
                'estado' => 'activo'
            ],
            [
                'id' => 7,
                'titulo' => 'Operario de Producción',
                'descripcion' => 'Empresa del rubro alimentario necesita operarios para planta de producción en Lurín.',
                'ubicacion' => 'Lima, Lurín',
                'area' => 'produccion',
                'web' => 'https://ind-alimentarias.com',
                'numContacto' => '911222333',
                'estado' => 'activo'
            ],
            [
                'id' => 8,
                'titulo' => 'Community Manager',
                'descripcion' => 'Agencia creativa busca community manager con experiencia en manejo de redes sociales y creación de contenido.',
                'ubicacion' => 'Lima, Barranco',
                'area' => 'administracion',
                'web' => 'https://agencia-digital.pe',
                'numContacto' => '977888111',
                'estado' => 'activo'
            ],
            [
                'id' => 9,
                'titulo' => 'Practicante de Contabilidad',
                'descripcion' => 'Estudio contable requiere practicante de contabilidad para apoyo en labores administrativas y tributarias.',
                'ubicacion' => 'Lima, Jesús María',
                'area' => 'administracion',
                'web' => 'https://estudio-contable.pe',
                'numContacto' => '933222111',
                'estado' => 'activo'
            ],
            [
                'id' => 10,
                'titulo' => 'Supervisor de Ventas',
                'descripcion' => 'Distribuidora líder busca supervisor de ventas con experiencia en manejo de equipos.',
                'ubicacion' => 'Cusco, Cusco',
                'area' => 'ventas',
                'web' => 'https://dist-nacional.com.pe',
                'numContacto' => '988555222',
                'estado' => 'activo'
            ],
            [
                'id' => 11,
                'titulo' => 'Recepcionista',
                'descripcion' => 'Hotel boutique en Miraflores busca recepcionista con inglés para atención a huéspedes.',
                'ubicacion' => 'Lima, Miraflores',
                'area' => 'atencion',
                'web' => 'https://hotel-boutique.pe',
                'numContacto' => '999777111',
                'estado' => 'activo'
            ],
            [
                'id' => 12,
                'titulo' => 'Chofer de Reparto',
                'descripcion' => 'Empresa de courier requiere choferes con licencia A-IIa para reparto de paquetería.',
                'ubicacion' => 'Lima, Lima',
                'area' => 'almacen',
                'web' => 'https://courier-express.pe',
                'numContacto' => '955444333',
                'estado' => 'activo'
            ],
            [
                'id' => 13,
                'titulo' => 'Analista de Marketing Digital',
                'descripcion' => 'Ecommerce en crecimiento busca analista de marketing digital con experiencia en Google Ads y Meta Ads.',
                'ubicacion' => 'Lima, San Isidro',
                'area' => 'administracion',
                'web' => 'https://ecommerce-peru.pe',
                'numContacto' => '911555999',
                'estado' => 'activo'
            ],
            [
                'id' => 14,
                'titulo' => 'Técnico en Mantenimiento',
                'descripcion' => 'Empresa de servicios industriales necesita técnico en mantenimiento electromecánico.',
                'ubicacion' => 'Piura, Piura',
                'area' => 'produccion',
                'web' => 'https://servicios-industriales.pe',
                'numContacto' => '944888000',
                'estado' => 'activo'
            ],
            [
                'id' => 15,
                'titulo' => 'Ejecutivo de Cuentas',
                'descripcion' => 'Entidad financiera busca ejecutivos de cuentas para captación y gestión de clientes.',
                'ubicacion' => 'Lima, San Borja',
                'area' => 'ventas',
                'web' => 'https://banco-financiero.pe',
                'numContacto' => '922444777',
                'estado' => 'activo'
            ],
            [
                'id' => 16,
                'titulo' => 'Auxiliar de Limpieza',
                'descripcion' => 'Empresa de servicios requiere personal de limpieza para edificios corporativos en Surco.',
                'ubicacion' => 'Lima, Surco',
                'area' => 'produccion',
                'web' => 'https://servicios-generales.pe',
                'numContacto' => '900111222',
                'estado' => 'activo'
            ],
            [
                'id' => 17,
                'titulo' => 'Diseñador Gráfico',
                'descripcion' => 'Agencia creativa busca diseñador gráfico con experiencia en branding y publicidad digital.',
                'ubicacion' => 'Lima, Barranco',
                'area' => 'administracion',
                'web' => 'https://creativa-agencia.pe',
                'numContacto' => '988000999',
                'estado' => 'activo'
            ],
            [
                'id' => 18,
                'titulo' => 'Enfermero/a',
                'descripcion' => 'Clínica privada requiere enfermeros titulados con experiencia en hospitalización.',
                'ubicacion' => 'Trujillo, Trujillo',
                'area' => 'atencion',
                'web' => 'https://salud-total.pe',
                'numContacto' => '944111555',
                'estado' => 'activo'
            ],
            [
                'id' => 19,
                'titulo' => 'Vendedor Mostrador',
                'descripcion' => 'Ferretería en crecimiento busca vendedores de mostrador con conocimiento en materiales de construcción.',
                'ubicacion' => 'Lima, La Victoria',
                'area' => 'ventas',
                'web' => 'https://ferre-industrial.pe',
                'numContacto' => '922888444',
                'estado' => 'activo'
            ],
            [
                'id' => 20,
                'titulo' => 'Contador Senior',
                'descripcion' => 'Consultora tributaria requiere contador senior para asesoría a clientes corporativos.',
                'ubicacion' => 'Lima, San Isidro',
                'area' => 'administracion',
                'web' => 'https://consultora-tributaria.pe',
                'numContacto' => '988444333',
                'estado' => 'activo'
            ],
        ];

        foreach ($jobs as $job) {
            Trabajo::updateOrCreate(['id' => $job['id']], $job);
        }
    }
}
