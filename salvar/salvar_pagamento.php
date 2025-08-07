<?php
session_start();
require_once '../includes/db.php';
require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Verifica campos obrigatórios
$campos = ['nome', 'cpf', 'setor', 'data_servico', 'data_solicitacao', 'servico_realizado', 'centro_custo', 'local_servico', 'forma_pagamento', 'valor_total', 'autorizado_por'];

foreach ($campos as $campo) {
    if (empty($_POST[$campo])) {
        die("Por favor, preencha todos os campos obrigatórios.");
    }
}

// Recebe os dados
$nome             = $_POST['nome'];
$cpf              = $_POST['cpf'];
$setor            = $_POST['setor'];
$data_servico     = $_POST['data_servico'];
$data_solicitacao = $_POST['data_solicitacao'];
$servico_realizado = $_POST['servico_realizado'];
$centro_custo     = $_POST['centro_custo'];
$local_servico    = $_POST['local_servico'];
$forma_pagamento  = $_POST['forma_pagamento'];
$valor_total      = $_POST['valor_total'];
$observacoes      = $_POST['observacoes'] ?? '';
$autorizado_por   = $_POST['autorizado_por'];

$chave_pix = $_POST['chave_pix'] ?? '';
$banco     = $_POST['banco'] ?? '';
$conta     = $_POST['conta'] ?? '';
$tipo_conta = $_POST['tipo_conta'] ?? '';

// Caminho do PDF
$nome_arquivo = 'solicitacao_pagamento_' . time() . '.pdf';
$caminho_pdf = '../pdf/pagamento/' . $nome_arquivo;
$url_pdf = 'http://localhost/portal_empregado/pdf/pagamento/' . $nome_arquivo;

// Garante que a pasta exista
if (!is_dir('../pdf/pagamento')) {
    mkdir('../pdf/pagamento', 0777, true);
}

// Configuração DomPDF
$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Logo
$logo_path = realpath('../assets/logo.png');
$logo_base64 = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/png;base64,' . $logo_base64;

// HTML do PDF
$html = '
<div style="text-align: center;">
    <img src="' . $logo_src . '" width="120" style="margin-bottom: 20px;">
    <h2>Solicitação de Pagamento</h2>
</div>
<p><strong>Nome:</strong> ' . htmlspecialchars($nome) . '</p>
<p><strong>CPF:</strong> ' . htmlspecialchars($cpf) . '</p>
<p><strong>Setor:</strong> ' . htmlspecialchars($setor) . '</p>
<p><strong>Data do Serviço:</strong> ' . htmlspecialchars($data_servico) . '</p>
<p><strong>Data da Solicitação:</strong> ' . htmlspecialchars($data_solicitacao) . '</p>
<p><strong>Serviço Realizado:</strong> ' . htmlspecialchars($servico_realizado) . '</p>
<p><strong>Centro de Custo:</strong> ' . htmlspecialchars($centro_custo) . '</p>
<p><strong>Local do Serviço:</strong> ' . htmlspecialchars($local_servico) . '</p>
<p><strong>Forma de Pagamento:</strong> ' . htmlspecialchars($forma_pagamento) . '</p>';

if ($forma_pagamento == 'PIX') {
    $html .= '<p><strong>Chave PIX:</strong> ' . htmlspecialchars($chave_pix) . '</p>';
} elseif ($forma_pagamento == 'TRANSFERENCIA') {
    $html .= '
        <p><strong>Banco:</strong> ' . htmlspecialchars($banco) . '</p>
        <p><strong>Conta:</strong> ' . htmlspecialchars($conta) . '</p>
        <p><strong>Tipo de Conta:</strong> ' . htmlspecialchars($tipo_conta) . '</p>';
}

$html .= '
<p><strong>Valor Total:</strong> R$ ' . htmlspecialchars($valor_total) . '</p>
<p><strong>Observações:</strong> ' . htmlspecialchars($observacoes) . '</p>
<p><strong>Autorizado Por:</strong> ' . htmlspecialchars($autorizado_por) . '</p>';

// Gera e salva o PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
file_put_contents($caminho_pdf, $dompdf->output());

// Salva no banco
$stmt = $pdo->prepare("INSERT INTO solicitacoes_pagamento 
    (nome, cpf, setor, data_servico, data_solicitacao, servico_realizado, centro_custo, local_servico, forma_pagamento, chave_pix, banco, conta, tipo_conta, valor_total, observacoes, autorizado_por, caminho_pdf) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $nome, $cpf, $setor, $data_servico, $data_solicitacao, $servico_realizado,
    $centro_custo, $local_servico, $forma_pagamento, $chave_pix, $banco,
    $conta, $tipo_conta, $valor_total, $observacoes, $autorizado_por, $caminho_pdf
]);

// Monta mensagem para o WhatsApp (sem %0A)
$mensagem = "*Solicitação de Pagamento*\n";
$mensagem .= "*Nome:* $nome\n";
$mensagem .= "*CPF:* $cpf\n";
$mensagem .= "*Setor:* $setor\n";
$mensagem .= "*Data do Serviço:* $data_servico\n";
$mensagem .= "*Serviço:* $servico_realizado\n";
$mensagem .= "*Valor:* R$ $valor_total\n";
$mensagem .= "PDF: $url_pdf";

// Envia para o WhatsApp
$numero = '5583999497619';
$link_whatsapp = "https://wa.me/$numero?text=" . urlencode($mensagem);
header("Location: $link_whatsapp");
exit;
