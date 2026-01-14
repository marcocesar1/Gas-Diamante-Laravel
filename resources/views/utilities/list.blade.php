<x-layout>

    <div class="py-6 flex justify-between items-center">
        <h1 class="text-lg font-bold">Utilidades</h1>
    </div>

    <form action="{{route('utilities')}}" method="GET" autocomplete="off">
        <div class="flex gap-3 flex-col sm:flex-row">
            <div class="sm:max-w-[300px] grow">
                <input
                    type="text"
                    name="daterange"
                    id="daterange"
                    class="py-2.5 sm:py-3 px-3 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
                    placeholder="Rango de fechas"
                    value="{{ request('daterange') }}"
                >
            </div>
            <div class="sm:max-w-[300px] grow">
                <select name="provider_id" class="block w-full px-3 py-3 bg-neutral-secondary-medium border border-gray-200 rounded-lg text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="" >Seleccione un proveedor</option>
                    @foreach ($allProviders as $provider)
                        <option
                            {{ $provider->id == request('provider_id') ? 'selected' : '' }}
                            value="{{$provider->id}}"
                        >{{strtoupper($provider->name)}}</option>
                    @endforeach
                </select>                
            </div>
            <div>
                <button
                    type="submit"
                    class="w-full text-center cursor-pointer py-3 px-4 gap-x-2 text-sm font-medium rounded-lg
                        border border-teal-500 text-teal-500 bg-transparent
                        hover:bg-teal-500 hover:text-white
                        focus:outline-hidden focus:bg-teal-600 focus:text-white
                        disabled:opacity-50 disabled:pointer-events-none"
                >
                    Buscar
                </button>
            </div>        
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
        <div class="p-6 border border-gray-200 rounded-lg shadow-md bg-white">
            <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">Total Ingresos</h5>
            <p class="text-body">${{ number_format($totals['incomes'], 2) }}</p>
        </div>
        <div class="p-6 border border-gray-200 rounded-lg shadow-md bg-white">
            <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">Total Gastos</h5>
            <p class="text-body">${{ number_format($totals['expenses'], 2) }}</p>
        </div>
        <div class="p-6 border border-gray-200 rounded-lg shadow-md bg-white">
            <h5 class="mb-3 text-2xl font-semibold tracking-tight text-heading leading-8">Total Utilidad Bruta</h5>
            <p class="text-body">${{ number_format($totals['utilities'], 2) }}</p>
        </div>
    </div>

    <div class="flex flex-col mt-8">
        <div class="-m-1.5 overflow-x-auto">
            <div class="p-1.5 min-w-full inline-block align-middle">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th
                                    scope="col"
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-gray-400"
                                >
                                    Proveedor
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-400"
                                >
                                    Ingresos
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-400"
                                >
                                    Gastos
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-400"
                                >
                                    Utilidad bruta
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-gray-400"
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($providers as $provider)
                                <tr class="hover:bg-gray-50 transition-colors border-b border-gray-200">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700 uppercase">
                                        {{ $provider->name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700 text-end">
                                        ${{ number_format($provider->incomes_sum_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700 text-end">
                                        ${{ number_format($provider->expenses_sum_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700 text-end">
                                        ${{ number_format($provider->utilities, 2) }}
                                        @if ($provider->utilities > 0)
                                            <i class="fa-solid fa-arrow-up text-green-500"></i>
                                        @elseif ($provider->utilities < 0)
                                            <i class="fa-solid fa-arrow-down text-red-500"></i>
                                        @else
                                            <i class="fa-solid fa-arrow-right text-white"></i>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-3">
                                            <button
                                                    type="button"
                                                    data-id="{{ $provider->id }}"
                                                    class="provider-detail-btn cursor-pointer text-gray-400 hover:text-blue-600 transition"
                                                    title="Ver detalles"
                                                >
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <a
                                                href="{{ route('provider.edit', $provider->id) }}"
                                                class="text-gray-400 hover:text-blue-600 transition"
                                                title="Editar"
                                            >
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <form
                                                id="delete-form-{{ $provider->id }}"
                                                action="{{ route('provider.destroy', $provider->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    data-id="{{ $provider->id }}"
                                                    class="delete-btn cursor-pointer text-gray-400 hover:text-red-600 transition"
                                                    title="Eliminar"
                                                >
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        {{ $providers->withQueryString()->links() }}
    </div>

    <x-modals.confirm-delete-modal />

    <x-modals.provider-detail-modal />

</x-layout>