@extends('adminlte::page')

@section('title', 'Super Aula | Historial Pedagógico')

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('informes.todos.alumnos') }}">Historial de Alumnos</a></li>
            <li class="breadcrumb-item active">Informes de {{ $alumno->persona->nombre }}</li>
        </ol>
    </nav>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                {{-- CABECERA CON DATOS DEL ALUMNO --}}
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        Historial Pedagógico - Información del Alumno
                    </h3>
                </div>
                
                <div class="card-body">
                    {{-- Ficha rápida del alumno --}}
                    <div class="row mb-4 p-3 bg-light rounded align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="{{ Storage::url($alumno->persona->foto) }}" class="rounded img-thumbnail" style="max-height: 100px;">
                        </div>
                        <div class="col-md-10">
                            <h5 class="font-weight-bold text-dark mb-2">{{ $alumno->persona->nombre }} {{ $alumno->persona->apellido }}</h5>
                            <div class="row text-muted">
                                <div class="col-md-4"><b>DNI:</b> {{ $alumno->persona->dni }}</div>
                                <div class="col-md-4"><b>Estado:</b> {{ ucfirst($alumno->persona->estado) }}</div>
                                <div class="col-md-4"><b>Informes Totales:</b> {{ $informes->count() }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- TRAYECTORIA E INFORMES --}}
                    <div class="row">
                        {{-- PANEL IZQUIERDO: TRAYECTORIA --}}
                        {{-- <div class="col-lg-7">
                            <div class="card card-outline card-primary h-100">

                                <div class="card-header">
                                    <h3 class="card-title font-weight-bold">
                                        <i class="fas fa-stream mr-2"></i>
                                        Trayectoria pedagógica
                                    </h3>
                                </div>

                                <div class="card-body">

                                    @forelse($alumno->matricula->groupBy(function($matricula) {
                                        return $matricula->cohorte->CicloLectivo;
                                    })->sortKeysDesc() as $ciclo => $matriculas)

                                        <div class="mb-4">
                                            
                                            <h5 class="font-weight-bold text-primary border-bottom pb-2">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                Ciclo lectivo {{ $ciclo }}
                                            </h5>

                                            @foreach($matriculas->groupBy('fkCurso') as $cursoMatriculas)
                                                @php
                                                    $primeraMatricula = $cursoMatriculas->first();
                                                @endphp
                                                
                                                <div class="bg-light rounded p-3 mb-3">
                                                    <div class="mb-3">
                                                        <span class="font-weight-bold text-dark">
                                                            <i class="fas fa-book-open mr-1"></i>
                                                            {{ $primeraMatricula->curso->nombre }}
                                                        </span>

                                                        <span class="badge badge-secondary ml-2">
                                                            {{ ucfirst($primeraMatricula->turno) }}
                                                        </span>
                                                    </div>

                                                    @foreach($cursoMatriculas as $matricula)

                                                        <button type="button"
                                                                class="btn btn-light border btn-block text-left mb-2 materia-item"
                                                                data-matricula="{{ $matricula->id }}"
                                                                data-materia="{{ $matricula->materia->nombre }}"
                                                                data-curso="{{ $primeraMatricula->curso->nombre }}"
                                                                data-ciclo="{{ $ciclo }}">

                                                            <div class="d-flex justify-content-between align-items-center">

                                                                <div>
                                                                    <i class="fas fa-book text-primary mr-2"></i>
                                                                    <span class="font-weight-bold">
                                                                        {{ $matricula->materia->nombre }}
                                                                    </span>
                                                                </div>

                                                                <span class="badge badge-info">
                                                                    {{ $matricula->informesPedagogicos->count() }}
                                                                    informes
                                                                </span>

                                                            </div>
                                                        </button>

                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                                            <p>No hay trayectoria pedagógica disponible.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div> --}}

                        {{-- PANEL IZQUIERDO: TRAYECTORIA --}}
                        <div class="col-lg-8">
                            <div class="card card-outline card-info h-100">

                                <div class="card-header">
                                    <h3 class="card-title font-weight-bold">
                                        <i class="fas fa-stream mr-2"></i>
                                        Trayectoria pedagógica
                                    </h3>
                                </div>

                                <div class="card-body" style="height: 420px; overflow-y: auto;">

                                    @forelse($matriculasPorCiclo as $ciclo => $matriculas)

                                        @php
                                            // Agrupamos por curso y turno para evitar mezclar contextos.
                                            $cursos = $matriculas->groupBy(function ($matricula) {
                                                return $matricula->fkCurso . '-' . $matricula->turno;
                                            });

                                            // Identificador único para cada desplegable.
                                            $collapseId = 'ciclo-' . $loop->index;
                                        @endphp

                                        {{-- CICLO LECTIVO DESPLEGABLE --}}
                                        <div class="card card-outline mb-3">
                                            <div class="card-header p-0">
                                                <h5 class="mb-0">

                                                    <button class="btn btn-link btn-block text-left p-3 text-primary font-weight-bold"
                                                            type="button"
                                                            data-toggle="collapse"
                                                            data-target="#{{ $collapseId }}"
                                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                            aria-controls="{{ $collapseId }}">

                                                        <i class="fas fa-calendar-alt mr-2"></i>
                                                            Ciclo lectivo {{ $ciclo }}
                                                        <span class="badge badge-info ml-2">
                                                            {{ $matriculas->count() }} materias
                                                        </span>
                                                        <i class="fas fa-chevron-down float-right mt-1"></i>
                                                    </button>
                                                </h5>
                                            </div>

                                            {{-- CONTENIDO DEL CICLO --}}
                                            <div id="{{ $collapseId }}"
                                                class="collapse {{ $loop->first ? 'show' : '' }}">
                                                <div class="card-body">
                                                    @foreach($cursos as $cursoMatriculas)
                                                        @php
                                                            $primeraMatricula = $cursoMatriculas->first();
                                                        @endphp

                                                        {{-- CURSO --}}
                                                        {{-- podriamos preguntar si ese curso es Taller creamos una tarjeta nueva
                                                        com un curso diferente --}}
                                                        <div class="bg-light rounded p-3 mb-3">
                                                            <div class="mb-3">
                                                                <span class="font-weight-bold text-dark">
                                                                    <i class="fas fa-book-open mr-1"></i>
                                                                    {{ $primeraMatricula->curso->nombreCurso }}
                                                                </span>

                                                                <span class="badge badge-secondary ml-2">
                                                                    {{ ucfirst($primeraMatricula->turno) }}
                                                                </span>

                                                            </div>
                                                            {{-- MATERIAS --}}
                                                            @foreach($cursoMatriculas as $matricula)

                                                                <button type="button"
                                                                        class="btn btn-light border btn-block text-left mb-2 materia-item"
                                                                        data-matricula="{{ $matricula->id }}"
                                                                        data-materia="{{ $matricula->materia->nombreMateria }}"
                                                                        data-curso="{{ $primeraMatricula->curso->nombreCurso }}"
                                                                        data-ciclo="{{ $ciclo }}">

                                                                    <div class="d-flex justify-content-between align-items-center">

                                                                        <div>
                                                                            <i class="fas fa-book text-primary mr-2"></i>

                                                                            <span class="font-weight-bold">
                                                                                {{ $matricula->materia->nombreMateria }}
                                                                            </span>
                                                                        </div>

                                                                        <span class="badge badge-info">
                                                                            {{ $matricula->informesPedagogicos->count() }}
                                                                            informes
                                                                        </span>

                                                                    </div>

                                                                </button>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-5">
                                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                                            <p>No hay trayectoria pedagógica disponible.</p>
                                        </div>

                                    @endforelse

                                </div>
                            </div>
                        </div>


                        {{-- PANEL DERECHO: INFORMES DE LA MATERIA --}}
                        <div class="col-lg-4">
                            <div class="card card-outline card-success" style="margin-bottom: 0;">

                                <div class="card-header">
                                    <h3 class="card-title font-weight-bold">
                                        <i class="fas fa-file-alt mr-2"></i>
                                        Informes pedagógicos
                                    </h3>
                                </div>

                                <div class="card-body" id="panel-informes" style="max-height: 450px; overflow-y: auto;">
                                    {{-- ESTADO INICIAL --}}
                                    <div class="text-center text-muted py-5" id="mensaje-inicial">
                                        <i class="fas fa-hand-pointer fa-3x mb-3"></i>
                                        <h5>Seleccioná una materia</h5>
                                        <p>
                                            Elegí una materia de la <b>trayectoria</b> para consultar
                                            sus informes pedagógicos.
                                        </p>
                                    </div>
                                    {{-- CONTENIDO DE LA MATERIA SELECCIONADA --}}
                                    <div id="contenido-informes" class="d-none">
                                        <h5 class="font-weight-bold text-dark" id="titulo-materia"></h5>

                                        <p class="text-muted small mb-3" id="subtitulo-materia"></p>

                                        <div id="lista-informes"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('informes.todos.alumnos') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Volver al Listado de Alumnos
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal para ver vista del informe pedagógico --}}
    <div class="modal fade" id="modalInforme" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-alt mr-2"></i>
                        Informe pedagógico
                    </h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body" id="contenido-modal-informe">
                    <div class="text-center py-5">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Cargando informe...</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        @media print {
            /* 1. Ocultamos todo el body */
            body {
            background-color: white !important;
            }
            body * {
                visibility: hidden;
            }
            .modal {
                position: static !important;
                overflow: visible !important;
            }
            .modal-dialog {
                margin-top: -1000px !important;
                max-width: 100% !important;
            }
            
            #contenido-a-imprimir, #contenido-a-imprimir * {
                visibility: visible;
            }

            #contenido-a-imprimir {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 0; /* Le sacamos el padding para que use todo el ancho */
                margin: 0;
                background-color: white;
                font-size: 12pt; /* Tamaño de letra estándar para imprimir */
            }

            .card-footer, .btn {
                display: none !important;
            }
            #archivos_adjuntos {
                display: none !important;
            }
        }
    </style>
