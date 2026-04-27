<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chamados') }}
        </h2>
    </x-slot>

        <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nome</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Descrição</th>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Data do Ocorrido</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach ($calls as $call)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2 text-sm text-gray-800">
                                            {{ $call->id }}
                                        </td>

                                        <td class="px-4 py-2 text-sm text-gray-800">
                                            {{ $call->name }}
                                        </td>

                                        <td class="px-4 py-2 text-sm text-gray-800">
                                            {{ $call->description }}
                                        </td>

                                        <td class="px-4 py-2 text-sm text-gray-800">
                                            {{ \Carbon\Carbon::parse($call->created_at)->format('d/m/Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
