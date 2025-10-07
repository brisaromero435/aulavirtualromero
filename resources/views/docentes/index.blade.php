<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Lista de Docentes</h3>
                        <a href="{{ route('docentes.create') }}" class="btn btn-light">
                            <i class="fas fa-plus me-1"></i> Nuevo Docente
                        </a>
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

                        @if($docentes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre Completo</th>
                                            <th>Email</th>
                                            <th>Especialidad</th>
                                            <th>Teléfono</th>
                                            <th>DNI</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($docentes as $index => $docente)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $docente->nombre }} {{ $docente->apellido }}</td>
                                            <td>{{ $docente->email }}</td>
                                            <td>{{ $docente->especialidad }}</td>
                                            <td>{{ $docente->telefono ?? 'N/A' }}</td>
                                            <td>{{ $docente->dni }}</td>
                                            <td>
                                                <span class="badge bg-{{ $docente->estado == 'activo' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($docente->estado) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('docentes.show', $docente->id) }}" 
                                                       class="btn btn-info btn-sm" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('docentes.edit', $docente->id) }}" 
                                                       class="btn btn-warning btn-sm" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('docentes.destroy', $docente->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-danger btn-sm" 
                                                                title="Eliminar"
                                                                onclick="return confirm('¿Estás seguro de eliminar este docente?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('docentes.cambiar-estado', $docente->id) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="btn btn-{{ $docente->estado == 'activo' ? 'secondary' : 'success' }} btn-sm"
                                                                title="{{ $docente->estado == 'activo' ? 'Desactivar' : 'Activar' }}">
                                                            <i class="fas fa-{{ $docente->estado == 'activo' ? 'toggle-on' : 'toggle-off' }}"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">No hay docentes registrados</h4>
                                <p class="text-muted">Comienza agregando tu primer docente.</p>
                                <a href="{{ route('docentes.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Crear Primer Docente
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
