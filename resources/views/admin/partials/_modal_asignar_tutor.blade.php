<div class="modal fade" id="asignarTutorModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
      aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-primary">
            <h5 class="modal-title" id="staticBackdropLabel">Asociar tutor existente</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         {{-- Podríamos hacer un poco de trampa y hacer uso del buscador de DataTable para la busqueda dinámica de los Tutores en a db --}}
         <form action="{{ route('tutores.asignar', $datosAlumno->id) }}" method="POST">
            @csrf 
            <div class="modal-body">
               <table id="tablaTutores" class="table table-borderless">
                  <thead class="d-none">
                     <tr>
                           <th>DNI</th>
                           <th>Nombre</th>
                           <th>Targeta</th>
                     </tr>
                  </thead>
                  <tbody>
                     
                  </tbody>
               </table>
               {{-- </div> --}}
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary float-left" data-dismiss="modal">Cancelar</button>
               <button type="submit" class="btn btn-success"> Asignar Tutor </button>
            </div>
         </form>
      </div>
   </div>
</div>