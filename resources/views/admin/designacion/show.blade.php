@extends('adminlte::page')

@section('title', 'Super Aula | Historial de Designaciones')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/designaciones') }} ">Designaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Designaciones de {{ $designacion->personal->persona->nombre }}</a></li>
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
                        <div class="w-100">
                            <div class="d-flex align-items-center w-100">
                                
                                <img src="{{ Storage::url($designacion->personal->persona->foto) }}"
                                    alt=""
                                    class="rounded-circle mr-2"
                                    style="width: 108px; height: 108px; object-fit: cover;">

                                <h3 class="mb-1">
                                    {{ $designacion->personal->persona->nombre }}
                                    {{ $designacion->personal->persona->apellido }}
                                </h3>
                                <a href="{{ route('designaciones.create', ['id' => $designacion->id]) }}" class="btn btn-success btn-sm ml-auto">
                                    <i class="fas fa-plus"></i> Nueva Designacion
                                </a>
                            </div>
                           
                           <div class="d-flex flex-wrap align-items-center text-muted">
                              <span>
                                 <i class="fas fa-id-card mr-1"></i>
                                 {{ $designacion->personal->persona->dni }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $designacion->personal->email }}
                              </span>
                              <span class="mx-2 text-secondary">•</span>
                              <span>
                                 <i class="fas fa-envelope mr-1"></i>
                                 {{ $designacion->personal->telefono }}
                              </span>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>{{--fin--}}
                    <div class="card-body" style="display: block;">
                        <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped table-sm nowrap">
                                <thead>
                                    <tr class="text-nowrap">
                                        <th>#</th>
                                        <th>Maestro/a</th>
                                        <th>Curso</th>
                                        <th>Materia</th>
                                        <th>Ciclo Lectivo</th>
                                        <th>Turno</th>
                                        <th>Estado</th>
                                        <th>Fecha de Designacion</th>                           
                                        <th>Fecha de ultima modificacion</th>
                                        <th>Fecha de baja</th>
                                        <th>Usuario ejecutor</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                            <!--inicio activos-->
                                <tbody id="activos">
                                    @foreach ($designaciones as $item)
                                        <tr class="text-nowrap">
                                        <td> {{ $loop->iteration}} </td>
                                        <td class="text-nowrap"> 
                                            {{$item->personal->persona->nombre}} {{$item->personal->persona->apellido}}  
                                        </td>
                                        <td> {{ $item->curso->nombreCurso }} </td>
                                        <td> {{ $item->materia->nombreMateria}} </td>
                                        <td> {{ $item->cohorte->CicloLectivo }} </td>
                                        <td> {{ $item->turno }} </td>
                                        <td>
                                            @if ($item->deleted_at==null && $item->personal->persona->estado == 'activo' )
                                                <span class="badge badge-success">Activo</span>
                                            @else
                                                <span class="badge badge-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td> {{ $item->created_at->format('d/m/Y') }} </td>
                                        <td> {{ $item->updated_at->format('d/m/Y') }} </td>
                                        <td> {{ $item->deleted_at? $item->deleted_at->format('d/m/Y'): '-' }} </td>
                                        <td> {{ $item->nombreAdmin }} </td>
                                        <td>
                                            @if ($item->deleted_at==null && $item->personal->persona->estado == 'activo')                                            
                                                <a href="{{ route('designaciones.edit', ['id' => $item->id]) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <form action="{{ route('designaciones.destroy', ['id' => $item->id]) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm btn-delete-designacion" data-nombre="{{ ucwords($item->curso->nombreCurso) }} {{ ucwords($item->materia->nombreMateria) }} del {{ ucwords($item->cohorte->CicloLectivo) }}">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        </tr>
                                    @endforeach
                                </tbody><!--Fin-->                            
                            </table>
                        </div>
                    </div>
                        <!-- /.card-body -->
                     <hr>
                     <div class="card-footer" style="margin-bottom: 0px;">
                           <a href=" {{ route('designaciones.index') }} " class="btn btn-secondary">
                              <i class="fas fa-arrow-left mr-2"></i>
                              Volver
                           </a>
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
    <script>
        // modal eliminar designacion
        $(function() {
            $(document).on('click', '.btn-delete-designacion', function(e) {
                e.preventDefault(); // Evita que el formulario se envíe inmediatamente
                var form = $(this).closest('form'); // Obtiene el formulario más cercano al botón

                let nombreCompleto = $(this).data('nombre');
                // let rol = $(this).data('rol');

                Swal.fire({
                title: '¿Dar de baja?',
                html: '<p class="mb-1">Esta seguro que desea dar de Baja</p> <p>la <strong> Designación: ' + nombreCompleto + ' </strong> ?</p><p class="text-muted">Esta acción no se podrá deshacer.</p>',
                icon: 'warning',
                customClass: {
                    popup: 'text-sm',
                },
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, dar de Baja!',
                cancelButtonText: 'No, cancelar'
                }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Envía el formulario si el usuario confirma
                }
                });
            });
        })
    </script>
@stop