@stop


@section('js')
    <script>

        const informesPorMatricula = @json($informesPorMatricula);

        // Seleccionar materia
        $('.materia-item').on('click', function() {

            const boton = $(this);

            const matriculaId = boton.data('matricula');
            const materia = boton.data('materia');
            const curso = boton.data('curso');
            const ciclo = boton.data('ciclo');

            // Marcar materia seleccionada
            $('.materia-item')
                .removeClass('border-primary bg-primary text-white');

            boton.addClass('border-primary bg-primary text-white');

            // Mostrar panel de informes
            $('#mensaje-inicial').addClass('d-none');
            $('#contenido-informes').removeClass('d-none');

            $('#titulo-materia').text(materia);
            $('#subtitulo-materia').text(curso + ' · Ciclo ' + ciclo);

            const informes = informesPorMatricula[matriculaId] || [];

            let html = '';

            if (informes.length === 0) {

                html = `
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-folder-open fa-2x mb-2"></i>
                        <p>Esta materia todavía no tiene informes.</p>
                    </div>
                `;

            } else {

                informes.forEach(function(informe) {

                    let estado = informe.estado || 'Sin estado';
                    let color = 'secondary';

                    if (estado === 'progreso_favorable') {
                        color = 'success';
                    } else if (estado === 'en_desarrollo') {
                        color = 'info';
                    } else if (estado === 'requiere_acompanamiento') {
                        color = 'warning';
                    }

                    html += `
                        <div class="card card-light card-outline mb-3">
                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Informe pedagógico</strong>
                                    <span class="badge badge-${color}">
                                        ${estado.replaceAll('_', ' ')}
                                    </span>
                                </div>

                                <p class="text-muted small mb-1">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    ${informe.fecha}
                                </p>

                                <p class="text-muted small mb-3">
                                    <i class="fas fa-user-tie mr-1"></i>
                                    ${informe.docente}
                                </p>

                                <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-block"
                                        onclick="verInforme(${informe.id})">
                                    <i class="fas fa-eye mr-1"></i>
                                    Ver registro
                                </button>

                            </div>
                        </div>
                    `;
                });
            }
            $('#lista-informes').html(html);
        });
        // Abrir detalle del informe
        function verInforme(id) {

            $('#contenido-modal-informe').html(`
                <div class="text-center py-5">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-2">Cargando informe...</p>
                </div>
            `);

            $('#modalInforme').modal('show');
            
            $.ajax({
                url: "{{ url('/admin/misCursos/informe') }}/" + id,
                method: 'GET',
                success: function(response) {
                    $('#contenido-modal-informe').html(response);
                },
                error: function() {
                    $('#contenido-modal-informe').html(`
                        <div class="alert alert-danger mb-0">
                            No se pudo cargar el informe pedagógico.
                        </div>
                    `);
                }
            });

            // console.log('Ver informe:', id);
        }



    </script>
@stop