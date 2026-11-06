{{-- resources/views/aprendices/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Crear Aprendiz')

@section('content')

<h1>Crear Aprendiz</h1>

<form action="{{ route('aprendices.store') }}" method="POST">
    @csrf
    @include('aprendices._form', [
        'aprendiz' => $aprendiz,
        'buttonText' => 'Guardar aprendiz',
    ])
</form>

<p>
    <a href="{{ route('aprendices.index') }}">
        Volver al listado
    </a>
</p>

@endsection