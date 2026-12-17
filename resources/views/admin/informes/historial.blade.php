@extends('adminlte::page')

@section('title', 'Super Aula | Historial de Informes')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.misCursos')}}">Mis Cursos</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.alumnos', $designacion->id) }}">Mis Alumnos</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Historial</a></li>
      </ol>
   </nav>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                {{-- TARJETA DEL ALUMNO --}}
                <div class="card shadow-sm border-0 rounded-lg mb-4">
                    <div class="card-body p-4">
                        <h3 class="font-weight-bold mb-3">{{ $matricula->alumno->persona->nombre }} {{ $matricula->alumno->persona->apellido }}</h3>
                        
                        <h6 class="font-weight-bold mb-2">Información del Alumno</h6>
                        <div class="row text-muted">
                            <div class="col-md-4">
                                <b>Curso:</b> {{ $matricula->curso->nombreCurso }} ({{ $designacion->materia->nombreMateria }})
                            </div>
                            <div class="col-md-4">
                                <b>Turno:</b> {{ $designacion->turno }}
                            </div>
                            <div class="col-md-4">
                                <b>Ciclo Lectivo:</b> {{ $matricula->cohorte->CicloLectivo }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold mb-0">Historial de Informes Pedagógicos</h5>
                        
                        <a href="{{ route('informes.create', ['matricula' => $matricula->id, 'designacion' => $designacion->id]) }}" 
                           class="btn btn-success font-weight-bold px-3">
                            <i class="fas fa-plus mr-1"></i> Nuevo Informe
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="bg-light">
                                <tr>
                                    <th>Período</th>
                                    <th>Fecha</th>
                                    <th>Progreso General</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($informes as $informe)
                                    <tr>
                                        <td class="align-middle font-weight-bold">
                                            {{-- {{ \Carbon\Carbon::parse($informe->periodo)->translatedFormat('F Y') }} --}}
                                            @if($informe->periodo == '1')
                                                1° Trimestre (Marzo - Mayo)
                                            @elseif($informe->periodo == '2')
                                                2° Trimestre (Junio - Agosto)
                                            @elseif($informe->periodo == '3')
                                                3° Trimestre (Septiembre - Diciembre)
                                            @endif
                                        </td>
                                        
                                        <td class="align-middle text-muted">
                                            {{ \Carbon\Carbon::parse($informe->created_at)->format('d / m / Y') }}
                                        </td>
                                        
                                        <td class="align-middle">
                                            @php
                                                $estado = $informe->estadoProgreso;
                                                $color = 'border-secondary text-secondary';
                                                $texto = str_replace('_', ' ', $estado);

                                                if($estado == 'en_desarrollo') $color = 'bg-warning border-warning text-warning';
                                                if($estado == 'progreso_favorable') $color = 'bg-success border-success text-success';
                                                if($estado == 'requiere_acompanamiento') $color = 'bg-danger border-danger text-danger';
                                            @endphp
                                            
                                            <span class="badge border {{ $color }} px-2 py-1" style="font-size: 0.8rem; text-transform: capitalize;">
                                                {{ $texto }}
                                            </span>
                                        </td>

                                        <td class="align-middle">
                                            <a href="{{ route('informes.show', $informe->id) }}" class="btn btn-sm btn-default border-dark px-3">
                                                <i class="fas fa-eye mr-1"></i> Ver Informe
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            No hay informes registrados para este alumno en esta materia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Botón Volver --}}
                <div class="card-footer">
                    <a href="{{ route('informes.alumnos', $designacion->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> 
                        Volver a la lista de alumnos
                    </a>
                </div>
                {{-- <div class="card-footer" style="margin-bottom: 0px;">
                    <a href=" {{ url('/admin/misCursos') }} " class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver
                    </a>
                </div> --}}
            </div>
        </div>
    </div>

@stop

@section('css')

@stop

@section('js')

@stop