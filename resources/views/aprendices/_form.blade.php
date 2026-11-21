@if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <p class="font-semibold">Se encontraron errores:</p>
        <ul class="mt-1.5 list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <div>
        <label for="nombre" class="block text-sm font-medium text-gray-700">
            Nombre
        </label>
        <input
            id="nombre"
            type="text"
            name="nombre"
            value="{{ old('nombre', $aprendiz->nombre) }}"
            maxlength="120"
            required
            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>

    <div>
        <label for="documento" class="block text-sm font-medium text-gray-700">
            Documento
        </label>
        <input
            id="documento"
            type="text"
            name="documento"
            value="{{ old('documento', $aprendiz->documento) }}"
            maxlength="40"
            required
            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>

    <div>
        <label for="correo" class="block text-sm font-medium text-gray-700">
            Correo
        </label>
        <input
            id="correo"
            type="email"
            name="correo"
            value="{{ old('correo', $aprendiz->correo) }}"
            maxlength="120"
            required
            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>

    <div>
        <label for="ficha_id" class="block text-sm font-medium text-gray-700">
            Ficha
        </label>
        <input
            id="ficha_id"
            type="number"
            name="ficha_id"
            value="{{ old('ficha_id', $aprendiz->ficha_id) }}"
            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-5">
    <a
        href="{{ route('aprendices.index') }}"
        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
    >
        Cancelar
    </a>

    <button
        type="submit"
        class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
    >
        {{ $buttonText ?? 'Guardar' }}
    </button>
</div>