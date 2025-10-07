@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Docente</h2>
    <form action="{{ route('docentes.update',$docente) }}" method="POST">
        @csrf @method('PUT')
        @include('docentes.partials.form')
        <button class="btn btn-warning">Actualizar</button>
    </form>
</div>
@endsection
