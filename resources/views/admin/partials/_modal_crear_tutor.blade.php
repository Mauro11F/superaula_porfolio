<!-- Modal Crear Tutor-->
{{-- ------------------- --}}
   <!-- Modal Crear Tutor-->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
   aria-labelledby="staticBackdropLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-success">
            <h5 class="modal-title" id="staticBackdropLabel">Crear Tutor</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         
         <form action=" {{ url('/admin/tutores/create/'. $datosAlumno->id) }} " method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
               {{-- <div class="form-group"> --}}
                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="nombre" class="col-sm-3 col-form-label">Nombre <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" value="{{ old('nombre') }}" required>
                           </div>
                           @error('nombre')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="apellido" class="col-sm-3 col-form-label">Apellido <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Apellido" value="{{ old('apellido') }}" required>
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
                           <label for="dni" class="col-sm-3 col-form-label">DNI <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="number" class="form-control" id="dni" name="dni" placeholder="DNI" value="{{ old('dni') }}" required>
                           </div>
                           @error('dni')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="telefono" class="col-sm-3 col-form-label">Telefono <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Telefono" value="{{ old('telefono') }}" required>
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
                           <label for="genero" class="col-sm-3 col-form-label">Sexo <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <select class="form-control" name="genero" required>
                                 <option value="masculino"> Masculino </option>
                                 <option value="femenino"> Femenino </option>
                                 <option value="Otro"> Otro </option>
                              </select>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="correo" class="col-sm-3 col-form-label">Correo <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo" value="{{ old('correo') }}" required>
                           </div>
                           @error('correo')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="row">
                           <label for="direccion" class="col-sm-3 col-form-label">Direccion <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Direccion" value="{{ old('direccion') }}" required>
                           </div>
                           @error('direccion')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-6">
                        <div class="row">
                           <label for="fotoTutor" class="col-sm-3 col-form-label">Foto <b class="text-danger">*</b></label>
                           <div class="input-group col-sm-9">
                              <div class="input-group">
                                 {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                 <input type="file" class="d-none" id="fotoTutorCrear" name="foto" accept="image/*" onchange="previewImage(event)">

                                 {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                 <input type="text" class="form-control bg-white" id="nombrefotoTutorCrear" placeholder="Seleccionar archivo..." readonly>
                                 
                                 {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                 <div class="input-group-prepend">
                                    <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('fotoTutorCrear').click();" title="Seleccione para Cambiar">
                                       Cargar...
                                    </button>
                                 </div>
                                 {{-- <div class="custom-file">
                                    <input style="cursor: pointer;"  type="file" class="custom-file-input" id="fotoTutorCrear" name="foto" required accept="image/*">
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
                           <label for="apellido" class="col-sm-3 col-form-label">Relacion <b class="text-danger">*</b></label>
                           <div class="col-sm-9">
                              <select class="form-control" name="tipoTutor" required>
                                 <option value="Padre"> Padre </option>
                                 <option value="Madre"> Madre </option>
                                 <option value="Tio/a"> Tio/a </option>
                                 <option value="Hermano/a"> Hermano/a </option>
                                 <option value="Otro"> Otro </option>
                              </select>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="form-group row">
                     <div class="col-md-12">
                        <div class="row">
                           <label for="observacion" class="col-sm-2 col-form-label">Observaciones</label>
                           <div class="col-sm-10">
                              <input type="text" class="form-control" id="observacion" name="observacion" placeholder="Responsable Legal...">
                           </div>
                        </div>
                     </div>
                  </div>
               {{-- </div> --}}
            </div>
            {{-- mensaje de datos con * abligatorio --}}
            <div class="alert alert-dismissible fade show" style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.3); color: #721c24;" role="alert">
               <i class="fas fa-exclamation-circle mr-2"></i>
               ( <strong> * </strong> ) Indica que el campo es obligatorio.
               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary float-left" data-dismiss="modal">Cancelar</button>
               <button type="submit" class="btn btn-success"> Guardar Tutor </button>
            </div>
         </form>
      </div>
   </div>
</div>

@push('js')
    <script>
      $('#fotoTutorCrear').on('change', function() {
         var fileName = $(this).val().split('\\').pop();
         
         
        $('#nombrefotoTutorCrear').addClass('selected').val(fileName);
      });
    </script>
@endpush