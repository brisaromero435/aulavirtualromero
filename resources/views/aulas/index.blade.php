<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Aulas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><i class="fas fa-school me-2"></i>Lista de Aulas</h3>
                        <div>
                            <a href="{{ route('aulas.disponibles') }}" class="btn btn-info me-2">
                                <i class="fas fa-check-circle me-1"></i> Ver Disponibles
                            </a>
                            <a href="{{ route('aulas.create') }}" class="btn btn-light">
                                <i class="fas fa-plus me-1"></i> Nueva Aula
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($aulas->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre</th>
                                            <th>Código</th>
                                            <th>Capacidad</th>
                                            <th>Tipo</th>
                                            <th>Ubicación</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($aulas as $index => $aula)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $aula->nombre }}</td>
                                            <td>{{ $aula->codigo }}</td>
                                            <td>{{ $aula->capacidad }} personas</td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ ucfirst($aula->tipo) }}
                                                </span>
                                            </td>
                                            <td>{{ $aula->ubicacion }}</td>
                                            <td>
                                                @if($aula->estado === 'disponible')
                                                    <span class="badge bg-success">Disponible</span>
                                                @elseif($aula->estado === 'ocupada')
                                                    <span class="badge bg-danger">Ocupada</span>
                                                @elseif($aula->estado === 'mantenimiento')
                                                    <span class="badge bg-warning">Mantenimiento</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactiva</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('aulas.show', $aula->id) }}" 
                                                       class="btn btn-info btn-sm" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('aulas.edit', $aula->id) }}" 
                                                       class="btn btn-warning btn-sm" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('aulas.destroy', $aula->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-danger btn-sm" 
                                                                title="Eliminar"
                                                                onclick="return confirm('¿Estás seguro de eliminar esta aula?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    @if($aula->estaDisponible())
                                                        <form action="{{ route('aulas.ocupar', $aula->id) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-danger btn-sm"
                                                                    title="Ocupar aula">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @elseif($aula->estado === 'ocupada')
                                                        <form action="{{ route('aulas.liberar', $aula->id) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-success btn-sm"
                                                                    title="Liberar aula">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-school fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">No hay aulas registradas</h4>
                                <p class="text-muted">Comienza agregando tu primera aula.</p>
                                <a href="{{ route('aulas.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Crear Primera Aula
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>