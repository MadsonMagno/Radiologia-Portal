<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Pedido;
use PDO;
use PDOException;
use Illuminate\Support\Facades\Log;

class Remember extends Component
{
    public $pedido;

    public function render()
    {
        $pedidos = Pedido::where('created_at', '>=', today())->orderBy('id', 'desc')->get();
        return view('livewire.remember', compact('pedidos'));
    }

    public function salvarPedido()
    {
        $paciente = $this->mv_query($this->pedido);

        if (count($paciente)) {
            $resultadoOracle = $this->mv_execute($this->pedido);

            if ($resultadoOracle['success']) {
                Pedido::create([
                    'ip' => request()->ip(),
                    'usuario' => auth()->user()->name,
                    'pedido' => $this->pedido,
                    'paciente' => $this->anonimizarNome($paciente[0]['NM_PACIENTE']),
                ]);

                $this->pedido = '';
                $this->dispatchBrowserEvent('show-message', ['type' => 'success', 'message' => 'Pedido salvo com sucesso!']);

            } else {
                $mensagemDeErro = $resultadoOracle['error'];
                $this->dispatchBrowserEvent('show-message', ['type' => 'error', 'message' => 'Erro do Banco de Dados: ' . $mensagemDeErro]);
            }
        } else {
            $this->pedido = '';
            $this->dispatchBrowserEvent('show-message', ['type' => 'error', 'message' => 'Pedido não encontrado.']);
        }
    }

    public function mv_execute($pedido)
    {
        $sql = "UPDATE IDCE.RS_HIS_PEDIDOS_OUT t SET TP_INTEGRACAO = 'A' WHERE T.ID_EXAME_PEDIDO IN (SELECT ID_EXAME_PEDIDO FROM IDCE.RS_LAU_EXAME_PEDIDO WHERE CD_ITEM_PEDIDO_HIS = :pedido)";

        $tns = "(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = oda-scan.hdls.home)(PORT = 1521)))(CONNECT_DATA = (SERVICE_NAME = MVHTML5)))";
        //$tns = "(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.19.0.212)(PORT = 1521)))(CONNECT_DATA = (SID = mvprd)))";
        $db_username = "integ_radiologia";
        $db_password = env('DB_PASSWORD', '');
        $conn = null;

        try {
            $conn = new PDO("oci:dbname=" . $tns, $db_username, $db_password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->beginTransaction();

            $stmt = $conn->prepare($sql);
            $stmt->execute(['pedido' => $pedido]);

            $conn->commit();

            return ['success' => true];

        } catch (PDOException $e) {
            if ($conn) {
                $conn->rollback();
            }
            Log::error("Erro Oracle (UPDATE): " . $e->getMessage());

            // ===== INÍCIO DA MUDANÇA =====
            $mensagemOriginal = $e->getMessage();

            // Converte a mensagem da codificação Latin1 (comum em SGBDs mais antigos) para UTF-8
            $mensagemConvertida = mb_convert_encoding($mensagemOriginal, 'UTF-8', 'ISO-8859-1');

            // Limpa o prefixo "SQLSTATE[...]" da mensagem para ficar mais legível
            $erroLimpo = preg_replace('/SQLSTATE\[.*?\]: /', '', $mensagemConvertida);

            return ['success' => false, 'error' => $erroLimpo];
            // ===== FIM DA MUDANÇA =====
        }
    }

    public function mv_query($pedido)
    {
        $sql = "SELECT NM_PACIENTE FROM idce.rs_vw_exame_pedido WHERE CD_ITEM_PEDIDO_HIS = :pedido";

        $tns = "(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = oda-scan.hdls.home)(PORT = 1521)))(CONNECT_DATA = (SERVICE_NAME = MVHTML5)))";
        //$tns = "(DESCRIPTION = (ADDRESS_LIST = (ADDRESS = (PROTOCOL = TCP)(HOST = 172.19.0.212)(PORT = 1521)))(CONNECT_DATA = (SID = mvprd)))";
        $db_username = "integ_radiologia";
        $db_password = env('DB_PASSWORD', '');

        try {
            $conn = new PDO("oci:dbname=" . $tns . ';charset=UTF8', $db_username, $db_password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare($sql);
            $stmt->execute(['pedido' => $pedido]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            Log::error("Erro Oracle (SELECT): " . $e->getMessage());
            return [];
        }
    }

    public function anonimizarNome($nome)
    {
        $iniciais = '';
        $palavras = explode(' ', $nome);
        foreach ($palavras as $palavra) {
            $iniciais .= substr($palavra, 0, 1);
            $iniciais .= str_repeat('*', strlen($palavra) - 1);
            $iniciais .= ' ';
        }
        return trim($iniciais);
    }
}
