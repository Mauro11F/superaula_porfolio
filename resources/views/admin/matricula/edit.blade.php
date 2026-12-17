@extends('adminlte::page')

@section('title', 'Super Aula | Editar Matricula')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/matricula') }} ">Matricula</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Editar Matricula</a></li>
        </ol>
    </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
               <div class="card-header">
                  {{--bloque con datos del maestro seleccionado o a seleccionar--}}
                  @if (isset($matricula))
                     <div class="d-flex align-items-center justify-content-between w-100">
                        <div>
                           <div class="d-flex align-items-center">
                                <img src="{{ Storage::url($matricula->alumno->persona->foto) }}"
                                    alt=""
                                    class="rounded-circle mr-2"
                                    style="width: 108px; height: 108px; object-fit: cover;">

                                 <h3 class="mb-1">
                                    {{ $matricula->alumno->persona->nombre }}
                                    {{ $matricula->alumno->persona->apellido }}
                                 </h3>
                           </div>
                           <div class="d-flex flex-wrap align-items-center text-muted">
                              <span>
                                 <i class="fas fa-id-card mr-1"></i>
                                 {{ $matricula->alumno->persona->dni }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $matricula->alumno->grupoSanguineo }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $matricula->alumno->persona->fechaNacimiento }}
                              </span>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>{{--fin--}}
               <div class="card-body">
                  <form action="{{ route('matricula.update', ['id' => $matricula->id]) }}" method="POST" enctype="multipart/form-data">
                     {{-- Agregar enctype para manejar archivos --}}
                    @csrf
                    @method('PUT')

                     <div class="row">
                           <div class="col-md-9">
                              <div class="row">
                                 <div class="col-md-4">
                                       <div class="form-group">
                                          @if (isset($matricula))
                                             <input type="hidden" name="fkAlumno" value="{{ $matricula->alumno->id }}">
                                          @endif
                                          <label for="">Ciclo Lectivo <b class="text-danger">(*)</b> </label>
                                          <div class="input-group mb-3">
                                             <div class="input-group-prepend">
                                                   <span class="input-group-text">
                                                      <i class="fas fa-keyboard"></i>
                                                   </span>
                                             </div>
                                             <select class="form-control" name="fkCohorte" required>
                                                {{-- <option value="{{ $matricula->fkCohorte }}"> {{ $matricula->cohorte->CicloLectivo }}</option> --}}
                                                @foreach ($cohortes as $cohorte)
                                                   <option value="{{ $cohorte->id }}"
                                                      {{ old('fkCohorte', $matricula->fkCohorte) == $cohorte->id ? 'selected' : '' }}>
                                                      {{ $cohorte->CicloLectivo }}
                                                   </option>
                                                @endforeach
                                             </select>
                                             
                                          </div>
                                          {{-- @error('nombre')
                                             <small class="text-danger">{{ $message }}</small>
                                          @enderror --}}
                                       </div>
                                 </div>
                                 <div class="col-md-4">
                                       <div class="form-group">
                                          <label for="">Curso <b class="text-danger">(*)</b> </label>
                                          <div class="input-group mb-3">
                                             <select class="form-control select2Curso" name="fkCurso" required>
                                                {{-- <option value="{{ $matricula->fkCurso }}"> {{ $matricula->curso->nombreCurso }}</option> --}}
                                                @foreach ($cursos as $curso)
                                                   <option value="{{ $curso->id }}"
                                                      {{ old('fkCurso', $matricula->fkCurso) == $curso->id ? 'selected' : '' }}>
                                                      {{ $curso->nombreCurso }}
                                                   </option>
                                                @endforeach
                                             </select>
                                             {{-- <div class="input-group-prepend">
                                                   <span class="input-group-text">
                                                      <i class="fas fa-keyboard"></i>
                                                   </span>
                                             </div> --}}
                                          </div>
                                          {{-- @error('apellido')
                                             <small class="text-danger">{{ $message }}</small>
                                          @enderror --}}
                                       </div>
                                 </div>
                                 <div class="col-md-4">
                                       <div class="form-group">
                                          <label for="">Materia <b class="text-danger">(*)</b> </label>
                                          <div class="input-group mb-3">
                                             <select class="form-control select2Materia" name="fkMateria" required>                                                
                                                {{-- <option value="{{ $matricula->fkMateria }}"> {{ $matricula->materia->nombreMateria }}</option> --}}
                                                @foreach ($materias as $materia)
                                                   <option value="{{ $materia->id }}"
                                                      {{ old('fkMateria', $matricula->fkMateria) == $materia->id ? 'selected' : '' }}>
                                                      {{ $materia->nombreMateria }}
                                                   </option>
                                                @endforeach
                                             </select>
                                          </div>
                                          {{-- @error('dni')
                                             <small class="text-danger">{{ $message }}</small>
                                          @enderror --}}
                                       </div>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-md-4">
                                       <div class="form-group">
                                          <label for="">Turno <b class="text-danger">(*)</b> </label>
                                          <div class="input-group mb-3">
                                             <div class="input-group-prepend">
                                                   <span class="input-group-text">
                                                      <i class="fas fa-phone"></i>
                                                   </span>
                                             </div>
                                             <select class="form-control" name="turno" required>                                                
                                                {{-- <option value="{{ $matricula->turno }}"> {{ $matricula->turno }}</option> --}}
                                                   <option value="Mañana"
                                                      {{ old('turno', $matricula->turno) == 'Mañana' ? 'selected' : '' }}>
                                                      Mañana
                                                   </option>
                                                   <option value="Tarde"
                                                      {{ old('turno', $matricula->turno) == 'Tarde' ? 'selected' : '' }}>
                                                      Tarde
                                                   </option>
                                             </select>
                                          </div>
                                          {{-- @error('telefono')
                                             <small class="text-danger">{{ $message }}</small>
                                          @enderror --}}
                                       </div>
                                 </div>
                                 
                                 </div>
                              </div>
                           </div>
                     </div>
                     <hr>
                     <div class="card-footer" style="margin-bottom: 0px;">
                           <a href=" {{ route('matricula.show', ['id' => $matricula->id]) }} " class="btn btn-secondary">
                              <i class="fas fa-arrow-left mr-2"></i>
                              Volver
                           </a>

                           <button type="submit" class="btn btn-primary float-right">Guardar Cambios</button>
                     </div>
                  </form>
               </div>
         </div>
      </div>
   </div>
@stop

@section('css')
   <style>
      .select2-container .select2-selection--single
      {
         height: 38px !important;
         font-size: 1rem;
      }
   </style>
@stop

@section('js')
   <script>
      $('.select2Curso').select2({});

      $('.select2Materia').select2({});
   </script>
@stop
