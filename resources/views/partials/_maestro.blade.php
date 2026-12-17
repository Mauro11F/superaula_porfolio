<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="row mb-3 pt-3">
        <div class="col-12">
            <h4>
                <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>
                Mi panel docente
            </h4>
            <p class="text-muted mb-0">
                Resumen de tus designaciones y seguimiento pedagógico.
            </p>
        </div>
    </div>

    {{-- Indicadores --}}
    <div class="row">

        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ ($misDesignaciones ?? collect())->count() }}</h3>
                    {{-- <h3>{{ $misDesignaciones->count() ?? 0 }}</h3> --}}
                    <p>Mis designaciones</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chalkboard"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalAlumnosCargo ?? 0 }}</h3>
                    <p>Alumnos a mi cargo</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3>{{ $totalInformes ?? 0 }}</h3>
                    <p>Informes pedagógicos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                {{-- <a href="#" class="small-box-footer">
                    Ver mis informes <i class="fas fa-arrow-circle-right"></i>
                </a> --}}
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Mis designaciones --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chalkboard-teacher mr-1"></i>
                        Mis designaciones
                    </h3>
                </div>

                <div class="card-body" style="max-height: 220px; overflow-y: auto;">
                    @forelse(($misDesignaciones ?? collect()) as $designacion)
                        <div class="info-box">
                            <span class="info-box-icon bg-info">
                                <i class="fas fa-book"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">
                                    {{ $designacion->curso->nombreCurso ?? 'Curso sin especificar' }}
                                </span>

                                <span class="info-box-number">
                                    {{ $designacion->materia->nombreMateria ?? 'Materia sin especificar' }}
                                </span>

                                <small class="text-muted">
                                    Ciclo:
                                    {{ $designacion->cohorte->CicloLectivo ?? '—' }}
                                    |
                                    Turno:
                                    {{ $designacion->turno ?? '—' }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                            <p class="mb-0">
                                No tenés designaciones registradas.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Informes recientes --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt mr-1"></i>
                        Mis informes pedagógicos recientes
                    </h3>
                    <div class="card-tools">
                        <a href="#" class="btn btn-tool">
                            Ver todos <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive p-0" style="max-height: 220px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Período</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse(($informesRecientes ?? collect()) as $informe)
                                <tr>
                                    <td>
                                        {{ $informe->matricula->alumno->persona->nombre ?? 'Alumno' }}
                                    </td>
                                    <td>
                                        @if($informe->periodo == '1')
                                            1° Trimestre (Marzo - Mayo)
                                        @elseif($informe->periodo == '2')
                                            2° Trimestre (Junio - Agosto)
                                        @elseif($informe->periodo == '3')
                                            3° Trimestre (Septiembre - Diciembre)
                                        @endif
                                    </td>
                                    <td>
                                        @switch($informe->estadoProgreso)
                                            @case('progreso_favorable')
                                                <span class="badge badge-success">
                                                    Progreso favorable
                                                </span>
                                                @break

                                            @case('en_desarrollo')
                                                <span class="badge badge-info">
                                                    En desarrollo
                                                </span>
                                                @break

                                            @case('requiere_acompanamiento')
                                                <span class="badge badge-warning">
                                                    Requiere acompañamiento
                                                </span>
                                                @break

                                            @default
                                                <span class="badge badge-secondary">
                                                    Sin estado
                                                </span>
                                        @endswitch
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Todavía no registraste informes pedagógicos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- <div class="card-footer text-center">
                    <a href="#" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i>
                        Crear informe pedagógico
                    </a>
                </div> --}}
            </div>
        </div>

    </div>

    {{-- Recordatorio --}}
    <div class="callout callout-info">
        <h5>
            <i class="fas fa-lightbulb mr-1"></i>
            Seguimiento pedagógico
        </h5>
        Recordá mantener actualizados los informes de los alumnos
        correspondientes a tus propias designaciones.
    </div>

</div>
