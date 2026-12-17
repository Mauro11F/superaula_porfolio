<!-- Modal Editar Tutor-->
{{-- ------------------- --}}
<div class="modal fade" id="editarTutor" data-backdrop="static" data-keyboard="false" tabindex="-1"
   aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-warning">
            <h5 class="modal-title" id="staticBackdropLabel">Editar Tutor: <b id="editarTutorTitulo"> </b></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form id="formEditarTutor" action="" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-body">
               {{-- <div class="form-group"> --}}
                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="nombre" class="col-sm-3 col-form-label">Nombre: </label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="edit_nombre" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}">
                           </div>
                           @error('nombre')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="apellido" class="col-sm-3 col-form-label">Apellido: </label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="edit_apellido" name="apellido" placeholder="Apellido" value="{{ old('apellido') }}">
                           </div>
                           @error('apellido')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="dni" class="col-sm-3 col-form-label">DNI: </label>
                           <div class="col-sm-9">
                              <input type="number" class="form-control" id="edit_dni" name="dni" placeholder="DNI" value="{{ old('dni') }}">
                           </div>
                           @error('dni')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="telefono" class="col-sm-3 col-form-label">Telefono: </label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="edit_telefono" name="telefono" placeholder="Telefono" value="{{ old('telefono') }}">
                           </div>
                           @error('telefono')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="genero" class="col-sm-3 col-form-label">Sexo: </label>
                           <div class="col-sm-9">
                              <select class="form-control" id="edit_genero" name="genero" required>
                                 <option value="masculino" {{ old('genero') == 'masculino' ? 'selected' : '' }} > Masculino </option>
                                 <option value="femenino" {{ old('genero') == 'femenino' ? 'selected' : ''  }} > Femenino </option>
                                 <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : ''  }} > Otro </option>
                              </select>
                           </div>
                           @error('genero')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="correo" class="col-sm-3 col-form-label">Correo: </label>
                           <div class="col-sm-9">
                              <input type="email" class="form-control" id="edit_correo" name="correo" placeholder="Correo">
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="direccion" class="col-sm-3 col-form-label">Direccion: </label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="edit_direccion" name="direccion" placeholder="Direccion">
                           </div>
                        </div>
                        @error('direccion')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="fotoTutor" class="col-sm-3 col-form-label">Foto <b class="text-danger">*</b></label>
                           <div class="input-group col-sm-9">
                              <div class="input-group">
                                 {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                 <input type="file" class="d-none" id="edit_foto" name="foto" accept="image/*">

                                 {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                 <input type="text" class="form-control bg-white" id="nombreEdit_foto" placeholder="Foto Cargada" readonly>
                                 
                                 {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                 <div class="input-group-prepend">
                                    <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('edit_foto').click();" title="Seleccione para Cambiar">
                                       Cargar...
                                    </button>
                                 </div>
                                 {{-- <div class="custom-file">
                                    <input style="cursor: pointer;"  type="file" class="custom-file-input" id="edit_foto" name="foto" accept="image/*" title="Seleccione para Cambiar">
                                    <label class="custom-file-label" for="fotoTutor">Seleccionar archivo...</label>
                                 </div> --}}
                              </div>
                              <div class="row">

                                 <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG. Máx: 10MB.</small>
                              </div>
                           </div>
                           @error('foto')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>

                     <div class="col-md-6">
                        <div class="row">
                           <label for="apellido" class="col-sm-3 col-form-label">Relacion: </label>
                           <div class="col-sm-9">
                              <select class="form-control" name="tipoTutor" id="edit_tipoTutor" required>
                                 <option value="Padre" {{ old('tipoTutor') == 'Padre' ? 'selected' : ''  }} > Padre </option>
                                 <option value="Madre" {{ old('tipoTutor') == 'Madre' ? 'selected' : ''  }} > Madre </option>
                                 <option value="Tio/a" {{ old('tipoTutor') == 'Tio/a' ? 'selected' : ''  }} > Tio/a </option>
                                 <option value="Hermano/a" {{ old('tipoTutor') == 'Hermano/a' ? 'selected' : ''  }} > Hermano/a </option>
                                 <option value="Otro" {{ old('tipoTutor') == 'Otro' ? 'selected' : ''  }} > Otro </option>
                              </select>
                           </div>
                           @error('tipoTutor')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-12">
                        <div class="row">
                           <label for="observacion" class="col-sm-2 col-form-label">Observaciones: </label>
                           <div class="col-sm-10">
                              <input type="text" class="form-control" id="edit_observacion" name="observacion" placeholder="Responsable Legal..." value=" {{old('observacion')}} ">
                           </div>
                           @error('observacion')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>
               {{-- </div> --}}
            </div>

            <div class="modal-footer">
               <button type="button" class="btn btn-secondary float-left" data-dismiss="modal">Cancelar</button>
               <button type="submit" class="btn btn-success"> Actualizar Tutor </button>
            </div>
         </form>
      </div>
   </div>
</div>

@push('js')
    <script>
      $('#edit_foto').on('change', function() {
         var fileName = $(this).val().split('\\').pop();
      
      $('#nombreEdit_foto').addClass('selected').val(fileName);
         
      });
    </script>
@endpush