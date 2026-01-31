
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Formulario de Identificación y Ubicación -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <form method="POST">

                        @method('PUT')

                        <!-- Identificación y Ubicación -->
                        <h3 class="text-lg font-semibold">Identificación y Ubicación</h3>
                        <div class="form-group">
                            <label for="codigo">Código:</label>
                            <input type="text" class="form-control" id="codigo" name="codigo"  required>
                        </div>
                        <div class="form-group">
                            <label for="nombres_completos">Nombres Completos:</label>
                            <input type="text" class="form-control" id="nombres_completos" name="nombres_completos" >
                        </div>
                        <div class="form-group">
                            <label for="apellidos">Apellidos:</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" >
                        </div>
                        <div class="form-group">
                            <label for="distrito">Distrito:</label>
                            <input type="text" class="form-control" id="distrito" name="distrito" >
                        </div>
                        <div class="form-group">
                            <label for="departamento">Departamento / Provincia:</label>
                            <input type="text" class="form-control" id="departamento" name="departamento" >
                        </div>

                        <!-- Perfil Académico -->
                        <h3 class="text-lg font-semibold">Perfil Académico</h3>
                        <div class="form-group">
                            <label for="carrera_profesional">Carrera Profesional:</label>
                            <input type="text" class="form-control" id="carrera_profesional" name="carrera_profesional" >
                        </div>
                        <div class="form-group">
                            <label for="grado_academico">Grado Académico:</label>
                            <input type="text" class="form-control" id="grado_academico" name="grado_academico" >
                        </div>
                        <div class="form-group">
                            <label for="maestria_postgrado">Maestría o Postgrados:</label>
                            <input type="text" class="form-control" id="maestria_postgrado" name="maestria_postgrado" >
                        </div>
                        <div class="form-group">
                            <label for="fecha_maestria">Fecha de Maestría/Postgrado:</label>
                            <input type="month" class="form-control" id="fecha_maestria" name="fecha_maestria" >
                        </div>
                        <div class="form-group">
                            <label for="lugar_obtenido">Lugar donde lo obtuvo:</label>
                            <input type="text" class="form-control" id="lugar_obtenido" name="lugar_obtenido" >
                        </div>

                        <!-- Experiencia y Trayectoria Laboral -->
                        <h3 class="text-lg font-semibold">Experiencia y Trayectoria Laboral</h3>
                        <div class="form-group">
                            <label for="años_experiencia_general">Años de Experiencia General:</label>
                            <input type="number" class="form-control" id="años_experiencia_general" name="años_experiencia_general" >
                        </div>
                        <div class="form-group">
                            <label for="años_experiencia_especifica">Años de Experiencia Específica en el Cargo:</label>
                            <input type="number" class="form-control" id="años_experiencia_especifica" name="años_experiencia_especifica" >
                        </div>
                        <div class="form-group">
                            <label for="ultimo_cargo">Último Cargo:</label>
                            <input type="text" class="form-control" id="ultimo_cargo" name="ultimo_cargo" >
                        </div>
                        <div class="form-group">
                            <label for="penultimo_cargo">Penúltimo Cargo:</label>
                            <input type="text" class="form-control" id="penultimo_cargo" name="penultimo_cargo" >
                        </div>
                        <div class="form-group">
                            <label for="antepenultimo_cargo">Antepenúltimo Cargo:</label>
                            <input type="text" class="form-control" id="antepenultimo_cargo" name="antepenultimo_cargo" >
                        </div>
                        <div class="form-group">
                            <label for="sector">Sector:</label>
                            <input type="text" class="form-control" id="sector" name="sector" >
                        </div>
                        <div class="form-group">
                            <label for="cargo">Cargo:</label>
                            <input type="text" class="form-control" id="cargo" name="cargo" >
                        </div>
                        <div class="form-group">
                            <label for="trabajando">¿Está trabajando?</label>
                            <select class="form-control" id="trabajando" name="trabajando">
                                <option value="1" >Sí</option>
                                <option value="0" >No</option>
                            </select>
                        </div>

                        <!-- Contacto -->
                        <h3 class="text-lg font-semibold">Contacto</h3>
                        <div class="form-group">
                            <label for="correo_personal">Correo Personal:</label>
                            <input type="email" class="form-control" id="correo_personal" name="correo_personal" >
                        </div>
                        <div class="form-group">
                            <label for="celular">Celular:</label>
                            <input type="text" class="form-control" id="celular" name="celular" >
                        </div>
                        <div class="form-group">
                            <label for="linkedin">LinkedIn:</label>
                            <input type="url" class="form-control" id="linkedin" name="linkedin" >
                        </div>

                        <!-- Subir CV -->
                        <div class="form-group">
                            <label for="cv">Subir CV (PDF):</label>
                            <input type="file" class="form-control" id="cv" name="cv" accept=".pdf">
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
