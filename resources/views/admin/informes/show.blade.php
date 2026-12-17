@extends('adminlte::page')

@section('title', 'Super Aula | Informe')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.misCursos')}}">Mis Cursos</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.alumnos', $informe->fkDesignacion) }}">Mis Alumnos</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.historial', ['designacion' => $informe->fkDesignacion, 'matricula' => $informe->fkMatricula]) }}">Historial</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>informe</a></li>
      </ol>
   </nav>
@stop

@section('content')
    <div class="row" id="contenido-a-imprimir">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                
                <div class="card-header">
                    <h3 class="card-title">Informe pedagógico</h3>
                </div>

                <div class="card-body">
                    
                    {{-- CABECERA DEL INFORME (Igual al create pero con datos) --}}
                    <h6 class="text-muted font-weight-bold mb-3">INFORMACIÓN GENERAL</h6>
                    <div class="row border-bottom pb-3 mb-4">
                        <div class="col-md-6">
                            <p class="mb-1"><b>Alumno:</b> <br> 
                                {{ $informe->matricula->alumno->persona->nombre }} {{ $informe->matricula->alumno->persona->apellido }}
                            </p>
                            <p class="mb-1"><b>Área / Taller:</b> <br> 
                                {{ $informe->designacion->curso->nombreCurso }} de {{ $informe->designacion->materia->nombreMateria }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><b>Maestro:</b> <br> 
                                {{ $informe->designacion->personal->persona->nombre }} {{ $informe->designacion->personal->persona->apellido }}
                            </p>
                            <div class="row">
                                <div class="col-6">
                                    <p class="mb-1"><b>Período:</b> <br>
                                        @if($informe->periodo == '1')
                                            1° Trimestre (Marzo - Mayo)
                                        @elseif($informe->periodo == '2')
                                            2° Trimestre (Junio - Agosto)
                                        @elseif($informe->periodo == '3')
                                            3° Trimestre (Septiembre - Diciembre)
                                        @endif
                                        {{-- {{ \Carbon\Carbon::parse($informe->periodo)->translatedFormat('F Y') }} --}}
                                    </p>
                                </div>
                                <div class="col-6">
                                    <p class="mb-1"><b>Estado Progreso:</b> <br>
                                        {{-- Mostramos el badge con color --}}
                                        @php
                                            $estado = $informe->estadoProgreso;
                                            $color = 'border-secondary text-secondary';
                                            $texto = str_replace('_', ' ', $estado);

                                            if($estado == 'en_desarrollo') $color = 'bg-warning border-warning text-warning';
                                            if($estado == 'progreso_favorable') $color = 'bg-success border-success text-success';
                                            if($estado == 'requiere_acompanamiento') $color = 'bg-danger border-danger text-danger';
                                        @endphp
                                        <span class="badge border {{ $color }} px-3 py-2 mt-1" style="font-size: 0.8rem; text-transform: capitalize;">
                                            {{ $texto }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CAMPOS DE TEXTO (Ahora son párrafos, no inputs) --}}
                    <div class="form-group bg-light p-3 rounded">
                        <label class="font-weight-bold">1. Situación actual del alumno</label>
                        <div class="mt-2 text-justify">
                            {!! nl2br(e($informe->situacionActual)) !!}
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded">
                        <label class="font-weight-bold">2. Objetivos pedagógicos propuestos</label>
                        <div class="mt-2 text-justify">
                            {!! nl2br(e($informe->objetivos)) !!}
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded">
                        <label class="font-weight-bold">3. Estrategias y actividades de trabajo</label>
                        <div class="mt-2 text-justify">
                            {!! nl2br(e($informe->estrategias)) !!}
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded">
                        <label class="font-weight-bold">4. Avances y dificultades observadas</label>
                        <div class="mt-2 text-justify">
                            {!! nl2br(e($informe->avancesYdificultades)) !!}
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded">
                        <label class="font-weight-bold">5. Próximos pasos</label>
                        <div class="mt-2 text-justify">
                            {!! nl2br(e($informe->proximosPasos)) !!}
                        </div>
                    </div>

                    {{-- ARCHIVOS ADJUNTOS --}}
                    <div class="" id="archivos_adjuntos">
                        <h6 class="text-muted font-weight-bold mt-4 mb-3">Archivos adjuntos</h6>
                        <div class="form-group border p-4 text-center rounded bg-light">
                            @if($informe->archivo)
                                <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                                <p class="mb-2 text-dark">Documento adjunto al informe.</p>
                                {{-- Botón para descargar o ver el archivo --}}
                                <a href="{{ Storage::url($informe->archivo) }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="fas fa-download mr-2"></i> Ver / Descargar Archivo
                                </a>
                            @else
                                <i class="fas fa-paperclip fa-2x text-muted mb-2"></i>
                                <p class="mb-0 text-muted">Este informe no tiene archivos adjuntos.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-footer" style="margin-bottom: 0px;">
                    @role('Directora|Secretaria|Coordinadora')
                    <a href="{{ route('informes.alumno.historial', $informe->matricula->alumno->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver al Alumno
                    </a>
                    @endrole
                    @role('Maestro')
                    {{-- Botón Volver al historial --}}
                    <a href="{{ route('informes.historial', ['matricula' => $informe->matricula->id, 'designacion' => $informe->designacion->id]) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver al Historial
                    </a>
                    @endrole

                    {{-- Opcional: Botón para imprimir --}}
                    <button onclick="window.print()" class="btn btn-primary float-right">
                        <i class="fas fa-print mr-2"></i> Imprimir Informe
                    </button>
                </div>
                
            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #contenido-a-imprimir, #contenido-a-imprimir * {
                visibility: visible;
            }
            #contenido-a-imprimir {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            /* Ocultamos los botones y el header/footer del modal al imprimir */
            .card-footer, .btn {
                display: none !important;
            }
            #archivos_adjuntos{
                display: none !important;
            }
        }
    </style>
@stop

@section('js')

@stop