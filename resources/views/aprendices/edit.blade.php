@extends('layouts.app')

@section('title', 'Editar Aprendiz')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Editar Aprendiz</h1>
            <p class="mt-1 text-sm text-gray-500">Actualiza la información del aprendiz seleccionado.</p>
        </div>

        <a
            href="{{ route('aprendices.index') }}"
            class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
        >
            &larr; Volver al listado
        </a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form
            action="{{ route('aprendices.update', ['aprendiz' => $aprendiz->id]) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            @include('aprendices._form', [
                'aprendiz' => $aprendiz,
                'buttonText' => 'Actualizar aprendiz',
            ])
        </form>
    </div>
</div>
@endsection