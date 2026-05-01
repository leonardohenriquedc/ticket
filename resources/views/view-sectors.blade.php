<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Setores') }}
        </h2>
    </x-slot>
    <div class="py-6 px-4">
        <div class="max-w-7xl mx-auto bg-white shadow-md rounded-lg p-6">
            
            <h2 class="text-xl font-semibold mb-4">Lista de Setores</h2>
            <a href="{{ route('create-sector') }}" 
                class="inline-block bg-blue-600 mb-4 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Criar Setor
            </a>
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-left px-4 py-2 border-b">Nome</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sectors as $sector)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border-b">
                                {{ $sector->name }}
                            </td>
                            <td>
                                <a href="{{ route('update-sector', $sector->id) }}" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Atualizar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-2 text-center text-gray-500">
                                Nenhum setor encontrado
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>