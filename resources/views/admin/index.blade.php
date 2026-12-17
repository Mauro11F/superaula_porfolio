@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Bienvenido al panel de administración.</p>
    <hr>

    {{-- <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/categorias') }} ">
                    <span class="info-box-icon bg-info">
                        <img src="{{ url('/img/lista.gif') }}" alt="Categoria">
                    </span>
                </a>
    
                <div class="info-box-content">
                    <span class="info-box-text">Categorias</span>
                    <span class="info-box-number"> {{ $totalCategorias }} registros </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/sucursales') }} ">
                    <span class="info-box-icon bg-info">
                        <img src="{{ url('/img/edificio.gif') }}" alt="Sucursales">
                    </span>
                </a>
    
                <div class="info-box-content">
                    <span class="info-box-text">Sucursales</span>
                    <span class="info-box-number"> {{ $totalSucursales }} registros </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/productos') }} ">
                    <span class="info-box-icon bg-info">
                        <img src="{{ url('/img/caja.gif') }}" alt="Productos">
                    </span>
                </a>
    
                <div class="info-box-content">
                    <span class="info-box-text">Productos</span>
                    <span class="info-box-number"> {{ $totalProductos }} registros </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/proveedors') }} ">
                    <span class="info-box-icon bg-info">
                        <img src="{{ url('/img/camion.gif') }}" alt="Proveedores">
                    </span>
                </a>
    
                <div class="info-box-content">
                    <span class="info-box-text">Proveedores</span>
                    <span class="info-box-number"> {{ $totalProveedores }} registros </span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
    </div> --}}

@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script>
        console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop
