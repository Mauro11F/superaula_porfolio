@extends('adminlte::page')

@section('title', 'Super Aula | Crear Tutor')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos') }} ">Alumnos</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos/create') }} ">Crear Alumno</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Añadir Tutor</a></li>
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
                                 <div class="mt-2 text-secondary">Tutores</div>
                                 <small class="text-muted">Paso 2 de 3</small>
                              </div>

                              <div class="align-self-center"
                                 style="flex: 1; height: 2px; background: linear-gradient(90deg, #007bff 50%, #dee2e6 50%);">
                              </div>

                              {{-- Paso 3 --}}
                              <div class="text-center" style="flex: 1;">
                                 <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                       style="width: 45px; height: 45px;">
                                       <i class="fas fa-check"></i>
                                 </div>
                                 <div class="mt-2 text-secondary">Validacion</div>
                                 <small class="text-muted">Paso 3 de 3</small>
                              </div>
                           </div>
                     </div>
                  </div>
                  <div class="p-2 border border-info rounded">
                     <div class="row">
                           <div class="col-md-4 text-center">
                              <img src="{{ Storage::url($datosAlumno->persona->foto) }}" class="rounded"
                                 style="width: 75px; height: 75px; object-fit: cover;" >
                           </div>
                           <div class="col-md-8">
                              <div class="row">
                                 <div class="col-md-6">
                                       <p><b>Nombre: </b> {{ $datosAlumno->persona->nombre . " " . $datosAlumno->persona->apellido }} </p>
                                 </div>
                                 <div class="col-md-6">
                                       <p><b>Fecha Nacimiento: </b> {{ $datosAlumno->persona->fechaNacimiento }} </p>
                                 </div>
                              </div>
                              <div class="row">
                                 <div class="col-md-4">
                                       <p><b>Documento: </b> {{ $datosAlumno->persona->dni }} </p>
                                 </div>
                              </div>
                           </div>
                     </div>
                  </div>
                  <hr>
                  {{-- Botones de Modales --}}
                  <div class="row">
                     <div class="form-group">
                           <button type="button" class="btn btn-success mr-2" data-toggle="modal"
                              data-target="#staticBackdrop">
                              <i class="fas fa-plus mr-2"></i>
                              Nuevo Tutor
                           </button>

                           <button type="submit" class="btn btn-primary" data-toggle="modal" data-target="#asignarTutorModal">
                              <i class="fas fa-search-plus mr-2"></i>
                              Buscar y Asignar tutor existente
                           </button>
                     </div>
                  </div>
                  {{-- Tabla de tutroes --}}
                  <div class="row">
                     <div class="col-md-12">
                           <div class="card card-outline card-primary">
                              <div class="card-header">
                                 <h3 class="card-title">Tutores asignados</h3>
                                 <!-- /.card-tools -->
                              </div>
                              <!-- /.card-header -->
                              <div class="card-body" style="display: block;">
                                 <table id="example1" class="table table-bordered table-striped table-sm nowrap">
                                    <thead>
                                       <tr>
                                          <th>#</th>
                                          <th>Foto</th>
                                          <th>Tutor</th>
                                          <th>Parentesco</th>
                                          <th>Estado</th>
                                          <th>DNI</th>
                                          <th>Teléfono</th>
                                          <th>Correo</th>
                                          <th>Acciones</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       {{-- Tutores pertenecientes a este Alumno --}}
                                       @forelse ($datosAlumno->tutores as $tutor)
                                          <tr>
                                             <td class="align-middle"> {{ $loop->iteration}} </td>
                                             <td> 
                                                <img src="{{ Storage::url($tutor->persona->foto ?? 'Img' ) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" alt="">   
                                             </td>
                                             <td class="align-middle"> {{ $tutor->persona->nombre }} {{ $tutor->persona->apellido }} </td>
                                             <td class="align-middle"> {{ $tutor->tipoTutor}} </td>
                                             <td class="align-middle">
                                                @if ($tutor->persona->estado == 'activo')
                                                   <span class="badge badge-success"> Activo </span>
                                                @else
                                                   <span class="badge badge-secondary"> Inactivo </span>
                                                @endif
                                             </td>
                                             <td class="align-middle"> {{ $tutor->persona->dni }} </td>
                                             <td class="align-middle"> {{ $tutor->telefono }} </td>
                                             <td class="align-middle"> {{ $tutor->email }} </td>
                                             <td class="text-center align-middle">
                                                {{-- abrir modal de edicion --}}
                                                <button type="button" class="btn btn-warning btn-sm mr-2 btn-editar-tutor" data-toggle="modal" data-target="#editarTutor"
                                                   data-id="{{ $tutor->id }}"
                                                   data-nombre="{{ $tutor->persona->nombre }}"
                                                   data-apellido="{{ $tutor->persona->apellido }}"
                                                   data-dni="{{ $tutor->persona->dni }}"
                                                   data-genero="{{ $tutor->persona->genero }}"
                                                   data-telefono="{{ $tutor->telefono }}"
                                                   data-tipotutor="{{ $tutor->tipoTutor }}"
                                                   data-direccion="{{ $tutor->direccion }}"
                                                   data-estado="{{ $tutor->persona->estado }}"
                                                   data-correo="{{ $tutor->email }}"
                                                   data-foto="{{ Storage::url($tutor->persona->foto) }}"
                                                   data-nombre-completo="{{ $tutor->persona->nombre }} {{ $tutor->persona->apellido }}">
                                                   <i class="fas fa-pencil-alt mr-2"></i>
                                                   Editar
                                                </button>
                                                <form action="{{ route('tutor.destroy', ['idTutor' => $tutor->id, 'idAlumno' => $datosAlumno->id]) }}" method="POST" style="display: inline;">
                                                   @csrf
                                                   @method('DELETE')
                                                   <button type="submit" class="btn btn-danger btn-sm btn-delete-tutor"
                                                      data-nombre="{{ $tutor->persona->nombre }} {{ $tutor->persona->apellido }}">
                                                      <i class="far fa-trash-alt"></i>
                                                      Desvincular
                                                   </button>
                                                </form>
                                             </td>
                                          </tr>
                                       @empty
                                       <tr>
                                          <td class="text-center" colspan = "9">
                                             <h4 class="text-muted"> Este alumno no tiene tutores asignados.</h4>
                                          </td>
                                       </tr>
                                       @endforelse
                                    </tbody>
                                 </table>
                              </div>
                              <!-- /.card-body -->
                           </div>
                           <!-- /.card -->
                     </div>
                  </div>
                  <hr>
                  <div class="form-group" style="margin-bottom: 0px;">
                     <a href=" {{ url('/admin/alumnos') }} " class="btn btn-secondary">
                           <i class="fas fa-arrow-left mr-2"></i>
                           Volver
                     </a>

                     <a href=" {{ url('/admin/alumno/'. $datosAlumno->id) }} " class="btn btn-success float-right">
                        Finalizar
                        <i class="fas fa-arrow-right ml-2"></i>
                     </a>
                  </div>


               </div>
         </div>
      </div>
   </div>

    <!-- Modal Crear Tutor-->
   {{-- ------------------- --}}
    @include('admin.partials._modal_crear_tutor')

    <!-- Modal Asignar Tutor-->
    {{-- ------------------- --}}
    @include('admin.partials._modal_asignar_tutor')

   <!-- Modal Editar Tutor-->
      {{-- ------------------- --}}
   @include('admin.partials._modal_editar_tutor')

