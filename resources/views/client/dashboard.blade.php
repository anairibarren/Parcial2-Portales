<x-app-layout>
    <div class="flex h-screen bg-gray-100 font-poppins">

        <div class="flex-1 flex flex-col overflow-y-auto">
            <x-navigation />

            <main class="p-6 space-y-6">
                <div class="bg-[#2A4691] text-white rounded-xl h-48 flex items-center justify-center text-3xl font-bold">
                    Banner Principal
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-4">Servicios destacados</h2>
                    <div class="flex space-x-4 overflow-x-auto">
                        <div class="bg-white rounded-xl shadow p-4 min-w-[200px]">
                            <img src="https://via.placeholder.com/150" alt="" class="rounded-lg mb-2">
                            <h3 class="font-medium text-gray-700">Servicio 1</h3>
                            <p class="text-gray-500 text-sm">Descripción corta del servicio</p>
                        </div>
                        <div class="bg-white rounded-xl shadow p-4 min-w-[200px]">
                            <img src="https://via.placeholder.com/150" alt="" class="rounded-lg mb-2">
                            <h3 class="font-medium text-gray-700">Servicio 2</h3>
                            <p class="text-gray-500 text-sm">Descripción corta del servicio</p>
                        </div>
                        <div class="bg-white rounded-xl shadow p-4 min-w-[200px]">
                            <img src="https://via.placeholder.com/150" alt="" class="rounded-lg mb-2">
                            <h3 class="font-medium text-gray-700">Servicio 3</h3>
                            <p class="text-gray-500 text-sm">Descripción corta del servicio</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    Contenido destacado adicional...
                </div>
            </main>
        </div>

    </div>
</x-app-layout>
