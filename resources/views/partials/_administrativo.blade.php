{{-- <div class="row">
    <div class="col-md-12">
        
        <div class="row">
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border-bottom: 3px solid #3b82f6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle mr-3" 
                                    style="width: 60px; height: 60px; background-color: #3b82f6; color: white; font-size: 1.5rem;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h2 class="font-weight-bold mb-0">8</h2>
                                <p class="text-muted mb-0">Alumnos registrados</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="{{ route('alumnos.index') }}" class="text-primary font-weight-bold" style="text-decoration: none;">
                            Ver alumnos <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border-bottom: 3px solid #10b981 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle mr-3" 
                                    style="width: 60px; height: 60px; background-color: #10b981; color: white; font-size: 1.5rem;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h2 class="font-weight-bold mb-0">10</h2>
                                <p class="text-muted mb-0">Personal de la institución</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="{{ route('personal.index') }}" class="text-success font-weight-bold" style="text-decoration: none;">
                            Gestionar personal <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border-bottom: 3px solid #f59e0b !important;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle mr-3" 
                                    style="width: 60px; height: 60px; background-color: #f59e0b; color: white; font-size: 1.5rem;">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div>
                                <h2 class="font-weight-bold mb-0">7</h2>
                                <p class="text-muted mb-0">Matrículas</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="#" class="text-warning font-weight-bold" style="text-decoration: none;">
                            Ver matrículas <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border-bottom: 3px solid #8b5cf6 !important;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-center align-items-center rounded-circle mr-3" 
                                    style="width: 60px; height: 60px; background-color: #8b5cf6; color: white; font-size: 1.5rem;">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div>
                                <h2 class="font-weight-bold mb-0">5</h2>
                                <p class="text-muted mb-0">Designaciones</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center pb-3">
                        <a href="{{ route('designaciones.index') }}" class="text-purple font-weight-bold" style="text-decoration: none; color: #8b5cf6;">
                            Ver designaciones <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-2">
        <h2 class="font-weight-bold text-dark"><i class="fas fa-home mr-2"></i> Panel administrativo</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="#"><i class="fas fa-home text-primary mr-1"></i> Inicio</a></li>
            </ol>
        </nav>
    </div>
    {{-- Encabezado --}}
    <div class="row mb-3">
        <div class="col-12">
            <p class="text-muted mb-0">
                Resumen general de la institución.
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
                    Gestionar alumnos <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalPersonal ?? 0 }}</h3>
                    <p>Personal registrado</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="admin/personal" class="small-box-footer">
                    Gestionar personal <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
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
            <div class="small-box bg-purple">
                <div class="inner">
                    <h3>{{ $totalDesignaciones ?? 0 }}</h3>
                    <p>Designaciones registradas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <a href="admin/designaciones" class="small-box-footer">
                    Ver designaciones <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="row">

        {{-- Últimos usuarios --}}
        <div class="col-lg-7">
            <div class="card" style="max-height: 240px;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-clock mr-1"></i>
                        Últimos usuarios registrados
                    </h3>
                    <div class="card-tools">
                        <a href="#" class="btn btn-tool">
                            Ver todos <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($ultimosUsuarios ?? collect()) as $usuario)
                                <tr>
                                    <td>
                                        <i class="fas fa-user-circle text-secondary mr-1"></i>
                                        {{ $usuario->name }}
                                    </td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        @php
                                            $rol = $usuario->getRoleNames()->first() ?? 'Sin rol';
                                        @endphp

                                        <span class="badge badge-info">
                                            {{ $rol }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay usuarios registrados para mostrar.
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
                            <a href="admin/personal" class="btn btn-app w-100">
                                <i class="fas fa-user-plus"></i>
                                Gestionar usuarios
                            </a>
                        </div>

                        <div class="col-6 mb-3">
                            <a href="admin/designaciones" class="btn btn-app w-100">
                                <i class="fas fa-chalkboard-teacher"></i>
                                Designar maestros
                            </a>
                        </div>

                        <div class="col-6">
                            <a href="admin/alumnos" class="btn btn-app w-100">
                                <i class="fas fa-user-graduate"></i>
                                Gestionar alumnos
                            </a>
                        </div>

                        <div class="col-6">
                            <a href="admin/matricula" class="btn btn-app w-100">
                                <i class="fas fa-clipboard-list"></i>
                                Matricular alumnos
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Mensaje institucional --}}
    <div class="callout callout-info">
        <h5>
            <i class="fas fa-school mr-1"></i>
            Gestión institucional
        </h5>
        Desde este panel podés acceder a la información administrativa
        y académica de la institución.
    </div>

</div>