@stop

@section('css')
    <style>
      input[type="radio"]:checked + label .border {
         border-color: #28a745 !important;
         border-width: 2px !important;
         background-color: #f0fff4;
      }
    </style>
@stop

@section('js')
   <script>
      $(function () {
         $("#tablaTutores").DataTable({
            "processing": true,
            "serverSide": true, // <-- ACTIVAMOS EL MODO SERVIDOR
            "ajax": {
               "url": "{{ route('tutores.datatable', $datosAlumno->id) }}",
               "type": "GET"
            },
            "columns": [
               {
                  // Acá armamos el HTML de la tarjeta
                  "data": null,
                  "render": function (data, type, row) {
                     return `
                        <div class="d-flex align-items-center">
                           <input class="mr-3" type="radio" id="tutor${row.id}" name="fkTutor" value="${row.id}" style="transform: scale(1.5);">
                           <label for="tutor${row.id}" class="w-100 mb-0" style="cursor: pointer;">
                              <div class="p-2 border border-info rounded">
                                    <div class="row">
                                       <div class="col-md-2">
                                          <img src="${row.foto}" class="rounded" style="width: 75px; height: 75px;" alt="...">
                                       </div>
                                       <div class="col-md-7">
                                          <div class="row">
                                                <div class="col-md-6">
                                                   <p>${row.nombre_completo}</p>
                                                </div>
                                                <div class="col-md-6">
                                                   <p><b>Telefono: </b> ${row.telefono} </p>
                                                </div>
                                          </div>
                                          <div class="row">
                                                <div class="col-md-6">
                                                   <p><b>Documento: </b> ${row.dni} </p>
                                                </div>
                                          </div>
                                       </div>
                                       <div class="col-md-3">
                                          <p><b>Alumnos asociados: </b> ${row.total_alumnos} </p>
                                       </div>
                                    </div>
                              </div>
                           </label>
                        </div>
                     `;
                  }
               }
            ],
            "pageLength": 3,
            "language": {
               "emptyTable": "No hay tutores disponibles",
               "info": "Mostrando _START_ a _END_ de _TOTAL_ Tutores",
               "infoEmpty": "Mostrando 0 a 0 de 0 Tutores",
               "infoFiltered": "(Filtrado de _MAX_ total Tutores)",
               "lengthMenu": "Mostrar _MENU_ Tutores",
               "loadingRecords": "Cargando...",
               "processing": "Procesando...",
               "search": "Buscar por DNI o Nombre:",
               "searchPlaceholder": "Escriba aqui...",
               "zeroRecords": "Sin resultados encontrados",
               "paginate": {
                  "first": "Primero",
                  "last": "Último",
                  "next": "Siguiente",
                  "previous": "Anterior"
               }
            },
            "responsive": true,
            "scrollX": false,
            "lengthChange": false,
            "autoWidth": false,
         });
      });

      $(document).ready(function (){

         console.log("Tamos readyyyy");
         $(document).on('click', '.btn-editar-tutor', function() {
            console.log("Editar Tutor button clicked.");
            // Escuchar el clic en cualquier botón con la clase 'btn-editar-tutor'
            // 1. Obtener los datos del botón
            let id = $(this).data('id');
            let nombre = $(this).data('nombre');
            let apellido = $(this).data('apellido');
            let dni = $(this).data('dni');
            let genero = $(this).data('genero');
            let estado = $(this).data('estado');
            let correo = $(this).data('correo');
            let telefono = $(this).data('telefono');
            let direccion = $(this).data('direccion');
            let tipoTutor = $(this).data('tipotutor');
            let foto = $(this).data('foto');
            let nombre_completo = $(this).data('nombre-completo');

            console.log("Datos del tutor:", {
               id, nombre, apellido, dni, genero, estado, correo, telefono, direccion, tipoTutor, foto, nombre_completo
            });

            // 2. Rellenar los inputs del modal
            $('#edit_nombre').val(nombre);
            $('#edit_apellido').val(apellido);
            $('#edit_dni').val(dni);
            $('#edit_genero').val(genero);
            $('#edit_estado').text(estado);
            $('#edit_correo').val(correo);
            $('#edit_telefono').val(telefono);
            $('#edit_direccion').val(direccion);
            $('#edit_tipoTutor').val(tipoTutor);
            // $('#edit_foto').val(foto); Los navegadores no permiten editar el valor de input estilo File
            // $('#edit_observacion').val(observacion);

            // El nombre completo en el titulo
            $('#editarTutorTitulo').text(nombre + ' ' + apellido);

            // 3. Cambiar la URL del formulario para que apunte al tutor correcto
            let urlUpdate = "{{ route('tutor.update', ':id') }}";
            urlUpdate = urlUpdate.replace(':id', id);
            $('#formEditarTutor').attr('action', urlUpdate);
            
         });


         $('.btn-delete-tutor').on('click', function(e) {
            e.preventDefault(); // Evita que el formulario se envíe inmediatamente
            var form = $(this).closest('form'); // Obtiene el formulario más cercano al botón

            let nombreCompleto = $(this).data('nombre');

            Swal.fire({
               title: '¿Estás seguro?',
               html: '<p class="mb-1">Esta seguro que desea quitar</p><p>al Tutor <strong> ' + nombreCompleto + ' </strong> ?</p><p class="text-muted">Esta acción no se podrá deshacer.</p>',
               icon: 'warning',
               customClass: {
                  popup: 'text-sm',
               },
               showCancelButton: true,
               confirmButtonColor: '#dc3545',
               cancelButtonColor: '#6c757d',
               confirmButtonText: 'Sí, eliminarlo!',
               cancelButtonText: 'No, cancelar'
            }).then((result) => {
               if (result.isConfirmed) {
                  form.submit(); // Envía el formulario si el usuario confirma
               }
            });
         });

      });

   </script> 
@stop
