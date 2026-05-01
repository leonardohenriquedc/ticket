<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-10 text-gray-800">

                    <!-- Hero -->
                    <div class="text-center mb-10">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            Sistema de Ticket para TI
                        </h1>
                        <p class="text-gray-600 max-w-2xl mx-auto">
                            Uma solução moderna para gerenciar, organizar e otimizar o atendimento de suporte técnico dentro da sua empresa.
                        </p>
                    </div>

                    <!-- Descrição -->
                    <div class="space-y-6 text-gray-700 leading-relaxed">
                        <p>
                            Um <strong>Sistema de Ticket para TI</strong> permite registrar, acompanhar e resolver solicitações de suporte de forma estruturada.
                            Cada demanda é transformada em um ticket contendo informações como descrição, prioridade, categoria,
                            responsável e status.
                        </p>

                        <p>
                            Isso garante maior controle operacional, melhora o tempo de resposta e evita a perda de informações,
                            proporcionando uma experiência mais eficiente tanto para a equipe de TI quanto para os usuários.
                        </p>
                    </div>

                    <!-- Features -->
                    <div class="mt-12">
                        <h2 class="text-xl font-semibold text-gray-900 mb-6 text-center">
                            Principais Funcionalidades
                        </h2>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Classificação Automática</h3>
                                <p class="text-sm text-gray-600">
                                    Organização inteligente dos chamados por categoria e tipo.
                                </p>
                            </div>

                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Controle de Prioridade</h3>
                                <p class="text-sm text-gray-600">
                                    Definição de níveis como urgente, alta, média e baixa.
                                </p>
                            </div>

                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Histórico Completo</h3>
                                <p class="text-sm text-gray-600">
                                    Registro detalhado de todas as interações e atualizações.
                                </p>
                            </div>

                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Atribuição de Responsáveis</h3>
                                <p class="text-sm text-gray-600">
                                    Direcione tickets para técnicos específicos com facilidade.
                                </p>
                            </div>

                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Notificações em Tempo Real</h3>
                                <p class="text-sm text-gray-600">
                                    Atualizações instantâneas sobre mudanças nos chamados.
                                </p>
                            </div>

                            <div class="p-4 border rounded-xl hover:shadow transition">
                                <h3 class="font-semibold mb-2">Relatórios e Métricas</h3>
                                <p class="text-sm text-gray-600">
                                    Acompanhe SLA, tempo de resolução e volume de tickets.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Conclusão -->
                    <div class="mt-12 text-center">
                        <p class="text-gray-700 max-w-2xl mx-auto">
                            Com esses recursos, o sistema padroniza processos, melhora a comunicação e permite decisões baseadas em dados,
                            tornando o suporte técnico mais eficiente e escalável.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>