<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="row mb-3 pt-3">
        <div class="col-12">
            <h4>
                <i class="fas fa-user-graduate text-success mr-2"></i>
                Panel de coordinación
            </h4>
            <p class="text-muted mb-0">
                Seguimiento de alumnos, tutores y documentación.
            </p>
        </div>
    </div>

    {{-- Indicadores --}}
    <div class="row">

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalAlumnos ?? 0 }}</h3>
                    <p>Alumnos registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <a href="admin/alumnos" class="small-box-footer">
                    Ver alumnos <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalMatriculas ?? 0 }}</h3>
                    <p>Matrículas registradas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <a href="admin/matricula" class="small-box-footer">
                    Ver matrículas <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totalTutores ?? 0 }}</h3>
                    <p>Tutores registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-friends"></i>
                </div>
                <a href="admin/alumnos" class="small-box-footer">
                    Ver tutores <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3>{{ $totalRegistrosMedicos ?? 0 }}</h3>
                    <p>Documentos médicos</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <a href="admin/alumnos" class="small-box-footer">
                    Ver documentación <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Últimos alumnos incorporados --}}
        <div class="col-lg-7">
            <div class="card" style="max-height: 240px;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-1"></i>
                        Últimos alumnos registrados
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Fecha de alta</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($ultimosAlumnos ?? collect()) as $alumno)
                                <tr>
                                    <td>
                                        {{ $alumno->persona->apellido ?? '' }},
                                        {{ $alumno->persona->nombre ?? 'Sin nombre' }}
                                    </td>
                                    <td>
                                        {{ optional($alumno->created_at)->format('d/m/Y') ?? '—' }}
                                    </td>
                                    <td>
                                        <span class="badge badge-success">
                                            Registrado
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay alumnos recientes para mostrar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Accesos rápidos --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt mr-1"></i>
                        Accesos rápidos
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row text-center">

                        <div class="col-6 mb-3">
                            <a href="#" class="btn btn-app w-100">
                                <i class="fas fa-user-graduate"></i>
                                Gestionar alumnos
                            </a>
                        </div>

                        <div class="col-6 mb-3">
                            <a href="#" class="btn btn-app w-100">
                                <i class="fas fa-user-friends"></i>
                                Gestionar tutores
                            </a>
                        </div>

                        <div class="col-6">
                            <a href="#" class="btn btn-app w-100">
                                <i class="fas fa-file-medical"></i>
                                Informes médicos
                            </a>
                        </div>

                        <div class="col-6">
                            <a href="#" class="btn btn-app w-100">
                                <i class="fas fa-clipboard-list"></i>
                                Matricular alumno
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Información útil --}}
    <div class="callout callout-success">
        <h5>
            <i class="fas fa-info-circle mr-1"></i>
            Seguimiento de documentación
        </h5>
        Desde este panel podés consultar la información de los alumnos,
        sus tutores asociados y los registros médicos disponibles.
    </div>

</div>
