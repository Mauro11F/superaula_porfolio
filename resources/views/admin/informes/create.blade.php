@extends('adminlte::page')

@section('title', 'Super Aula | Crear Informe')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item" aria-current="page"><a href="{{ route('informes.misCursos')}}">Mis Cursos</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Mis Alumnos</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
               
               <div class="card-header">
                  <h3 class="card-title">Informe pedagógico</h3>
               </div>

               <form action="{{ route('informes.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  {{-- Campos ocultos para saber a quién pertenece el informe --}}
                  <input type="hidden" name="fkMatricula" value="{{ $matricula->id }}">
                  <input type="hidden" name="fkDesignacion" value="{{ $designacion->id }}">

                  <div class="card-body">
                     
                     {{-- CABECERA DEL INFORME --}}
                     <h6 class="text-muted font-weight-bold mb-3">INFORMACIÓN GENERAL</h6>
                     <div class="row border-bottom pb-3 mb-4">
                        <div class="col-md-6">
                           <p class="mb-1"><b>Alumno:</b> <br> {{ $matricula->alumno->persona->nombre }} {{ $matricula->alumno->persona->apellido }}</p>
                           <p class="mb-1"><b>Área / Taller:</b> <br> {{ $designacion->curso->nombreCurso }} de {{ $designacion->materia->nombreMateria }}</p>
                        </div>
                        <div class="col-md-6">
                           <p class="mb-1"><b>Maestro:</b> <br> {{ $designacion->personal->persona->nombre }} {{ $designacion->personal->persona->apellido }}</p>
                           <div class="row">
                              <div class="col-6">
                                 <b>Período:</b>
                                 <select name="periodo" class="form-control form-control-sm mt-1" required>
                                    <option value="" >Selecione una opcion...</option>
                                    <option value="1" {{ $trimestreActual == '1' ? 'selected' : '' }}>1° Trimestre (Marzo - Mayo)</option>
                                    <option value="2" {{ $trimestreActual == '2' ? 'selected' : '' }}>2° Trimestre (Junio - Agosto)</option>
                                    <option value="3" {{ $trimestreActual == '3' ? 'selected' : '' }}>3° Trimestre (Septiembre - Diciembre)</option>
                                 </select>
                                 {{-- <input type="date" name="periodo" class="form-control form-control-sm mt-1" value="{{ date('Y-m-d') }}" required> --}}
                              </div>
                              @error('periodo')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror

                              <div class="col-6">
                                 <b>Estado Progreso:</b>
                                 <select name="estadoProgreso" class="form-control form-control-sm mt-1" required>
                                    <option value="" {{ old('estadoProgreso') == '' ? 'selected' : '' }}>Selecione una opcion...</option>
                                    <option value="en_desarrollo" {{ old('estadoProgreso') == 'en_desarrollo' ? 'selected' : '' }}>En Desarrollo</option>
                                    <option value="progreso_favorable" {{ old('estadoProgreso') == 'progreso_favorable' ? 'selected' : '' }}>Progreso Favorable</option>
                                    <option value="requiere_acompanamiento" {{ old('estadoProgreso') == 'requiere_acompanamiento' ? 'selected' : '' }}>Requiere Acompañamiento</option>
                                 </select>
                              </div>
                              @error('estadoProgreso')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror
                           </div>
                        </div>
                     </div>

                     {{-- CAMPOS DE TEXTO --}}
                     <div class="form-group bg-light p-3 rounded">
                           <label>1. Situación actual del alumno</label>
                           <small class="d-block text-muted mb-2">Describa el estado actual del alumno, sus capacidades, habilidades, necesidades y características relevantes para el trabajo pedagógico.</small>
                           <textarea name="situacionActual" class="form-control" rows="3" placeholder="Escriba aquí..." required>{{ old('situacionActual') }}</textarea>
                           @error('situacionActual')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                     </div>

                     <div class="form-group bg-light p-3 rounded">
                        <label>2. Objetivos pedagógicos propuestos</label>
                        <small class="d-block text-muted mb-2">Describa qué aspectos, habilidades o conocimientos se propone trabajar con el alumno.</small>
                        <textarea name="objetivos" class="form-control" rows="3" placeholder="Escriba aquí..." required>{{ old('objetivos') }}</textarea>
                        @error('objetivos')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group bg-light p-3 rounded">
                        <label>3. Estrategias y actividades de trabajo</label>
                        <small class="d-block text-muted mb-2">Detalle las actividades, recursos, materiales y estrategias que se utilizarán para acompañar el aprendizaje.</small>
                        <textarea name="estrategias" class="form-control" rows="3" placeholder="Escriba aquí..." required>{{ old('estrategias') }}</textarea>
                        @error('estrategias')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group bg-light p-3 rounded">
                        <label>4. Avances y dificultades observadas</label>
                        <small class="d-block text-muted mb-2">Registre los avances alcanzados, las dificultades encontradas y los aspectos que requieren mayor acompañamiento.</small>
                        <textarea name="avancesYdificultades" class="form-control" rows="3" placeholder="Escriba aquí..." required>{{ old('avancesYdificultades') }}</textarea>
                        @error('avancesYdificultades')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group bg-light p-3 rounded">
                           <label>5. Próximos pasos</label>
                           <small class="d-block text-muted mb-2">Indique qué aspectos se continuarán trabajando, qué objetivos se retomarán y qué nuevas propuestas se consideran necesarias.</small>
                           <textarea name="proximosPasos" class="form-control" rows="3" placeholder="Escriba aquí..." required>{{ old('proximosPasos') }}</textarea>
                           @error('proximosPasos')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                     </div>

                     {{-- ARCHIVOS ADJUNTOS --}}
                     <h6 class="text-muted font-weight-bold mt-4 mb-3">Archivos adjuntos</h6>
                     <div class="form-group border p-4 text-center rounded bg-light">
                           <i class="fas fa-paperclip fa-2x text-muted mb-2"></i>
                           <p class="mb-2 text-muted">Documentos, fotografías u otros archivos relacionados.</p>
                           <input type="file" name="archivo" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png" style="max-width: 300px; margin: 0 auto;">
                           @error('archivo')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                     </div>

                  </div>
                  <div class="card-footer" style="margin-bottom: 0px;">
                     <a href=" {{ url()->previous() }} " class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancelar
                     </a>

                     <button type="submit" class="btn btn-primary float-right">Guardar Informe</button>
                  </div>
               </form>
         </div>
      </div>
   </div>

@stop

@section('css')

@stop

@section('js')

@stop