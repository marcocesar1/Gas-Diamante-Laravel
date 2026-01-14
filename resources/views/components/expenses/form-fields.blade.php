<div class="max-w-md mb-5">
    <label for="input-concept" class="block text-sm font-medium mb-2 ">Concepto</label>
    <input
        type="text"
        name="concept"
        id="input-concept"
        class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        placeholder="Nombre del concepto"
        value="{{$expense?->concept}}"
        required
    >
</div>
<div class="max-w-md mb-5">
    <label for="input-description" class="block text-sm font-medium mb-2 ">Descripción</label>
    <textarea
        type="text"
        name="description"
        id="input-description"
        class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        placeholder="Descripción del ingreso"
        required
        
    >{{$expense?->description}}</textarea>
</div>
<div class="max-w-md mb-5">
    <label for="input-amount" class="block text-sm font-medium mb-2 ">Monto</label>
    <input
        type="number"
        name="amount"
        id="input-amount"
        class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        placeholder="Monto del ingreso"
        min="0"
        value="{{$expense?->amount}}"
        required
    >
</div>
<div class="max-w-md mb-5">
    <label for="input-date" class="block text-sm font-medium mb-2 ">Fecha</label>
    <input
        type="date"
        name="date"
        id="input-date"
        class="py-2.5 sm:py-3 px-4 block w-full border border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none"
        placeholder="Fecha del ingreso"
        value="{{$expense?->date}}"
        required
    >
</div>
<div class="max-w-md mb-5">
    <label for="input-date" class="block text-sm font-medium mb-2 ">Proveedor</label>
    <select required name="provider_id" id="countries" class="uppercase block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-gray-200 rounded-lg text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
        <option value="" disabled hidden selected>Seleccione un proveedor</option>
        @foreach ($providers as $provider)
            <option
                {{ $provider->id == $expense?->provider_id ? 'selected' : '' }}
                value="{{$provider->id}}"
                class="uppercase"
            >{{$provider->name}}</option>
        @endforeach
    </select>
</div>