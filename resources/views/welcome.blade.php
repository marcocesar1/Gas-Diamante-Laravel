<x-layout>

    <div class="py-6 flex justify-between items-center">
        <h1 class="text-lg font-bold">Bienvenido</h1>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white px-6 py-30">      
      <p class="text-center">
        Esta es la página de inicio de la aplicación. Aquí podrás crear y gestionar tus proveedores, ingresos y gastos.
      </p>
      <div>
        <img src="{{asset('images/logo.png')}}" alt="Gas Diamante" class="w-full max-w-[500px] mx-auto">
      </div>
      <p class="text-center pt-10">
        <a href="{{route('utilities')}}" class="text-blue-500 hover:underline">
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </p>
    </div>

</x-layout>