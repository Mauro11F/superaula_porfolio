@extends('adminlte::page')

@section('title', 'Espacio de trabajo')

@section('content_header')
    @role('Directora|Secretaria')
        {{-- <div class="d-flex justify-content-between align-items-center">
            <h1 class="font-weight-bold text-dark"><i class="fas fa-home mr-2"></i> Inicio</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-home text-primary mr-1"></i> Inicio</a></li>
                </ol>
            </nav>
        </div> --}}
    @endrole
@stop

@section('content')

    @role('Directora|Secretaria')
        @include('partials._administrativo')
    @endrole

    @role('Coordinadora')
        @include('partials._coordinacion')
    @endrole

    @role('Maestro')
        @include('partials._maestro')
    @endrole

@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop