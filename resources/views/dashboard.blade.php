<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex gap-4">

                    <!-- Botão Abrir Chamado -->
                    <a href="{{ route('open-call') }}"  
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                        Abrir Chamado
                    </a>

                    <a href="{{ route('view-calls') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                        Ver Chamados
                    </a>

                    @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('god'))
                        <a href="{{ route('view-sectors') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                            Ver Setores
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>