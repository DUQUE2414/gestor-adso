@extends('layouts.app')

@section('title', 'Crear Aprendiz')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Crear Aprendiz</h1>
            <p class="mt-1 text-sm text-gray-500">Registra un nuevo aprendiz en Gestor ADSO.</p>
        </div>

        <a
            href="{{ route('aprendices.index') }}"
            class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
        >
            &larr; Volver al listado
        </a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('aprendices.store') }}" method="POST">
            @csrf
            @include('aprendices._form', [
                'aprendiz' => $aprendiz,
                'buttonText' => 'Guardar aprendiz',
            ])
        </form>
    </div>
</div>
@endsection