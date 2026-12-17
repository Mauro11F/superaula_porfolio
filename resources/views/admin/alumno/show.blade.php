@extends('adminlte::page')

@section('title', 'Super Aula | Alumno Creado')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos') }} ">Alumnos</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos/create') }} ">Crear Alumno - Tutor</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Datos del Alumno</a></li>
      </ol>
   </nav>
@stop

@section('content')

   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-info">
            <div class="card-body">
               <div class="row">
                  <div class="col-md-12">
                     <div class="d-flex justify-content-between">
                        {{-- Paso 1 --}}
                        <div class="text-center" style="flex: 1;">
                           <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 45px; height: 45px;">
                                 <i class="fas fa-user-graduate"></i>
                           </div>
                           <div class="mt-2 font-weight-bold text-primary">Alumno</div>
                           <small class="text-muted">Paso 1 de 3</small>
                        </div>

                        <div class="align-self-center"
                           style="flex: 1; height: 2px; background: linear-gradient(90deg, #007bff 100%, #dee2e6 0%);">
                        </div>

                        {{-- Paso 2 --}}
                        <div class="text-center" style="flex: 1;">
                           <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 45px; height: 45px;">
                                 <i class="fas fa-user-friends"></i>
                           </div>
                           <div class="mt-2 font-weight-bold text-primary">Tutores</div>
                           <small class="text-muted">Paso 2 de 3</small>
                        </div>

                        <div class="align-self-center"
                           style="flex: 1; height: 2px; background: linear-gradient(90deg, #007bff 100%, #dee2e6 0%);">
                        </div>

                        {{-- Paso 3 --}}
                        <div class="text-center" style="flex: 1;">
                           <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 45px; height: 45px;">
                                 <i class="fas fa-check"></i>
                           </div>
                           <div class="mt-2 font-weight-bold text-primary">Validacion</div>
                           <small class="text-muted">Paso 3 de 3</small>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="card-body">
                  {{-- Datos del Alumno --}}
                  <div class="row">
                     <div class="col-md-4">
                        <div class="row">
                           <div class="col-md-12">
                              <div class="form-group">
                                    <label for="Imagen">Foto</b>
                                    </label>
                                    <div class="row" style="justify-content: space-evenly">
                                       <img src="{{ Storage::url($datosAlumno->persona->foto) }}" alt="Foto del Alumno"
                                          style="max-width: 100%; max-height: 150px; object-fit: cover;">
                                    </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-8">
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">Nombre</label>
                                    <p>{{ $datosAlumno->persona->nombre . " " . $datosAlumno->persona->apellido }}</p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">Fecha de nacimiento</label>
                                    <p>{{ $datosAlumno->persona->fechaNacimiento }}</p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">Grupo Sanguineo</label>
                                    <p>{{ $datosAlumno->grupoSanguineo }}</p>
                              </div>
                           </div>
                        </div>
                        <hr>
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">DNI: </label>
                                    <p>{{ $datosAlumno->persona->dni }}</p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">Genero: </label>
                                    <p>{{ ucwords($datosAlumno->persona->genero) }}</p>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                    <label for="">Fecha Alta: </label>
                                    <p>
                                       <span class="bg-primary p-1">{{ \Carbon\Carbon::parse($datosAlumno->persona->fechaAlta)->format('d-m-Y') }}</span>
                                       {{-- <span class="bg-primary p-1">{{ $datosAlumno->persona->fechaAlta->format('d-M-Y') }}</span> --}}
                                    </p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <hr>
                  {{-- Tutores del Alumno --}}
                  <div class="card">
                     <div class="card-header">
                        <h5 class="card-title"> Tutores asignados:</h5>
                     </div>
                     <div class="card-body" style="display: block;">
                        <table id="" class="table table-striped table-sm nowrap">
                           <thead>
                                 <tr>
                                    <th>#</th>
                                    <th>Foto</th>
                                    <th>Nombre completo</th>
                                    <th>Tipo tutor</th>
                                    <th>DNI</th>
                                    <th>Telefono</th>
                                    <th>Correo</th>
                                    <th>Direccion</th>
                                 </tr>
                           </thead>
                           <tbody>
                              @forelse ($datosAlumno->tutores as $tutor)
                                 <tr>
                                    <td class="align-middle"> {{ $loop->iteration}} </td>
                                    <td> 
                                       <img src="{{ Storage::url($tutor->persona->foto ?? 'Img' ) }}" class="rounded" style="width: 50px; height: 50px;" alt="">   
                                    </td>
                                    <td class="align-middle"> {{ $tutor->persona->nombre }} {{ $tutor->persona->apellido }} </td>
                                    <td class="align-middle"> {{ $tutor->tipoTutor}} </td>
                                    <td class="align-middle"> {{ $tutor->persona->dni }} </td>
                                    <td class="align-middle"> {{ $tutor->telefono }} </td>
                                    <td class="align-middle"> {{ $tutor->email }} </td>
                                    <td class="align-middle text-truncate" style="max-width: 150px;" title="{{ $tutor->direccion }}">
                                       {{ $tutor->direccion }}
                                    </td>
                                 </tr>
                              @empty
                              <tr>
                                 <td class="text-center" colspan = "8">
                                    <h4 class="text-muted"> Este alumno no tiene tutores asignados.</h4>
                                 </td>
                              </tr>
                              @endforelse

                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               <hr>
               <div class="form-group" style="margin-bottom: 0px;">
                  <a href=" {{ url('/admin/alumnos') }} " class="btn btn-primary">
                     <i class="fas fa-house-user mr-2"></i>
                     Inicio
                  </a>

                  <a href=" {{ url('/admin/alumnos/create') }} " class="btn btn-success float-right">
                     Añadir más Alumnos
                     <i class="fas fa-user-plus ml-2"></i>
                  </a>
                  {{-- <button type="submit" class="btn btn-success float-right">
                        Finalizar
                        <i class="fas fa-arrow-right ml-2"></i>
                  </button> --}}
               </div>
            </div>
         </div>
      </div>
   </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')

@stop
