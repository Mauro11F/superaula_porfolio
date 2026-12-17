@extends('adminlte::page')

@section('title', 'Super Aula | Personal editar')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/personal') }} ">Personal</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Editar Personal</a></li>
        </ol>
    </nav>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Informacion de Personal</h3>
            </div>
            <div class="card-body">
                <form action=" {{ url('/admin/personal/'. $datosPersonal->id) }} " method="POST" enctype="multipart/form-data">
                    {{-- Agregar enctype para manejar archivos --}}
                    @csrf
                    @method('PUT')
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
                                        <input type="text" class="form-control text-capitalize"
                                                placeholder="Ingrese el nombre" value="{{ old('nombre', $datosPersonal->persona->nombre) }}"
                                                name="nombre" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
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
                                            <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
                                        </div>
                                        <input type="text" class="form-control text-capitalize"
                                                placeholder="Ingrese el apellido" value="{{ old('apellido', $datosPersonal->persona->apellido) }}"
                                                name="apellido" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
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
                                                <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                            </div>
                                        @if ($datosPersonal->persona->estado == 'inactivo')
                                            <select class="form-control text-capitalize" disabled>
                                                <option> {{ $datosPersonal->persona->genero }} </option>
                                            </select>
                                            <input type="hidden" name="genero" value="{{ $datosPersonal->persona->genero }}">
                                        @else
                                            <select class="form-control" name="genero" required>
                                                <option value="">Selecione un Sexo...</option>
                                                <option value="masculino" {{ old('genero', $datosPersonal->persona->genero) == 'masculino' ? 'selected' : '' }} > Masculino </option>
                                                <option value="femenino" {{ old('genero', $datosPersonal->persona->genero) == 'femenino' ? 'selected' : '' }} > Femenino </option>
                                                <option value="Otro" {{ old('genero', $datosPersonal->persona->genero) == 'Otro' ? 'selected' : '' }} > Otro </option>
                                            </select>
                                        @endif
                                        </div>
                                        @error('genero')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-{{$datosPersonal->persona->estado == 'activo' ? '6' : '4'}}">
                                    <div class="form-group">
                                        <label for="">Direccion <b class="text-danger">*</b> </label>
                                        <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-map-marker"></i></span>
                                        </div>
                                        <input type="text" class="form-control"
                                                placeholder="Ingrese la direccion" value="{{ old('direccion', $datosPersonal->direccion ) }}"
                                                name="direccion" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                                        </div>
                                        @error('direccion')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-{{$datosPersonal->persona->estado == 'activo' ? '6' : '4'}}">
                                    <div class="form-group">
                                        <label for="">Correo <b class="text-danger">*</b> </label>
                                        <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input type="email" class="form-control"
                                                placeholder="Ingrese el correo" value="{{ old('correo', $datosPersonal->email) }}"
                                                name="correo" required >
                                        </div>
                                        @error('correo')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                @if ($datosPersonal->persona->estado == 'inactivo')
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Estado <b class="text-danger">*</b> </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                            </div>
                                                <select class="form-control" name="estado" required>
                                                    <option value="inactivo" {{ old('estado', $datosPersonal->persona->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                                    <option value="activo" {{ old('estado', $datosPersonal->persona->estado) == 'activo' ? 'selected' : '' }}>Reactivar (Activo)</option>
                                                </select>
                                        </div>
                                        @error('estado')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                @endif
                                
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">DNI <b class="text-danger">*</b> </label>
                                        <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input type="text" class="form-control"
                                                placeholder="Ingrese el dni" value="{{ old('dni', $datosPersonal->persona->dni) }}"
                                                name="dni" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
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
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="text" class="form-control"
                                                placeholder="Ingrese el telefono" value="{{ old('telefono', $datosPersonal->telefono) }}"
                                                name="telefono" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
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
                                        @if ($datosPersonal->persona->estado == 'inactivo')
                                            <select class="form-control text-capitalize" disabled>
                                                <option> {{ $datosPersonal->user->getRoleNames()->first() }} </option>
                                            </select>
                                            <input type="hidden" name="rol" value="{{ $datosPersonal->user->getRoleNames()->first() }}">
                                        @else
                                            <select class="form-control" name="rol" required>
                                                <option value="">Selecione una Rol...</option>
                                                @foreach($roles as $rol)
                                                    <option value="{{ $rol->name }}" {{ old('rol', $datosPersonal->user->getRoleNames()->first()) == $rol->name ? 'selected' : ''}} >
                                                    {{ $rol->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif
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
                                            <span class="input-group-text"><i class="fas fa-paste"></i></span>
                                        </div>
                                        <input type="text" class="form-control text-capitalize"
                                            placeholder="Ingrese formacion o Titulo"
                                            value="{{ old('titulo', $datosPersonal->formaciones->first()?->titulo) }}" name="titulo" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                                        </div>
                                        @error('titulo')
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
                                            value="{{ old('institucion', $datosPersonal->formaciones->first()?->institucion) }}" name="institucion" required {{ $datosPersonal->persona->estado == 'inactivo' ? 'readonly' : '' }}>
                                        </div>
                                        @error('institucion')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        @php
                                            $tieneArchivo = $datosPersonal?->formaciones?->first()?->archivo != null;
                                        @endphp
                                        <label for="archivo">Documentacion</label>
                                        <div class="input-group">
                                            {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                            <input type="file" class="d-none" id="archivo" name="archivo" accept="application/pdf, doc, docx" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }}>

                                            {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                            <input type="text" class="form-control bg-white" id="nombreArchivo" placeholder="{{ $tieneArchivo ? 'Documento Cargado' : 'Seleccionar archivo...' }}" readonly>
                                            
                                            {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                            <div class="input-group-prepend">
                                                <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('archivo').click();" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }} title="Seleccione para Cambiar">
                                                    Cargar...
                                                </button>
                                            </div>
                                            {{-- <div class="custom-file">
                                                <input style="cursor: pointer;"  type="file" class="custom-file-input" id="archivo" name="archivo" accept="application/pdf" title="Seleccione para Cambiar" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="archivo">
                                                    {{ $tieneArchivo ? 'Documento Cargado(Seleccione para cargar)' : 'Seleccionar archivo...' }}
                                                </label>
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
                                        @php
                                            // Verificamos si existe una foto guardada
                                            $tieneFoto = $datosPersonal?->persona?->foto != null;
                                        @endphp
                                        <label for="foto">Foto del Alumno </label>
                                        <div class="input-group">
                                            {{-- 1. Input oculto (el que realmente sube la foto) --}}
                                            <input type="file" class="d-none" id="foto" name="foto" accept="image/*" onchange="previewImage(event)" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }}>

                                            {{-- 3. Input de texto falso para mostrar el nombre (solo visual) --}}
                                            <input type="text" class="form-control bg-white" id="nombrefoto" placeholder="{{ $tieneFoto ? 'Foto Cargada' : 'Seleccionar archivo...' }}" readonly>
                                            
                                            {{-- 2. Botón personalizado que dice "Buscar..." --}}
                                            <div class="input-group-prepend">
                                                <button class="btn btn-primary rounded-right" type="button" onclick="document.getElementById('foto').click();" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }} title="Seleccione para Cambiar">
                                                    Cargar...
                                                </button>
                                            </div>
                                        </div>
                                        {{-- <label for="foto">Foto del Personal <b class="text-danger">*</b></label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input style="cursor: pointer;" type="file" class="custom-file-input" id="foto" name="foto" accept="image/*" onchange="previewImage(event)" title="Seleccione para Cambiar" {{ $datosPersonal->persona->estado == 'inactivo' ? 'disabled' : '' }}>
                                                <label class="custom-file-label" for="foto">
                                                    {{ $tieneFoto ? 'Foto Cargada(Seleccione para cargar)' : 'Seleccionar archivo...' }}
                                                </label>
                                            </div>
                                        </div> --}}
                                        <small class="text-muted">Formatos permitidos: JPG, JPEG, PNG. Máx: 10MB.</small>
                                        @error('foto')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                        <div class="row mt-3" style="justify-content: center;">
                                        {{-- Ícono por defecto (se oculta si ya hay foto) --}}
                                            <div id="icono-placeholder" class="text-center" style="padding: 20px; {{ $tieneFoto ? 'display: none;' : '' }}">
                                                <i class="fas fa-camera fa-4x text-muted"></i>
                                                <p class="text-muted small mt-2">Sin foto seleccionada</p>
                                            </div>
                                            {{-- imagen se muestra si ya hay imagen guardada --}}
                                            <img id="preview" src="{{ $tieneFoto ? Storage::url($datosPersonal->persona->foto) : '#' }}"
                                             alt="Vista previa de la Foto"
                                              style="{{ $tieneFoto ? 'display: block;' : 'display: none;' }} max-width: 100%; max-height: 225px; border-radius: 8px; border: 1px solid #ddd; padding: 5px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group" style="margin-bottom: 0px;">
                        <a href=" {{ url('/admin/personal') }} " class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Cancelar
                        </a>

                        <button type="submit" class="btn btn-warning float-right">Guardar Cambios</button>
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

        //  $(this).next('.custom-file-label').addClass("selected").html(fileName);
        $('#nombreArchivo').addClass('selected').val(fileName);
      });

      $('#foto').on('change', function() {
        var fileName = $(this).val().split('\\').pop();

        $('#nombrefoto').addClass('selected').val(fileName);
      });
    </script>
@stop