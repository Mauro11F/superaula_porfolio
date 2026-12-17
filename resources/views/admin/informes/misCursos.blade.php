@extends('adminlte::page')

@section('title', 'Super Aula | Mis Cursos')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/home') }} ">Inicio</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Mis cursos Designados</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
            <div class="card-header">
               <h2 class="">Mis Cursos</h2>

               <p>Cursos y Materias designadas</p>
               <!-- /.card-tools -->
            </div>
            <div class="card-body">
               @foreach ($designaciones as $designacion)
                  @php
                      $esTaller = Str::contains(strtolower($designacion->curso->nombreCurso), 'taller');

                     //  colores para el cuadrado del curso
                     $colorCurso = $esTaller ? '#d4b5a8' : '#7b61ff';
                     $textoCurso = $esTaller ? 'text-dark' : 'text-white';

                  @endphp
                  <div class="d-flex align-items-center p-3 mb-3 border rounded shadow-sm">
                     {{-- Cuadrado de la izquierda (Curso) --}}
                     <div class="d-flex justify-content-center align-items-center rounded mr-3 {{$textoCurso}} font-weight-bold" 
                        style="width: 60px; height: 60px; background-color: {{$colorCurso}}; font-size: 1.2rem;">
                        {{ $designacion->curso->nombreCurso }}
                     </div>
                     <div class="flex-grow-1">
                        <h5 class="mb-0 font-weight-bold text-dark">{{ $designacion->materia->nombreMateria }}</h5>
                        <small class="text-muted mr-2">Turno: {{ $designacion->turno }}</small>
                        <small class="text-muted">Ciclo Lectivo: {{ $designacion->cohorte->CicloLectivo }}</small>
                     </div>
                     <div>
                        <a href="{{ route('informes.alumnos', $designacion->id) }}" class="btn btn-sm" style="background-color: #90e0c4; border: 1px solid #5bc0a6; color: #000; font-weight: 500;">
                           Ingresar <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                     </div>
                  </div>
               @endforeach
            </div>
            
         </div>
         <!-- /.card -->
      </div>
   </div>
@stop

@section('css')

@stop

@section('js')
   
@stop