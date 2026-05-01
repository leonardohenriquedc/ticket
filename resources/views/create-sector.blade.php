<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h2 class="text-xl font-semibold mb-4">Criar Setor</h2>

        <form method="POST" action="{{ route('create-sector') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">
                    Nome do Setor
                </label>

                <input 
                    type="text" 
                    name="name" 
                    id="name"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200"
                    required
                >
            </div>

            <div>
                <button 
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition"
                >
                    Enviar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
