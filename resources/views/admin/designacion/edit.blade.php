@extends('adminlte::page')

@section('title', 'Super Aula | Editar Designacion')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/designacion') }} ">Designaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Editar de Designación</a></li>
        </ol>
    </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
               <div class="card-header">
                  {{--bloque con datos del maestro seleccionado o a seleccionar--}}
                  @if (isset($designaciones))
                     <div class="d-flex align-items-center justify-content-between w-100">
                        <div>
                           <div class="d-flex align-items-center">
                                <img src="{{ Storage::url($designaciones->personal->persona->foto) }}"
                                    alt=""
                                    class="rounded-circle mr-2"
                                    style="width: 108px; height: 108px; object-fit: cover;">

                                 <h3 class="mb-1">
                                    {{ $designaciones->personal->persona->nombre }}
                                    {{ $designaciones->personal->persona->apellido }}
                                 </h3>
                           </div>
                           <div class="d-flex flex-wrap align-items-center text-muted">
                              <span>
                                 <i class="fas fa-id-card mr-1"></i>
                                 {{ $designaciones->personal->persona->dni }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $designaciones->personal->email }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $designaciones->personal->telefono }}
                              </span>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>{{--fin--}}
               <div class="card-body">
                  <form action="{{ route('designaciones.update', ['id' => $designaciones->id]) }}" method="POST" enctype="multipart/form-data">
                     {{-- Agregar enctype para manejar archivos --}}
                    @csrf
                    @method('PUT')

                     <div class="row">
                           <div class="col-md-9">
                              <div class="row">
                                 <div class="col-md-4">
                                       <div class="form-group">
                                          @if (isset($designaciones))
                                             <input type="hidden" name="fkPersonal" value="{{ $designaciones->personal->id }}">
                                          @endif
                                          <label for="">Ciclo Lectivo <b class="text-danger">(*)</b> </label>
                                          <div class="input-group mb-3">
                                             <div class="input-group-prepend">
                                                   <span class="input-group-text">
                                                      <i class="fas fa-keyboard"></i>
                                                   </span>
                                             </div>
                                             <select class="form-control" name="fkCohorte" required>
                                                {{-- <option value="{{ $designaciones->fkCohorte }}"> {{ $designaciones->cohorte->CicloLectivo }}</option> --}}
                                                @foreach ($cohortes as $cohorte)
                                                   <option value="{{ $cohorte->id }}"
                                                      {{ old('fkCohorte', $designaciones->fkCohorte) == $cohorte->id ? 'selected' : '' }}>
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
                                                {{-- <option value="{{ $designaciones->fkCurso }}"> {{ $designaciones->curso->nombreCurso }}</option> --}}
                                                @foreach ($cursos as $curso)
                                                   <option value="{{ $curso->id }}"
                                                      {{ old('fkCurso', $designaciones->fkCurso) == $curso->id ? 'selected' : '' }}>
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
                                                {{-- <option value="{{ $designaciones->fkMateria }}"> {{ $designaciones->materia->nombreMateria }}</option> --}}
                                                @foreach ($materias as $materia)
                                                <option value="{{ $materia->id }}"
                                                   {{ old('fkMateria', $designaciones->fkMateria) == $materia->id ? 'selected' : '' }}>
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
                                                {{-- <option value="{{ $designaciones->turno }}"> {{ $designaciones->turno }}</option> --}}
                                                <option value="Mañana"
                                                   {{ old('turno', $designaciones->turno) == 'Mañana' ? 'selected' : '' }}>
                                                   Mañana
                                                </option>
                                                <option value="Tarde"
                                                   {{ old('turno', $designaciones->turno) == 'Tarde' ? 'selected' : '' }}>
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
                           <a href=" {{ route('designaciones.show', ['id' => $designaciones->id]) }} " class="btn btn-secondary">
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
