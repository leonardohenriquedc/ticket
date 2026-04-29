<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes do Chamado') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('update-call', $call->id) }}">
                    @csrf

                    <!-- Nome -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Nome
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            value="{{ $call->user->name }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            readonly
                        >
                    </div>

                    <!-- Setor -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Setor
                        </label>
                        <select name="sector" id="setor" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="{{ $call->sector->name }}" selected>{{ $call->sector->name }}</option>
                            @foreach ($sectors as $sector)
                                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Descrição -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Descrição
                        </label>
                        <textarea 
                            name="description"
                            rows="4"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ $call->description }}</textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Status
                        </label>
                        <select name="status" id="status" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            
                            @foreach ($status as $statusValue)
                                <option 
                                    value="{{ $statusValue->value }}"
                                    @selected($statusValue->value === $call->status->value)
                                >
                                    {{ ucfirst($statusValue->value) }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Criado em -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">
                            Criado em
                        </label>
                        <input 
                            type="text" 
                            value="{{ \Carbon\Carbon::parse($call->created_at)->format('d/m/Y H:i') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm bg-gray-100"
                            readonly
                        >
                    </div>

                    <!-- Botões -->
                    <div class="flex justify-end gap-2">
                        <a href="{{ url()->previous() }}" 
                           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                            Voltar
                        </a>

                        <button type="submit" 
                                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Salvar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>