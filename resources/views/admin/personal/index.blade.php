@extends('adminlte::page')

@section('title', 'Super Aula | Personal')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Lista de Personal</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
            <div class="card-header">
               <h3 class="card-title">Personal registrados</h3>

               <div class="card-tools">
                  <a href=" {{ url('/admin/personal/create') }} " class="btn btn-success btn-sm"><i class="fas fa-plus mr-2"></i>Nuevo Personal</a>
               </div>
               <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="custom-control custom-switch" id="switch-personal">
               <input type="checkbox" class="custom-control-input" id="switchEstado">
               <label class="custom-control-label" for="switchEstado">Mostrar Inactivos</label>
            </div>
            <div class="card-body" style="display: block;">
               <table id="example1" class="table table-bordered table-striped table-sm nowrap">
                  <thead>
                        <tr>
                           {{-- <th>#</th> --}}
                           <th>Foto</th>
                           <th>Nombre completo</th>
                           <th>Rol</th>
                           <th>Estado</th>
                           <th>Correo</th>
                           <th>Telefono</th>
                           <th>Fecha de Registro</th>
                           <th>Acciones</th>
                        </tr>
                  </thead>
                  <tbody>
                     @foreach ($personal as $item)
                        <tr class="text-center">
                           {{-- <td class="align-middle"> {{ $loop->iteration}} </td> --}}
                           <td> 
                              <img src="{{ Storage::url($item->persona->foto) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" alt="">   
                           </td>
                           <td class="align-middle"> {{ $item->persona->nombre }} {{ $item->persona->apellido }} </td>
                           <td class="align-middle">
                              @if ($item->user->roles->first()->name == 'Directora' or $item->user->roles->first()->name == 'Secretaria')
                                 <span class="badge badge-danger p-2"> {{ $item->user->roles->first()->name }} </span>
                              @elseif ($item->user->roles->first()->name == 'Coordinadora')
                                 <span class="badge badge-warning p-2"> {{ $item->user->roles->first()->name }} </span>
                              @else
                                 <span class="badge badge-primary p-2"> {{ $item->user->roles->first()->name }} </span>
                              @endif
                           </td>
                           <td class="align-middle">
                              @if ($item->persona->estado == 'activo')
                                    <span class="badge badge-success">Activo</span>
                              @else
                                    <span class="badge badge-danger">Inactivo</span>
                              @endif
                           </td>
                           <td class="align-middle"> {{ $item->email }} </td>
                           <td class="align-middle"> {{ $item->telefono }} </td>
                           <td class="align-middle"> {{ $item->created_at->format('d/m/Y') }} </td>
                           <td class="align-middle">
                              <a href="{{ url('/admin/personal/' . $item->id . '/edit') }}" class="btn btn-warning btn-sm">
                                 <i class="fas fa-pencil-alt"></i>
                                 Editar
                              </a>
                              {{-- <a href="{{ url('/admin/personal/' . $item->id) }}" class="btn btn-success btn-sm">
                                 <i class="far fa-eye"></i>
                              </a> --}}
                              @role('Directora|Secretaria')
                              @if ($item->persona->estado == 'activo')
                                 <form action="{{ route('personal.destroy', ['id' => $item->id]) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-delete-personal"
                                    data-nombre="{{ ucwords($item->persona->nombre) }} {{ ucwords($item->persona->apellido) }}"
                                    data-rol="{{ $item->user->roles->first()->name }}">
                                       <i class="far fa-trash-alt"></i>
                                       Dar de Baja
                                    </button>
                                 </form>
                              @endif
                              @endrole
                           </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
            <!-- /.card-body -->
         </div>
         <!-- /.card -->
      </div>
   </div>
@stop

@section('css')
   <style>
      /* Fondo transparente y sin borde en el contenedor */
      #example1_wrapper .dt-buttons {
         background-color: transparent;
         box-shadow: none;
         border: none;
         display: flex;
         justify-content: center; /* Centrar los botones */
         gap: 10px; /* Espaciado entre botones */
         margin-bottom: 15px; /* Separar botones de la tabla */
      }

      /* Estilo personalizado para los botones */
      #example1_wrapper .btn {
         color: #fff; /* Color del texto en blanco */
         border-radius: 4px; /* Bordes redondeados */
         padding: 5px 15px; /* Espaciado interno */
         font-size: 14px; /* TamaÃ±o de fuente */
      }

      /* Colores por tipo de botÃ³n */
      .btn-danger { background-color: #dc3545; border: none; }
      .btn-success { background-color: #28a745; border: none; }
      .btn-info { background-color: #17a2b8; border: none; }
      .btn-warning { background-color: #ffc107; color: #212529; border: none; }
      .btn-default { background-color: #6e7176; color: #212529; border: none; }
   </style>
@stop

@section('js')
   <script>
      $(function () {
         let table = $("#example1").DataTable({
            "pageLength": 5,
            "lengthMenu": [5, 10, 25, 50],
            "scrollY": '300px', // <-- Forzamos una altura de 400px
            "language": {
                  "emptyTable": "No hay informaciÃ³n",
                  "info": "Mostrando _START_ a _END_ de _TOTAL_ Personas",
                  "infoEmpty": "Mostrando 0 a 0 de 0 Personas",
                  "infoFiltered": "(Filtrado de _MAX_ total Personas)",
                  "lengthMenu": "Mostrar _MENU_ Personas",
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
            "scrollX": true,
            "lengthChange": true,
            "autoWidth": false,
            buttons: [
                  // { text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-sm btn-default' },
                  { text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-sm btn-danger' },
                  // { text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-sm btn-info' },
                  { text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-sm btn-success' },
                  { text: '<i class="fas fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-sm btn-warning' }
            ]
         });

         table.buttons().container().appendTo('#example1_wrapper .row:eq(0)');

         // 2. Movemos el switch al lado del buscador (La magia del archivo de Designaciones)
         $("#switch-personal").appendTo("#example1_filter");
         // Le damos un poquito de margen para que no quede pegado al buscador
         // $("#switch-personal").css("margin-left", "15px");

         // 2. Agarramos el contenedor del buscador y lo hacemos flexible
         var $filterContainer = $('#example1_filter');
         $filterContainer.addClass('d-flex justify-content-end align-items-center mb-3');

         // 3. Le damos un margen al switch para que no quede pegado al buscador
         $("#switch-personal").addClass('ml-4 mb-0');

         // 4. Nos aseguramos de que el label del buscador no rompa el diseño
         $filterContainer.find('label').addClass('mb-0 mr-2');

         // 3. Función para filtrar por estado
         function filtrarEstado(estado) {
               // La columna del Estado es la número 4 (0: #, 1: Foto, 2: Nombre, 3: Rol, 4: Estado)
               // Usamos ^ y $ para que busque la palabra exacta ("Activo" o "Inactivo")
               table.column(3).search("^" + estado + "$", true, false).draw();
               
               // Actualizamos el checkbox para que refleje el estado
               $("#switchEstado").prop("checked", estado === "Inactivo");
         }
        
         // 4. Por defecto, mostramos solo los Activos al cargar la página
         filtrarEstado("Activo");
        
         // 5. Escuchamos el cambio del switch
         $("#switchEstado").on("change", function () {
               filtrarEstado(this.checked ? "Inactivo" : "Activo");
         });

      });

      // modal eliminar tutor
      $(function() {
         $(document).on('click', '.btn-delete-personal', function(e) {
            e.preventDefault(); // Evita que el formulario se envíe inmediatamente
            var form = $(this).closest('form'); // Obtiene el formulario más cercano al botón

            let nombreCompleto = $(this).data('nombre');
            let rol = $(this).data('rol');

            Swal.fire({
               title: '¿Estás seguro?',
               html: '<p class="mb-1">Esta seguro que desea dar de Baja</p> <p>al <strong> ' + rol + ' : ' + nombreCompleto + ' </strong> ?</p><p class="text-muted">Esta acción no se podrá deshacer.</p>',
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