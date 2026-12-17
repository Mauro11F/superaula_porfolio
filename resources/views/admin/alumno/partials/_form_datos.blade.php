{{-- Comienzo del formulario --}}
<div class="form-group">
   <form action=" {{ url('/admin/alumno/'. $datosAlumno->id) }} " method="POST" enctype="multipart/form-data">
   {{-- Agregar enctype para manejar archivos --}}
   @csrf
   @method('PUT')
      <div class="row">
         <div class="col-md-3">
            <div class="row">
               <div class="col-md-12">
                  <div class="form-group">
                     @php
                        // Verificamos si existe una foto guardada
                        $tieneFoto = $datosAlumno?->persona?->foto != null;
                     @endphp
                     <label for="foto">Foto del Alumno </label>
                     <div class="input-group">
                        {{-- 1. Input oculto (el que realmente sube la foto) --}}
                        <input type="file" class="d-none" id="fotoAlumno" name="foto" accept="image/*" onchange="previewImage(event)" {{ $datosAlumno->persona->estado == 'inactivo' ? 'disabled' : '' }}>

                        {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                        <input type="text" class="form-control bg-white" id="nombrefoto" placeholder="{{ $tieneFoto ? 'Foto Cargada' : 'Seleccionar archivo...' }}" readonly>
                        
                        {{-- 2. Botón personalizado que dice "Buscar..." --}}
                        <div class="input-group-prepend">
                           <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('fotoAlumno').click();" {{ $datosAlumno->persona->estado == 'inactivo' ? 'disabled' : '' }} title="Seleccione para Cambiar">
                              Cargar...
                           </button>
                        </div>
                        {{-- <div class="custom-file">
                           <input style="cursor: pointer;"  type="file" class="custom-file-input" id="fotoAlumno" name="foto" accept="image/*" onchange="previewImage(event)" title="Seleccione para Cambiar">
                           <label class="custom-file-label" for="foto">
                              {{ $tieneFoto ? 'Foto Cargada(Seleccione para cargar)' : 'Seleccionar archivo...' }}
                           </label>
                        </div> --}}
                        <script>
                           function previewImage(event) {
                              const input = event.target;
                              const file = input.files[0];

                              if (file) {
                                 const reader = new FileReader();
                                 reader.onload = function(e) {
                                       document.getElementById('preview').src = e.target.result;
                                 }
                                 reader.readAsDataURL(file);
                              }
                           }
                        </script>
                     </div>
                     <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG. Máx: 10MB.</small>
                     @error('foto')
                        <small class="text-danger">{{ $message }}</small>
                     @enderror
                     <div class="row" style="justify-content: space-evenly">
                        <img id="preview" src="{{ Storage::url($datosAlumno->persona->foto ?? 'Img' ) }}" alt="Vista previa de la Foto" style="max-width: 100%; max-height: 200px; margin-top: 20px;">
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-9">
            <div class="row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="">Nombre </label>
                        <div class="input-group mb-3">
                           <div class="input-group-prepend">
                              <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
                           </div>
                           <input type="text" class="form-control" placeholder="Ingrese el nombre" value="{{ old('nombre', $datosAlumno->persona->nombre) }}" name="nombre" required {{ $datosAlumno->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                        </div>
                        @error('nombre')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                  </div>
               </div>
               <div class="col-md-6">
                     <div class="form-group">
                        <label for="">Apellido </label>
                        <div class="input-group mb-3">
                           <div class="input-group-prepend">
                                 <span class="input-group-text">
                                    <i class="fas fa-keyboard"></i>
                                 </span>
                           </div>
                           <input type="text" class="form-control"
                                 placeholder="Ingrese el apellido" value="{{ old('apellido', $datosAlumno->persona->apellido) }}"
                                 name="apellido" required {{ $datosAlumno->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                        </div>
                        @error('apellido')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>
               </div>
               
            </div>
            <div class="row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="">DNI </label>
                     <div class="input-group mb-3">
                        <div class="input-group-prepend">
                              <span class="input-group-text">
                                 <i class="fas fa-id-card"></i>
                              </span>
                        </div>
                        <input type="text" class="form-control"
                              placeholder="Ingrese el dni" value="{{ old('dni', $datosAlumno->persona->dni) }}"
                              name="dni" required {{ $datosAlumno->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                     </div>
                     @error('dni')
                        <small class="text-danger">{{ $message }}</small>
                     @enderror
                  </div>
               </div>
               <div class="col-md-6">
                     <div class="form-group">
                        <label for="">Fecha Nacimiento </label>
                        <div class="input-group mb-3">
                           <div class="input-group-prepend">
                                 <span class="input-group-text">
                                    <i class="fas fa-calendar-alt"></i>
                                 </span>
                           </div>
                           <input type="date" class="form-control"
                                 placeholder="Ingrese la fecha de nacimiento" value="{{ old('fechaNacimiento', $datosAlumno->persona->fechaNacimiento) }}"
                                 name="fechaNacimiento" required {{ $datosAlumno->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                        </div>
                        @error('fechaNacimiento')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>
               </div>
               
            </div>
            <hr>
            <div class="row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="">Genero </label>
                     <div class="input-group mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text">
                              <i class="fas fa-venus-mars"></i>
                           </span>
                        </div>
                        @if ($datosAlumno->persona->estado == 'inactivo')
                           <select class="form-control text-capitalize" disabled>
                              <option> {{ $datosAlumno->persona->genero }} </option>
                           </select>
                           <input type="hidden" name="genero" value="{{ $datosAlumno->persona->genero }}">
                        @else
                           <select class="form-control" name="genero" required>
                              <option value="masculino" {{ old('genero', $datosAlumno->persona->genero) == 'masculino' ? 'selected' : '' }}> 
                                 Masculino </option>
                              <option value="femenino" {{ old('genero', $datosAlumno->persona->genero) == 'femenino' ? 'selected' : '' }}> 
                                 Femenino </option>
                              <option value="Otro" {{ old('genero', $datosAlumno->persona->genero) == 'Otro' ? 'selected' : '' }}> 
                                 Otros </option>
                           </select>
                        @endif
                     </div>
                     @error('genero')
                        <small class="text-danger">{{ $message }}</small>
                     @enderror
                  </div>
               </div>
               <div class="col-md-6">
                     <div class="form-group">
                        <label for="">Grupo Sanguineo </label>
                        <div class="input-group mb-3">
                           <div class="input-group-prepend">
                              <span class="input-group-text">
                                 <i class="fas fa-dna"></i>
                              </span>
                           </div>
                        @if ($datosAlumno->persona->estado == 'inactivo')
                           <select class="form-control text-capitalize" disabled>
                              <option> {{ $datosAlumno->grupoSanguineo }} </option>
                           </select>
                           <input type="hidden" name="grupoSanguineo" value="{{ $datosAlumno->grupoSanguineo }}">
                        @else
                           <select class="form-control" name="grupoSanguineo" required>
                              <option value="A+" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'A+' ? 'selected' : '' }}> A+ </option>
                              <option value="A-" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'A-' ? 'selected' : '' }}> A- </option>
                              <option value="B+" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'B+' ? 'selected' : '' }}> B+ </option>
                              <option value="B-" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'B-' ? 'selected' : '' }}> B- </option>
                              <option value="AB+" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'AB+' ? 'selected' : '' }}> AB+ </option>
                              <option value="AB-" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'AB-' ? 'selected' : '' }}> AB- </option>
                              <option value="O+" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'O+' ? 'selected' : '' }}> O+ </option>
                              <option value="O-" {{ old('grupoSanguineo', $datosAlumno->grupoSanguineo) == 'O-' ? 'selected' : '' }}> O- </option>
                           </select>
                        @endif
                        </div>
                        @error('grupoSanguineo')
                           <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>
               </div>
            </div>
            @if ($datosAlumno->persona->estado == 'inactivo')
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                           <label for="">Estado <b class="text-danger">*</b> </label>
                           <div class="input-group mb-3">
                              <div class="input-group-prepend">
                                 <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                              </div>
                                 <select class="form-control" name="estado" required>
                                       <option value="inactivo" {{ old('estado', $datosAlumno->persona->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                       <option value="activo" {{ old('estado', $datosAlumno->persona->estado) == 'activo' ? 'selected' : '' }}>Reactivar (Activo)</option>
                                 </select>
                           </div>
                           @error('estado')
                              <small class="text-danger">{{ $message }}</small>
                           @enderror
                     </div>
                  </div>
               </div> 
            @endif
         </div>
         
      </div>
      <hr>
      <div class="form-group" style="margin-bottom: 0px;">
            <a href=" {{ url('/admin/alumnos') }} " class="btn btn-secondary">
               <i class="fas fa-arrow-left mr-2"></i>
               Cancelar
            </a>

            <button type="submit" class="btn btn-success float-right">
               Guardar Cambios
            </button>
      </div>
   </form>
</div>
{{-- Fin del Formulario --}}

@push('js')
   <script>
      $('#fotoAlumno').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

        $('#nombrefoto').addClass('selected').val(fileName);
      });
   </script>
@endpush