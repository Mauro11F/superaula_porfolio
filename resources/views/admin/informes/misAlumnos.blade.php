@extends('adminlte::page')

@section('title', 'Super Aula | Mis Alumnos')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.misCursos')}}">Mis cursos Designados</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Mis Alumnos</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
            {{-- CABECERA CON EL NOMBRE DEL TALLER Y DATOS DEL CICLO --}}
            <div class="card-header d-flex justify-content-between align-items-center">
               <div class="d-flex align-items-center">
                  @php
                     $esTaller = Str::contains(strtolower($designacion->curso->nombreCurso), 'taller');
                     //  colores para el cuadrado del curso
                     $colorCurso = $esTaller ? '#d4b5a8' : '#7b61ff';
                     $textoCurso = $esTaller ? 'text-dark' : 'text-white';

                  @endphp
                  {{-- Cuadrado con la letra T o el nombre del curso --}}
                  <div class="d-flex justify-content-center align-items-center rounded mr-3 font-weight-bold {{ $textoCurso }}" 
                       style="width: 60px; height: 60px; background-color: {{ $colorCurso }}; font-size: 1.2rem;">
                       {{$designacion->curso->nombreCurso}}
                  </div>
                  <div>
                     <h4 class="mb-0 font-weight-bold">- {{$designacion->materia->nombreMateria}}</h4>
                  </div>
               </div>
               <div class="text-right text-muted" style="font-size: 0.9rem;">
                  <div>Turno: <b>{{$designacion->turno}}</b></div>
                  <div>Ciclo Lectivo: <b>{{$designacion->cohorte->CicloLectivo}}</b></div>
               </div>
            </div>

            <div class="card-body">
               {{-- TÍTULO Y BUSCADOR --}}
               <div class="mb-2">
                  <h5 class="font-weight-bold">Informes Pedagógicos</h5>                  
               </div>
               {{-- TABLA DE ALUMNOS --}}
               <div class="tabla-contenedor" style="">
                  <table id="tablaPedagogicos" class="table table-bordered table-hover table-sm nowrap">
                     <thead class="text-center">
                        <tr>
                           <th>Alumno</th>
                           <th>Ultimo Progreso</th>
                           <th>Fecha</th>
                           <th>Acciones</th>
                        </tr>
                     </thead>
                     <tbody style="">
                        @forelse($matriculas as $matricula)
                           <tr>
                              {{-- Columna Alumno --}}
                              <td class="align-middle">
                                 <div class="d-flex align-items-center ml-3">
                                    @if($matricula->alumno->persona->foto)
                                       <img src="{{ Storage::url($matricula->alumno->persona->foto) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                       <i class="fas fa-user-circle fa-2x text-muted mr-3"></i>
                                    @endif
                                    <span class="ml-3">{{ $matricula->alumno->persona->nombre }} {{ $matricula->alumno->persona->apellido }}</span>
                                 </div>
                              </td>

                              {{-- Columna Progreso (Simulado con colores) --}}
                              <td class="align-middle text-center">
                                 @if($matricula->informesPedagogicos->isNotEmpty())
                                    @php
                                       $ultimoInforme = $matricula->informesPedagogicos->first();
                                       $progreso = $ultimoInforme->estadoProgreso;
                                       $texto = str_replace('_', ' ', $progreso);
                                       
                                       if($progreso == 'en_desarrollo') $color = 'bg-warning border-warning text-warning';
                                       if($progreso == 'progreso_favorable') $color = 'bg-success border-success text-success';
                                       if($progreso == 'requiere_acompanamiento') $color = 'bg-danger border-danger text-danger';
                                       // if($progreso == 'Con Dificultades') $color = 'border-info text-info';
                                    @endphp

                                    <span class="badge border {{ $color }} px-2 py-1" style="font-size: 0.8rem; text-transform: capitalize;">
                                       {{ $texto }}
                                    </span>
                                 @else
                                    <span class="badge bg-light border text-muted px-2 py-1" style="font-size: 0.8rem; text-transform: capitalize;">
                                       No evaluado
                                    </span>
                                 @endif
                              </td>
                              <td class="align-middle text-center">
                                 @if($matricula->informesPedagogicos->isNotEmpty())
                                    {{ $matricula->informesPedagogicos->first()->created_at->format('d/m/Y') }}
                                 @else
                                    <span class="text-muted"> - </span>
                                 @endif
                              </td>

                              {{-- Columna Acciones --}}
                              <td class="align-middle text-center">
                                 @if($matricula->informesPedagogicos->isNotEmpty())
                                    {{-- Solo mostramos el boton de Ver si tiene informes --}}
                                    <a href="{{ route('informes.historial', ['designacion' => $designacion->id, 'matricula' => $matricula->id]) }}" class="btn btn-sm btn-default border-dark mr-2">
                                       <i class="fas fa-eye mr-1"></i> Ver Informes
                                    </a>
                                 @endif

                                 {{-- Botón Nuevo Informe (Diseño blanco con letras y borde verde) --}}
                                 <a href=" {{route('informes.create', ['designacion' => $designacion->id, 'matricula' => $matricula->id])}} " class="btn btn-sm bg-white border-success text-success font-weight-bold">
                                    <i class="fas fa-plus mr-1"></i> Nuevo Informe
                                 </a>
                              </td>
                           </tr>
                        @empty
                           <tr>
                              <td colspan="3" class="text-center text-muted">
                                 No hay alumnos matriculados en esta Designacion.
                              </td>
                           </tr>
                        @endforelse
                     </tbody>
                  </table>
               </div>
               
            </div>
            <div class="card-footer" style="margin-bottom: 0px;">
               <a href=" {{ url('/admin/misCursos') }} " class="btn btn-secondary">
                  <i class="fas fa-arrow-left mr-2"></i>
                  Volver
               </a>
            </div>
         </div>
         <!-- /.card -->
      </div>
   </div>
@stop

@section('css')

@stop

@section('js')
   <script>
      $(function () {
         $("#tablaPedagogicos").DataTable({
            "pageLength": 4,
            "scrollY": '250px', // <-- Forzamos una altura de 400px
            "language": {
                  "emptyTable": "No hay informes disponibles",
                  "info": "Mostrando _START_ a _END_ de _TOTAL_ Informes",
                  "infoEmpty": "Mostrando 0 a 0 de 0 Informes",
                  "infoFiltered": "(Filtrado de _MAX_ total Informes)",
                  "lengthMenu": "Mostrar _MENU_ Informes",
                  "loadingRecords": "Cargando...",
                  "processing": "Procesando...",
                  "search": "Buscador:",
                  "searchPlaceholder": "alumno...",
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
            "autoWidth": false,
            "dom": '<"mi-texto-superior">frtip',
         });

         var $filterContainer = $('#tablaPedagogicos_filter');
    
         // Agregamos las clases de Bootstrap para Flexbox
         $filterContainer.addClass('d-flex justify-content-between align-items-center w-100 mb-3');
         
         // Inyectamos el texto a la izquierda del buscador
         $filterContainer.prepend(
            '<div class="texto-informativo text-muted">Registra y consulta los informes de progreso de los alumnos</div>'
         );
         
         // Un pequeño ajuste para que el label del buscador no desplace el diseño
         $filterContainer.find('label').addClass('mb-0 ml-2');

      });
   </script>
@stop