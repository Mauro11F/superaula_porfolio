@extends('adminlte::page')

@section('title', 'Super Aula | Informes Pedagógicos')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/home') }} ">Inicio</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Historial de Alumnos</a></li>
      </ol>
   </nav>
@stop

@section('content')
    {{-- TARJETAS DE ESTADÍSTICAS --}}
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold mb-2">Informes del ciclo actual</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="font-weight-bold mb-0">{{ $totalInformesCicloActual }}</h2>
                        <i class="fas fa-calendar-check text-primary fa-2x opacity-50"></i>
                    </div>
                    <small class="text-muted">Registros correspondientes al ciclo lectivo vigente</small>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold mb-2">Alumnos con Informes</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="font-weight-bold mb-0">{{ $alumnosConInformes }}</h2>
                        <i class="fas fa-user-check text-success fa-2x opacity-50"></i>
                    </div>
                    <small class="text-success"><i class="fas fa-check-circle mr-1"></i> Alumnos que poseen al menos un registro pedagógico</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 8px;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold mb-2">Total de Informes</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="font-weight-bold mb-0">{{ $totalInformes }}</h2>
                        <i class="fas fa-file-medical-alt text-info fa-2x opacity-50"></i>
                    </div>
                    <small class="text-muted">Registros pedagógicos almacenados</small>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA DE ALUMNOS --}}
    <div class="card card-outline card-primary">
      <div class="card-header border-0">
         <h3 class="card-title font-weight-bold">Listado de Alumnos Matriculados</h3>
      </div>

      <div class="custom-control custom-switch" id="switch-personal">
         <input type="checkbox" class="custom-control-input" id="switchEstado">
         <label class="custom-control-label" for="switchEstado">Mostrar Inactivos</label>
      </div>
      
      <div class="card-body table-responsive">
         <table id="tablaAlumnos" class="table table-bordered table-striped nowrap">
            <thead class="bg-light">
               <tr>
                  <th class="border-top-0">Foto</th>
                  <th class="border-top-0">Nombre y Apellido</th>
                  <th class="border-top-0">DNI</th>
                  <th class="border-top-0">Curso Actual</th>
                  <th class="border-top-0">Último Informe</th>
                  <th class="border-top-0">Estado</th>
                  <th class="border-top-0 text-center">Acciones</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($alumnos as $alumno)
                  {{-- Verificamos si tiene matrícula --}}
                  @php
                     // Obtenemos TODAS las matrículas de este alumno (la relación se llama 'matricula')
                     // Como es una relación hasMany, aunque esté en singular, devuelve una colección.
                     $matriculas = $alumno->matricula;

                     $ultimoInforme = null;
                     $curso = 'N/A';

                     // Si el alumno tiene matrículas, recorremos cada una
                     if ($matriculas) {
                        foreach ($matriculas as $mat) {
                              // Si esta matrícula tiene informes, buscamos el más reciente
                              if ($mat->informesPedagogicos->isNotEmpty()) {
                                 $informe = $mat->informesPedagogicos->sortByDesc('created_at')->first();
                                 
                                 // Guardamos el más reciente de todos
                                 if (!$ultimoInforme || $informe->created_at > $ultimoInforme->created_at) {
                                    $ultimoInforme = $informe;
                                    $curso = $mat->curso->nombreCurso ?? 'N/A';
                                 }
                              }
                        }
                        
                        // Si no tenía informes, igual tomamos el curso de la primera matrícula
                        if (!$ultimoInforme) {
                              $curso = $matriculas->first()->curso->nombreCurso ?? 'N/A';
                        }
                     }

                     $fechaUltimo = $ultimoInforme 
                        ? \Carbon\Carbon::parse($ultimoInforme->created_at)->format('d/m/Y') 
                        : 'Sin informes';
                     // $matricula = $alumno->matricula?->first();
                     // $curso = $matricula->curso->nombreCurso ?? 'N/A';

                     // $estaEliminada = $matricula ? $matricula->trashed() : false;

                     // // Buscamos el último informe de esa matrícula
                     // $ultimoInforme = $matricula->informesPedagogicos->first();
                     // $fechaUltimo = $ultimoInforme ? \Carbon\Carbon::parse($ultimoInforme->created_at)->format('d/m/Y') : 'Sin informes';
                  @endphp
                  <tr class="text-center">
                     <td class="align-middle">
                        <img src="{{ Storage::url($alumno->persona->foto) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" alt="">   
                        {{-- <img src="{{ Storage::url($alumno->persona->foto) }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;"> --}}
                     </td>
                     <td class="align-middle">
                        {{ $alumno->persona->nombre }} {{ $alumno->persona->apellido }}
                        {{-- Un pequeño indicador si el alumno está inactivo --}}
                        {{-- @if($alumno->persona->estado === 'inactivo')
                              <span class="badge badge-danger ml-2">Inactivo</span>
                        @endif --}}
                     </td>
                     <td class="align-middle">{{ $alumno->persona->dni }}</td>
                     <td class="align-middle">
                        <span class="badge badge-light border px-3 py-2" style="font-size: 0.8rem;">{{ $curso }}</span>
                     </td>
                     <td class="align-middle">
                        @if($ultimoInforme)
                              <span class="text-dark"><i class="far fa-calendar-alt mr-1 text-muted"></i> {{ $fechaUltimo }}</span>
                        @else
                              <span class="text-muted font-italic">{{ $fechaUltimo }}</span>
                        @endif
                     </td>
                     <td class="align-middle">
                        @if($alumno->persona->estado === 'inactivo')
                           <span class="badge badge-danger px-2 py-2">Inactivo</span>
                        @else
                           <span class="badge badge-primary px-2 py-2">Activo</span>
                        @endif
                     </td>
                     <td class="align-middle text-center">
                        <a href="{{ route('informes.alumno.historial', $alumno->id) }}" class="btn btn-sm btn-default border-dark" title="Ver Historial Pedagógico">
                           <i class="fas fa-folder-open mr-1"></i> Ver Historial
                        </a>
                     </td>
                  </tr>
               @endforeach
            </tbody>
         </table>
      </div>
    </div>
