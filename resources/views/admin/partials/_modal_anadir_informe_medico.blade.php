<!-- Modal Subir documento Médico-->
{{-- ------------------- --}}
<div class="modal fade" id="informeMedico" data-backdrop="static" data-keyboard="false" tabindex="-1"
   aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Añadir documento médico</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action=" {{ url('/admin/documentos/'. $datosAlumno->id) }} " method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
               <div class="form-group row">
                  
                  <div class="col-sm-7">
                     <div class="form-group">
                        <label>Tipo Documento <b class="text-danger">*</b> </label>
                        <select class="form-control" name="tipoArchivo" required>
                           <option value="calendarioVacunacion"> Calendario de Vacunacion </option>
                           <option value="certificadoDiscapacidad"> Certificado de Discapacidad </option>
                           <option value="otros"> Otros </option>
                        </select>
                     </div>
                     <div class="form-group">
                        <label>Descripcion: </label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Informe de ..."></textarea>
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="archivo">Archivo <b class="text-danger">*</b></label>
                     <div class="input-group">
                        {{-- 1. Input oculto (el que realmente sube la foto) --}}
                        <input type="file" class="d-none" id="archivo" name="archivo" accept="application/pdf, application/msword, .doc, .docx">

                        {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                        <input type="text" class="form-control bg-white" id="nombreArchivo" placeholder="Seleccionar archivo..." readonly>
                        
                        {{-- 2. Botón personalizado que dice "Buscar..." --}}
                        <div class="input-group-prepend">
                           <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('archivo').click();" title="Seleccione para Cambiar">
                              Cargar...
                           </button>
                        </div>
                        {{-- <div class="custom-file">
                           <input type="file" style="cursor: pointer;" class="custom-file-input" id="archivo" name="archivo" required accept="application/pdf, application/msword">
                           <label class="custom-file-label" for="archivo">Seleccionar archivo...</label>
                        </div> --}}
                     </div>
                     <small class="text-muted">Formatos permitidos: PDF, WORD, PNG. Máx: 5MB.</small>
                  </div>
               </div>
            </div>

            <div class="modal-footer">
               <button type="button" class="btn btn-secondary float-left" data-dismiss="modal">Cancelar</button>
               <button type="submit" class="btn btn-success"> Guardar Documento </button>
            </div>
         </form>

      </div>
   </div>
</div>

@section('js')
   <script>
      $('#archivo').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

        $('#nombreArchivo').addClass('selected').val(fileName);
      });
   </script>
@stop
