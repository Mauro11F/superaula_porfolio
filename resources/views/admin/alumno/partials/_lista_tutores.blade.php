<div class="row d-flex justify-content-between">
   <h5> Tutores de: <b> {{ ucwords($datosAlumno->persona->nombre . ' ' . $datosAlumno->persona->apellido) }} </b> </h5>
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
<div class="row">
   <div class="card-body" style="display: block;">
      <table id="" class="table table-bordered table-striped table-sm nowrap">
         <thead>
               <tr>
                  <th>#</th>
                  <th>Foto</th>
                  <th>Nombre completo</th>
                  <th>Tipo tutor</th>
                  <th>Estado</th>
                  <th>DNI</th>
                  <th>Telefono</th>
                  <th>Acciones</th>
               </tr>
         </thead>
         <tbody>
            @forelse ($datosAlumno->tutores as $tutor)
               <tr data-estado="{{ $tutor->persona->estado }}" class="text-center {{ $tutor->persona->estado == 'inactivo' ? 'tutor-inactivo d-none' : '' }}">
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
               <td class="text-center" colspan = "8">
                  <h4 class="text-muted"> Este alumno no tiene tutores asignados.</h4>
               </td>
            </tr>
            @endforelse

         </tbody>
      </table>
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

@push('js')
    <script>
      let mostrandoInactivos = false;

      $('#btnToggleInactivos').on('click', function () {
         
         if (mostrandoInactivos) {
            // Si ya se estaban mostrando, los ocultamos
            $('.tutor-inactivo').addClass('d-none');
            
            // Volvemos el botón a gris
            $(this).removeClass('btn-info').addClass('btn-secondary');
            $(this).html('<i class="fas fa-eye mr-2"></i> Mostrar Inactivos');
         } else {
            // Si estaban ocultos, los mostramos quitando 'd-none'
            $('.tutor-inactivo').removeClass('d-none');
            
            // Ponemos el botón celeste
            $(this).removeClass('btn-secondary').addClass('btn-info');
            $(this).html('<i class="fas fa-eye-slash mr-2"></i> Ocultar Inactivos');
         }

         // Cambiamos el estado de la variable
         mostrandoInactivos = !mostrandoInactivos;
      });
    </script>
@endpush    