@stop

@section('css')

@stop

@section('js')
    <script>

      $(function () {
         let table = $("#tablaAlumnos").DataTable({
            "pageLength": 4,
            "lengthMenu": [4, 10, 25, 50],
            "scrollY": '300px', // <-- Forzamos una altura de 400px
            "language": {
                  "emptyTable": "No hay informaciÃ³n",
                  "info": "Mostrando _START_ a _END_ de _TOTAL_ Personas",
                  "infoEmpty": "Mostrando 0 a 0 de 0 Personas",
                  "infoFiltered": "(Filtrado de _MAX_ total Personas)",
                  "lengthMenu": "Mostrar _MENU_ Personas",
                  "loadingRecords": "Cargando...",
                  "processing": "Procesando...",
                  "search": "Buscador:",
                  "zeroRecords": "Sin resultados encontrados",
                  "paginate": {
                     "first": "Primero",
                     "last": "Ãšltimo",
                     "next": "Siguiente",
                     "previous": "Anterior"
                  }
            },
            "responsive": true,
            "scrollX": true,
            "lengthChange": true,
            "autoWidth": false,
         });

         table.buttons().container().appendTo('#tablaAlumnos_wrapper .row:eq(0)');

         // 2. Movemos el switch al lado del buscador (La magia del archivo de Designaciones)
         $("#switch-personal").appendTo("#tablaAlumnos_filter");
         // Le damos un poquito de margen para que no quede pegado al buscador
         // $("#switch-personal").css("margin-left", "15px");

         // 2. Agarramos el contenedor del buscador y lo hacemos flexible
         var $filterContainer = $('#tablaAlumnos_filter');
         $filterContainer.addClass('d-flex justify-content-end align-items-center mb-3');

         // 3. Le damos un margen al switch para que no quede pegado al buscador
         $("#switch-personal").addClass('ml-4 mb-0');

         // 4. Nos aseguramos de que el label del buscador no rompa el diseño
         $filterContainer.find('label').addClass('mb-0 mr-2');

         // 3. Función para filtrar por estado
         function filtrarEstado(estado) {
            // La columna del Estado es la número 4 (0: #, 1: Foto, 2: Nombre, 3: Rol, 4: Estado)
            // Usamos ^ y $ para que busque la palabra exacta ("Activo" o "Inactivo")
            table.column(5).search("^" + estado + "$", true, false).draw();
            
            // Actualizamos el checkbox para que refleje el estado
            $("#switchEstado").prop("checked", estado === "Inactivo");
         }
        
         // // 4. Por defecto, mostramos solo los Activos al cargar la página
         filtrarEstado("Activo");
        
         // 5. Escuchamos el cambio del switch
         $("#switchEstado").on("change", function () {
             filtrarEstado(this.checked ? "Inactivo" : "Activo");
         });

      });

    </script>
@stop