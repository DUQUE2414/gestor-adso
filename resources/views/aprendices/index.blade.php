@extends('layouts.app')

@section('title', 'Aprendices')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Listado de Aprendices</h1>
            <p class="mt-1 text-sm text-gray-500">Consulta y administra los registros según tu rol.</p>
        </div>

        @can('create', App\Models\Aprendiz::class)
            <a
                href="{{ route('aprendices.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
            >
                + Nuevo aprendiz
            </a>
        @endcan
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('aprendices.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="text"
                name="q"
                value="{{ $q ?? '' }}"
                placeholder="Buscar por nombre o documento..."
                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:max-w-md"
            >

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900"
                >
                    Buscar
                </button>

                @if(!empty($q))
                    <a
                        href="{{ route('aprendices.index') }}"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3.5">ID</th>
                        <th class="px-4 py-3.5">Nombre</th>
                        <th class="px-4 py-3.5">Documento</th>
                        <th class="px-4 py-3.5">Correo</th>
                        <th class="px-4 py-3.5">Ficha</th>
                        <th class="px-4 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($aprendices as $aprendiz)
                        <tr class="hover:bg-gray-50/80">
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">
                                {{ $aprendiz->id }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">
                                {{ $aprendiz->nombre }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                {{ $aprendiz->documento }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                {{ $aprendiz->correo }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                @if ($aprendiz->ficha_id)
                                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                                        {{ $aprendiz->ficha_id }}
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-500">
                                        Sin ficha
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @can('update', $aprendiz)
                                        <a
                                            href="{{ route('aprendices.edit', $aprendiz) }}"
                                            class="rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                        >
                                            Editar
                                        </a>
                                    @endcan

                                    @can('delete', $aprendiz)
                                        <form
                                            action="{{ route('aprendices.destroy', $aprendiz) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Eliminar este aprendiz?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-red-700"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                No hay aprendices registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($aprendices->hasPages())
        <div class="mt-5">
            {{ $aprendices->links() }}
        </div>
    @endif
</div>
@endsection