<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>



<div>
    <form action="{{ route('open-call') }}" method="POST" class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
    @csrf

    <!-- Setor -->
    <div class="mb-4">
        <label for="setor" class="block text-sm font-medium text-gray-700 mb-1">
            Setor
        </label>
        <select name="sector" id="setor" 
            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            <option value="">Selecione um setor</option>
            <option value="financeiro">Financeiro</option>
            <option value="rh">RH</option>
            <option value="ti">TI</option>
        </select>
    </div>

    <!-- Descrição -->
    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
            Descrição
        </label>
        <textarea name="description" id="descricao" rows="4"
            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
            placeholder="Descreva o ocorrido..."></textarea>
    </div>

    <!-- Data do ocorrido -->
    <div class="mb-4">
        <label for="date_occurred" class="block text-sm font-medium text-gray-700 mb-1">
            Data do ocorrido
        </label>
        <input type="date" name="date_occurred" id="data_ocorrido"
            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

    <!-- Botão -->
    <div class="flex justify-end">
        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Enviar
        </button>
    </div>
</form>
</div>

</x-app-layout>