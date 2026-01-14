<header class="">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-[85rem] w-full mx-auto px-4">
            <div class="flex sm:h-16 items-center justify-between flex-col sm:flex-row py-4 sm:py-0">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}">
                        {{-- <span class="text-lg font-semibold text-gray-800">
                            Gas
                        </span> --}}
                         <img src="{{asset('images/logo.png')}}" alt="Gas Diamante" class="max-w-[70px] mx-auto">
                    </a>
                </div>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('utilities') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium
                            text-gray-600
                            hover:text-teal-600
                            hover:bg-teal-50
                            transition
                            {{ request()->routeIs('utilities') ? 'bg-teal-50 text-teal-600' : '' }}
                            "
                    >
                        Utilidades
                    </a>
                    <a
                        href="{{ route('provider.index') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium
                            text-gray-600
                            hover:text-teal-600
                            hover:bg-teal-50
                            transition
                            {{ request()->routeIs('provider.*') ? 'bg-teal-50 text-teal-600' : '' }}
                            "
                    >
                        Proveedores
                    </a>
                    <a
                        href="{{ route('incomes.index') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium
                            text-gray-600
                            hover:text-teal-600
                            hover:bg-teal-50
                            transition 
                            {{ request()->routeIs('incomes.*') ? 'bg-teal-50 text-teal-600' : '' }}
                            "
                    >
                        Ingresos
                    </a>
                    <a
                        href="{{ route('expenses.index') }}"
                        class="px-3 py-2 rounded-lg text-sm font-medium
                            text-gray-600
                            hover:text-teal-600
                            hover:bg-teal-50
                            transition
                            {{ request()->routeIs('expenses.*') ? 'bg-teal-50 text-teal-600' : '' }}
                            "
                    >
                        Gastos
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>