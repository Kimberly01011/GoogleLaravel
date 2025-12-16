<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Card Usuario -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                        Información del Usuario
                    </h3>

                    <p class="text-gray-700 dark:text-gray-300">
                        <strong>Nombre:</strong> {{ auth()->user()->name }}
                    </p>

                    <p class="text-gray-700 dark:text-gray-300">
                        <strong>Email:</strong> {{ auth()->user()->email }}
                    </p>
                </div>

                <!-- Card Autenticación -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                        Método de Autenticación
                    </h3>

                    @if(auth()->user()->google_id)
                        <div class="flex items-center gap-2 text-green-600 dark:text-green-400 font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21.35 11.1H12v2.9h5.35c-.23 1.3-1.4 3.8-5.35 3.8-3.22 0-5.85-2.66-5.85-5.93S8.78 6.94 12 6.94c1.83 0 3.06.78 3.76 1.45l2.57-2.48C16.77 4.42 14.6 3.4 12 3.4 6.95 3.4 2.9 7.45 2.9 12.5S6.95 21.6 12 21.6c6.9 0 8.6-4.83 8.6-7.33 0-.5-.05-.88-.15-1.17z"/>
                            </svg>
                            Accediste usando Google
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400 font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2a5 5 0 00-5 5v3H6a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2v-8a2 2 0 00-2-2h-1V7a5 5 0 00-5-5zm-3 8V7a3 3 0 016 0v3H9z"/>
                            </svg>
                            Accediste con correo y contraseña
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
