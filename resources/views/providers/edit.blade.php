<x-layout>
    
    <div class="py-6 flex justify-between items-center">
        <h1 class="text-lg font-bold">Editar proveedor</h1>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="data-form" action="{{route('provider.update', $provider->id)}}" method="POST">
            @csrf
            @method('PUT')
            <div class="max-w-sm">
                <label for="input-label" class="block text-sm font-medium mb-2 ">Nombre</label>
                <input
                    id="input-label"
                    type="text"
                    value="{{$provider->name}}"
                    name="name"
                    class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                    placeholder="Nombre del proveedor"
                    
                >
            </div>
            <div class="pt-5">
                <a href="{{url()->previous()}}" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border-gray-200 text-gray-500 hover:border-teal-600 hover:text-teal-600 focus:outline-hidden focus:border-teal-600 focus:text-teal-600 disabled:opacity-50 disabled:pointer-events-none">
                    Cancelar
                </a>
                <button id="save-btn" type="button" class="cursor-pointer py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-teal-500 text-white hover:bg-teal-600 focus:outline-hidden focus:bg-teal-600 disabled:opacity-50 disabled:pointer-events-none">
                    Guardar
                </button>         
            </div>
        </form>
    </div>

    <x-modals.confirm-changes-modal />

</x-layout>