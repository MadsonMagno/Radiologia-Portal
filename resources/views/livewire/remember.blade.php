<div class="w-full h-screen p-6 bg-white">



    <form method="POST" action="{{ route('logout') }}" class="fixed top-2 right-2">
        @csrf

        <x-button :href="route('logout')"
                onclick="event.preventDefault();
                            this.closest('form').submit();">
           Sair
        </x-button>
    </form>

    <header id="page-header" class="l-header flex justify-center pos_fixed shadow_thin bg_solid id_3049 sticky" itemscope="" itemtype="https://schema.org/WPHeader">




        <div id="barra"></div>
		<div id="logo"><img src="logo.png"></div>
		<div id="barra">

		</div>
	</header>

    <div class="bg-red-200 text-red-700 p-6 rounded-lg">
        ATENÇÃO!! Esta página é destinada exclusivamente para a reintegração de pedidos da radiologia. Informe o número do pedido e clique no botão salvar.
    </div>

    <body class="bg-gray-100">
        <div class="container mx-auto py-8">
            <div class="flex justify-center mb-8">
                <input type="number" placeholder="Número do Pedido" wire:model="pedido" class="border rounded px-4 py-2 mr-2">
                <button wire:click.prevent="salvarPedido" class="bg-red-500 text-white px-4 py-2 rounded">Salvar</button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Data e Hora</th>
                            <th class="py-3 px-6 text-left">IP da Máquina</th>
                            <th class="py-3 px-6 text-left">Usuário</th>
                            <th class="py-3 px-6 text-left">Número do Pedido</th>
                            <th class="py-3 px-6 text-left">Paciente</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        @foreach($pedidos as $pedido)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">{{ \Carbon\Carbon::parse($pedido->created_at)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3 px-6 text-left">{{ $pedido->ip }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->usuario }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->pedido }}</td>
                            <td class="py-3 px-6 text-left">{{ $pedido->paciente }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            window.addEventListener('show-message', event => {
                    // código para exibir mensagem de erro
                alert(event.detail.message);
            });
        </script>
        {{-- @livewireScripts --}}
    </body>
