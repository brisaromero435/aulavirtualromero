@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Detalles del Docente</h2>
    <ul>
        <li><strong>Nombre:</strong> {{ $docente->nombre }} {{ $docente->apellido }}</li>
        <li><strong>Email:</strong> {{ $docente->email }}</li>
        <li><strong>Especialidad:</strong> {{ $docente->especialidad }}</li>
    </ul>
    <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection