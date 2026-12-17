@extends('adminlte::page')

@section('title', 'Super Aula | Personal crear')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/personal') }} ">Personal</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Creación de Personal</a></li>
        </ol>
    </nav>
@stop

@section('content')
   <div class="row">
      <div class="col-md-12">
         <div class="card card-outline card-primary">
            <div class="card-header">
               <h3 class="card-title">Informacion Personal</h3>
            </div>
            <div class="card-body">
               <form action=" {{ url('/admin/personal/create') }} " method="POST" enctype="multipart/form-data">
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
                                          <span class="input-group-text">
                                             <i class="fas fa-keyboard"></i>
                                          </span>
                                    </div>
                                    <input type="text" class="form-control text-capitalize"
                                          placeholder="Ingrese el nombre" value="{{ old('nombre') }}"
                                          name="nombre" required>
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
                                    <input type="text" class="form-control text-capitalize"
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
                                 <label for="">Sexo <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-venus-mars"></i>
                                          </span>
                                    </div>
                                    <select class="form-control" name="genero" required>
                                          <option value="">Selecione un Sexo...</option>
                                          <option value="masculino" {{ old('genero') == 'masculino' ? 'selected' : '' }} > Masculino </option>
                                          <option value="femenino" {{ old('genero') == 'femenino' ? 'selected' : '' }} > Femenino </option>
                                          <option value="Otro" {{ old('genero') == 'Otro' ? 'selected' : '' }} > Otro </option>
                                    </select>
                                 </div>
                                 @error('genero')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="">Direccion <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-map-marker"></i>
                                          </span>
                                    </div>
                                    <input type="text" class="form-control"
                                          placeholder="Ingrese la direccion" value="{{ old('direccion') }}"
                                          name="direccion" required>
                                 </div>
                                 @error('direccion')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="">Correo <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-envelope"></i>
                                          </span>
                                    </div>
                                    <input type="email" class="form-control"
                                          placeholder="Ingrese el correo" value="{{ old('correo') }}"
                                          name="correo" required>
                                 </div>
                                 @error('correo')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                        </div>
                        <div class="row">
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
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="">Telefono <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-phone"></i>
                                          </span>
                                    </div>
                                    <input type="number" class="form-control"
                                          placeholder="Ingrese el telefono" value="{{ old('telefono') }}"
                                          name="telefono" required>
                                 </div>
                                 @error('telefono')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="">Rol Personal <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-tags"></i>
                                          </span>
                                    </div>
                                    <select class="form-control" name="rol" required>
                                          <option value="">Selecione una Rol...</option>
                                          @foreach($roles as $rol)
                                             <option value="{{ $rol->name }}" {{ old('rol') == $rol->name ? 'selected' : '' }} >
                                                {{ $rol->name }}
                                             </option>
                                          @endforeach
                                    </select>
                                 </div>
                                 @error('rol')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                        </div>
                        <hr>
                        <div class="row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="">Titulo, Formacion<b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-paste"></i>
                                          </span>
                                    </div>
                                    <input type="text" class="form-control text-capitalize"
                                          placeholder="Ingrese formacion"
                                          value="{{ old('formacion') }}" name="formacion" required>
                                 </div>
                                 @error('formacion')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="">Institucion <b class="text-danger">*</b> </label>
                                 <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                          <span class="input-group-text">
                                             <i class="fas fa-university"></i>
                                          </span>
                                    </div>
                                    <input type="text" class="form-control text-capitalize"
                                          placeholder="Ingrese institucion"
                                          value="{{ old('institucion') }}" name="institucion" required>
                                 </div>
                                 @error('institucion')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="archivo">Documentacion <b class="text-danger">*</b></label>
                                 <div class="input-group">
                                    {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                    <input type="file" class="d-none" id="archivo" name="archivo" accept="application/pdf" title="Seleccione para Cambiar">

                                    {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                    <input type="text" class="form-control bg-white" id="nombreArchivo" placeholder="Seleccionar archivo..." readonly>
                                    
                                    {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                    <div class="input-group-prepend">
                                       <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('archivo').click();" title="Seleccione para Cambiar">
                                          Cargar...
                                       </button>
                                    </div>
                                    {{-- <div class="custom-file">
                                       <input style="cursor: pointer;"  type="file" class="custom-file-input" id="archivo" name="archivo" required accept="application/pdf">
                                       <label class="custom-file-label" for="archivo">Seleccionar archivo...</label>
                                    </div> --}}
                                 </div>
                                 <small class="text-muted">Formatos permitidos: PDF, WORD, PNG. Máx: 5MB.</small>
                                 @error('archivo')
                                    <small class="text-danger">{{ $message }}</small>
                                 @enderror
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           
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
                     <a href=" {{ url('/admin/personal') }} " class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancelar
                     </a>

                     <button type="submit" class="btn btn-primary float-right">Guardar</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script>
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

      $('#archivo').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

         $('#nombreArchivo').addClass('selected').val(fileName);
      });

      $('#foto').on('change', function() {
         var fileName = $(this).val().split('\\').pop();

         $('#nombrefoto').addClass('selected').val(fileName);
      });
    </script>
@stop
