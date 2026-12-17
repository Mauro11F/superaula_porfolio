@extends('adminlte::page')

@section('title', 'Super Aula | Crear Alumno')

@section('content_header')
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
         <li class="breadcrumb-item"><a href=" {{ url('/admin/alumnos') }} ">Alumnos</a></li>
         <li class="breadcrumb-item active" aria-current="page"><a>Crear Nuevo Alumno</a></li>
      </ol>
   </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">

         <div class="card card-outline card-info">
            {{-- Stepper visual --}}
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
                                 style="flex: 1; height: 2px; background: linear-gradient(90deg, #007bff 50%, #dee2e6 50%);">
                           </div>

                           {{-- Paso 2 --}}
                           <div class="text-center" style="flex: 1;">
                                 <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                    style="width: 45px; height: 45px;">
                                    <i class="fas fa-user-friends"></i>
                                 </div>
                                 <div class="mt-2 text-secondary">Tutores</div>
                                 <small class="text-muted">Paso 2 de 3</small>
                           </div>

                           <div class="align-self-center" style="flex: 1; height: 2px; background-color: #dee2e6;">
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
               <hr>
               {{-- Formulario de carga Alumno--}}
               <div class="form-group">
                  <form action=" {{ url('/admin/alumnos/create') }} " method="POST" enctype="multipart/form-data">
                  {{-- Agregar enctype para manejar archivos --}}
                  @csrf

                     <div class="row">
                        <div class="col-md-9">
                           <div class="row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="">Nombre <b class="text-danger">*</b> </label>
                                       <div class="input-group mb-3">
                                          <div class="input-group-prepend">
                                             <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
                                          </div>
                                          <input type="text" class="form-control" placeholder="Ingrese el nombre" value="{{ old('nombre') }}" name="nombre" required>
                                       </div>
                                       @error('nombre')
                                          <small class="text-danger">{{ $message }}</small>
                                       @enderror
                                 </div>
                              </div>
                              <div class="col-md-4">
                                    <div class="form-group">
                                       <label for="">Apellido <b class="text-danger">*</b> </label>
                                       <div class="input-group mb-3">
                                          <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                   <i class="fas fa-keyboard"></i>
                                                </span>
                                          </div>
                                          <input type="text" class="form-control"
                                                placeholder="Ingrese el apellido" value="{{ old('apellido') }}"
                                                name="apellido" required>
                                       </div>
                                       @error('apellido')
                                          <small class="text-danger">{{ $message }}</small>
                                       @enderror
                                    </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="">DNI <b class="text-danger">*</b> </label>
                                    <div class="input-group mb-3">
                                       <div class="input-group-prepend">
                                             <span class="input-group-text">
                                                <i class="fas fa-id-card"></i>
                                             </span>
                                       </div>
                                       <input type="text" class="form-control"
                                             placeholder="Ingrese el dni" value="{{ old('dni') }}"
                                             name="dni" required>
                                    </div>
                                    @error('dni')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-4">
                                    <div class="form-group">
                                       <label for="">Fecha Nacimiento <b class="text-danger">*</b> </label>
                                       <div class="input-group mb-3">
                                          <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                   <i class="fas fa-calendar-alt"></i>
                                                </span>
                                          </div>
                                          <input type="date" class="form-control"
                                                placeholder="Ingrese la fecha de nacimiento" value="{{ old('fechaNacimiento') }}"
                                                name="fechaNacimiento" required>
                                       </div>
                                       @error('fechaNacimiento')
                                          <small class="text-danger">{{ $message }}</small>
                                       @enderror
                                    </div>
                              </div>
                              <div class="col-md-4">
                                  <div class="form-group">
                                    <label for="">Sexo <b class="text-danger">*</b> </label>
                                    <div class="input-group mb-3">
                                       <div class="input-group-prepend">
                                             <span class="input-group-text">
                                                <i class="fas fa-venus-mars"></i>
                                             </span>
                                       </div>
                                       <select class="form-control" name="genero" required>
                                             <option value="">Selecione...</option>
                                             <option value="masculino" {{ old('genero') == 'masculino' ? 'selected' : '' }} > Masculino </option>
                                             <option value="femenino" {{ old('genero') == 'femenino' ? 'selected' : '' }} > Femenino </option>
                                             <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }} > Otros </option>
                                             {{-- @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria->id }}"
                                                   {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                                   {{ $categoria->nombre }}
                                                </option>
                                             @endforeach --}}
                                       </select>
                                    </div>
                                    @error('genero')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="">Grupo Sanguineo <b class="text-danger">*</b> </label>
                                    <div class="input-group mb-3">
                                       <div class="input-group-prepend">
                                             <span class="input-group-text">
                                                <i class="fas fa-dna"></i>
                                             </span>
                                       </div>
                                       <select class="form-control" name="grupoSanguineo" required>
                                             <option value="">Selecionar...</option>
                                             <option value="A+" {{ old('grupoSanguineo') == 'A+' ? 'selected' : ''  }} > A+ </option>
                                             <option value="A-" {{ old('grupoSanguineo') == 'A-' ? 'selected' : ''  }} > A- </option>
                                             <option value="B+" {{ old('grupoSanguineo') == 'B+' ? 'selected' : ''  }} > B+ </option>
                                             <option value="B-" {{ old('grupoSanguineo') == 'B-' ? 'selected' : ''  }} > B- </option>
                                             <option value="AB+" {{ old('grupoSanguineo') == 'AB+' ? 'selected' : ''  }} > AB+ </option>
                                             <option value="AB-" {{ old('grupoSanguineo') == 'AB-' ? 'selected' : ''  }} > AB- </option>
                                             <option value="O+" {{ old('grupoSanguineo') == 'O+' ? 'selected' : ''  }} > O+ </option>
                                             <option value="O-" {{ old('grupoSanguineo') == 'O-' ? 'selected' : ''  }} > O- </option>
                                             {{-- @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria->id }}"
                                                   {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                                   {{ $categoria->nombre }}
                                                </option>
                                             @endforeach --}}
                                       </select>
                                    </div>
                                    @error('grupoSanguineo')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                           </div>
                           <hr>
                           <div class="row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="certificado_discapacidad">Cert. Discapacidad <b class="text-danger">*</b></label>
                                    <div class="input-group">
                                       {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                       <input type="file" class="d-none" id="certificado_discapacidad" name="certificado_discapacidad" accept="application/pdf, application/msword, .doc, .docx">

                                       {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                       <input type="text" class="form-control bg-white" id="nombreCertificado_discapacidad" placeholder="Seleccionar archivo..." readonly>
                                       
                                       {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                       <div class="input-group-prepend">
                                          <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('certificado_discapacidad').click();" title="Seleccione para Cambiar">
                                                Cargar...
                                          </button>
                                       </div>
                                       {{-- <div class="custom-file">
                                          <input style="cursor: pointer;"  type="file" class="custom-file-input" id="certificado_discapacidad" name="certificado_discapacidad" accept="application/pdf">
                                          <label class="custom-file-label" for="certificado_discapacidad">Seleccionar archivo...</label>
                                       </div> --}}
                                    </div>
                                    <small class="text-muted">Formatos permitidos: PDF, WORD, PNG. Máx: 5MB.</small>
                                    @error('certificado_discapacidad')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="calendario_vacunacion">Calendario Vacunacion <b class="text-danger">*</b></label>
                                    <div class="input-group">
                                       {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                       <input type="file" class="d-none" id="calendario_vacunacion" name="calendario_vacunacion" accept="application/pdf, application/msword, .doc, .docx">

                                       {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                       <input type="text" class="form-control bg-white" id="nombreCalendario_vacunacion" placeholder="Seleccionar archivo..." readonly>
                                       
                                       {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                       <div class="input-group-prepend">
                                          <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('calendario_vacunacion').click();" title="Seleccione para Cambiar">
                                                Cargar...
                                          </button>
                                       </div>
                                       {{-- <div class="custom-file">
                                          <input style="cursor: pointer;"  type="file" class="custom-file-input" id="calendario_vacunacion" name="calendario_vacunacion" accept="application/pdf">
                                          <label class="custom-file-label" for="calendario_vacunacion">Seleccionar archivo...</label>
                                       </div> --}}
                                    </div>
                                    <small class="text-muted">Formatos permitidos: PDF, WORD, PNG. Máx: 5MB.</small>
                                    @error('calendario_vacunacion')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="otros_documentos">Otros Documentos </label>
                                    <div class="input-group">
                                       {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                       <input type="file" class="d-none" id="otros_documentos" name="otros_documentos" accept="application/pdf, application/msword, .doc, .docx">

                                       {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                       <input type="text" class="form-control bg-white" id="nombreOtros_documentos" placeholder="Seleccionar archivo..." readonly>
                                       
                                       {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                       <div class="input-group-prepend">
                                          <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('otros_documentos').click();" title="Seleccione para Cambiar">
                                             Cargar...
                                          </button>
                                       </div>
                                       {{-- <div class="custom-file">
                                          <input style="cursor: pointer;"  type="file" class="custom-file-input" id="otros_documentos" name="otros_documentos" accept="application/pdf">
                                          <label class="custom-file-label" for="otros_documentos">Seleccionar archivo...</label>
                                       </div> --}}
                                    </div>
                                    <small class="text-muted">Formatos permitidos: PDF, WORD, PNG. Máx: 5MB.</small>
                                    @error('otros_documentos')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-3">
                           <div class="row">
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <label for="foto">Foto del Alumno <b class="text-danger">*</b></label>
                                    <div class="input-group">
                                       <input type="file" class="d-none" id="foto" name="foto" accept="image/*" onchange="previewImage(event)">
                                       {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                       <input type="text" class="form-control bg-white" id="nombrefoto" placeholder="Seleccionar archivo" readonly>
                                       
                                       {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                       <div class="input-group-prepend">
                                          <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('foto').click();" title="Seleccione para Cambiar">
                                                Cargar...
                                          </button>
                                       </div>
                                       {{-- <div class="custom-file">
                                          <input style="cursor: pointer;"  type="file" class="custom-file-input" id="foto" name="foto" required accept="image/*" onchange="previewImage(event)">
                                          <label class="custom-file-label" for="foto">Seleccionar archivo...</label>
                                       </div> --}}
                                    </div>
                                    <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG. Máx: 10MB.</small>
                                    @error('foto')
                                       <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    <div class="row mt-3" style="justify-content: center;">
                                       {{-- Ícono por defecto (visible al principio) --}}
                                       <div id="icono-placeholder" class="text-center" style="padding: 20px;">
                                          <i class="fas fa-camera fa-4x text-muted"></i>
                                          <p class="text-muted small mt-2">Sin foto seleccionada</p>
                                       </div>
                                       <img id="preview" src="#" alt="Vista previa de la Foto" style="display: none; max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #ddd; padding: 5px;">
                                    </div>
                                    {{-- <div class="row" style="justify-content: space-evenly">
                                    </div> --}}
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     {{-- mensaje de datos con * abligatorio --}}
                     <div class="alert alert-dismissible fade show" style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.3); color: #721c24;" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        ( <strong> * </strong> ) Indica que el campo es obligatorio.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>
                     <hr>
                     <div class="form-group" style="margin-bottom: 0px;">
                           <a href=" {{ url('/admin/alumnos') }} " class="btn btn-secondary">
                              <i class="fas fa-arrow-left mr-2"></i>
                              Cancelar
                           </a>

                           <button type="submit" class="btn btn-primary float-right">
                              Siguiente
                              <i class="fas fa-arrow-right ml-2"></i>
                           </button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@stop

@section('css')
   <style>
      
   </style>
@stop

@section('js')
   <script>
      $('#calendario_vacunacion').on('change', function() {
         var fileName = $(this).val().split('\\').pop();
         
        $('#nombreCalendario_vacunacion').addClass('selected').val(fileName);
      });

      $('#certificado_discapacidad').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

         // $(this).next('.custom-file-label').addClass("selected").html(fileName);
        $('#nombreCertificado_discapacidad').addClass('selected').val(fileName);
      });

      $('#otros_documentos').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

        $('#nombreOtros_documentos').addClass('selected').val(fileName);
      });

      $('#foto').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

        $('#nombrefoto').addClass('selected').val(fileName);
      });

      // Visualizacion de la imagen
      function previewImage(event) {
         const input = event.target;
         const file = input.files[0];

         const imgPreview = document.getElementById('preview');
         const icono = document.getElementById('icono-placeholder');

         if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
               // Le pasamos la imagen al src
               imgPreview.src = e.target.result;
               
               // Mostramos la imagen y ocultamos el ícono
               imgPreview.style.display = 'block';
               icono.style.display = 'none';
            }
            reader.readAsDataURL(file);
         } else {
            // Si el usuario cancela la selección, volvemos al ícono
            imgPreview.src = '#';
            imgPreview.style.display = 'none';
            icono.style.display = 'block';
         }
      }

   </script>   
@stop