@extends('adminlte::page')

@section('title', 'Super Aula | Acciones sobre Alumno')

@section('content_header')
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/home') }} ">Inicio</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos') }} ">Alumnos</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Acciones </a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="col-12 col-sm-12">
      <div class="card card-primary card-tabs">
         <div class="card-header p-0 pt-1">

            <ul class="nav nav-tabs" id="tabs-alumno" role="tablist">
               <li class="nav-item">
                  <a class="nav-link" id="tab-datos-link" data-toggle="tab" href="#datos" role="tab">Datos del Alumno</a>
               </li>
               @if ($datosAlumno->persona->estado == 'activo')
                  <li class="nav-item">
                     <a class="nav-link" id="tab-tutores-link" data-toggle="tab" href="#tutores" role="tab">Tutores</a>
                  </li>
                  <li class="nav-item">
                     <a class="nav-link" id="tab-medicos-link" data-toggle="tab" href="#medicos" role="tab">Informes Médicos</a>
                  </li>
               @endif
            </ul>
         </div>
         <div class="card-body">
            <div class="tab-content" id="tabs-alumno-content">
               
               <div class="tab-pane fade" id="datos" role="tabpanel">
                  @include('admin.alumno.partials._form_datos')
               </div>
               @if ($datosAlumno->persona->estado == 'activo')
                  <div class="tab-pane fade" id="tutores" role="tabpanel">
                     @include('admin.alumno.partials._lista_tutores')
                  </div>

                  <div class="tab-pane fade" id="medicos" role="tabpanel">
                     @include('admin.alumno.partials._lista_informes_medicos')
                  </div>
               @endif
            </div>
         </div>
      </div>
   </div>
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

@push('js')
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
                                          <img src="${row.foto}" class="rounded" style="width: 75px; height: 75px; object-fit: cover;" alt="...">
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

      $(function () {
         $("#tablaInformes").DataTable({
            "pageLength": 5,
            "language": {
                  "emptyTable": "No hay informes disponibles",
                  "info": "Mostrando _START_ a _END_ de _TOTAL_ Informes",
                  "infoEmpty": "Mostrando 0 a 0 de 0 Informes",
                  "infoFiltered": "(Filtrado de _MAX_ total Informes)",
                  "lengthMenu": "Mostrar _MENU_ Informes",
                  "loadingRecords": "Cargando...",
                  "processing": "Procesando...",
                  "search": "Buscador:",
                  "zeroRecords": "Sin resultados encontrados",
                  "paginate": {
                     "first": "Primero",
                     "last": "Ãšltimo",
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
         $(document).on('click', '.btn-editar-tutor', function() {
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

            // 2. Rellenar los inputs del modal
            $('#edit_nombre').val(nombre);
            $('#edit_apellido').val(apellido);
            $('#edit_dni').val(dni);
            $('#edit_genero').val(genero);
            $('#edit_estado').text(estado); // texto solo para solo lectura
            $('#edit_correo').val(correo);
            $('#edit_telefono').val(telefono);
            $('#edit_direccion').val(direccion);
            $('#edit_tipoTutor').val(tipoTutor);
            // $('#edit_foto').val(foto); Los navegadores no permiten editar el valor de input estilo File
            // $('#edit_observacion').val(observacion);

            // por si alguna razon se quiere habilitar a un tutor deshabilitado
            // logica para habilitar o deshabilitar select
            if (estado === 'activo') {
               // Si está activo, bloqueamos el select
               $('#edit_estado').prop('disabled', true); 
               $('#edit_estado').addClass('is-valid');
            } else {
               // Si está inactivo, habilitamos el select y ocultamos el mensaje
               $('#edit_estado').prop('disabled', false);
               $('#edit_estado').addClass('is-warning');
            }

            // El nombre completo en el titulo
            $('#editarTutorTitulo').text(nombre + ' ' + apellido);

            // 3. Cambiar la URL del formulario para que apunte al tutor correcto
            let urlUpdate = "{{ route('tutor.update', ':id') }}";
            urlUpdate = urlUpdate.replace(':id', id);
            $('#formEditarTutor').attr('action', urlUpdate);
            
         });
      });

      $(document).ready(function () {
         // 1. Al cargar la página, vemos si hay un hash en la URL
         let hash = window.location.hash;

         if (hash) {
            // Si hay hash (ej: #medicos), buscamos el botón de esa pestaña y la mostramos
            let tabToShow = $('#tabs-alumno a[href="' + hash + '"]');
            if (tabToShow.length > 0) {
                tabToShow.tab('show');
            }
         } else {
            // Si no hay hash (entraste por primera vez), mostramos "Datos"
            $('#tab-datos-link').tab('show');
         }

         // 2. Cuando el usuario cambia de pestaña, actualizamos la URL con el hash
         $('#tabs-alumno a').on('shown.bs.tab', function (e) {
            let target = $(e.target).attr("href"); // ej: #medicos
            if (target && target !== "#") {
                // history.pushState cambia la URL sin recargar la página
                history.pushState(null, null, target);
            }
         });
      });
      

      // modal eliminar tutor
      $(function() {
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
      })

   </script> 
@endpush
