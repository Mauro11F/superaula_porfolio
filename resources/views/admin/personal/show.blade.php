@extends('adminlte::page')

@section('title', 'Super Aula | Ver el Personal')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href=" {{ url('/admin') }} ">Inicio</a></li>
            <li class="breadcrumb-item"><a href=" {{ url('/admin/personal') }} ">Personal</a></li>
            <li class="breadcrumb-item active" aria-current="page"><a>Informacion del Personal</a></li>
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
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Nombre:</label>
                                        <p> Mauro Franco </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">DNI: </label>
                                        <p> 12345678 </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Telefono: </label>
                                        <p> 54-123456789 </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Estado: </label>
                                        <div class="">
                                            <p class="badge bg-success" > Activo </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Direccion :</label>
                                        <p> Calle Falsa 123 </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Correo: </label>
                                        <p> mauro@gmail.com </p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Fecha de Alta: </label>
                                            <p> 01/01/2020 </p>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Rol Asignado </label>
                                        <p> Maestra/tro </p>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Ultima Modificacion: </label>
                                                <p> 01/01/2020 </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Modificado por: </label>
                                                <b><p class="text-primary" > Nombre Directora </p></b>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Titulo, Formacion</label>
                                        <p> Licenciado en Educacion </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Institucion </label>
                                        <p> Universidad de Buenos Aires </p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Documentacion: </label>
                                        <div class="d-flex">
                                            <div class="text-center mr-2">
                                                <a href="{{ asset('storage/archivos/00 Modelado del proyecto.pdf') }}" target="_blank" class="text-decoration-none">
                                                    <span class="bg-danger text-white p-3 rounded d-inline-block">
                                                        <i class="fas fa-file-pdf fa-lg"></i>
                                                    </span>
                                                    <small class="d-block text-muted mt-1">diploma educativo.pdf</small>
                                                </a>
                                            </div>
                                            <div class="text-center mr-2">
                                                <a href="{{ asset('storage/archivos/00 Modelado del proyecto.pdf') }}" target="_blank" class="text-decoration-none">
                                                    <span class="bg-danger text-white p-3 rounded d-inline-block">
                                                        <i class="fas fa-file-pdf fa-lg"></i>
                                                    </span>
                                                    <small class="d-block text-muted mt-1">constancia de estudio.pdf</small>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="Imagen">Foto del Personal</b>
                                        </label>
                                        <div class="row" style="justify-content: space-evenly">
                                            <img src="https://i.pravatar.cc/300" alt="Imagen del personal"
                                                style="max-width: 100%; max-height: 300px; margin-top: 20px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <a href=" {{ url('/admin/personal') }} " class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Volver
                        </a>
                    </div>
                    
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
        // console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop
