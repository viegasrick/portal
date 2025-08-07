<?php
session_start();
require_once '../includes/db.php';
require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Verifica se os campos obrigatórios foram enviados
if (
    empty($_POST['nome']) ||
    empty($_POST['cpf']) ||
    empty($_POST['setor']) ||
    empty($_POST['tipo_epi']) ||
    empty($_POST['tamanho']) ||
    empty($_POST['justificativa'])
) {
    die('Por favor, preencha todos os campos obrigatórios.');
}

$nome          = $_POST['nome'];
$cpf           = $_POST['cpf'];
$setor         = $_POST['setor'];
$tipo_epi      = $_POST['tipo_epi'];
$tamanho       = $_POST['tamanho'];
$justificativa = $_POST['justificativa'];
$data_solicitacao = date('Y-m-d H:i:s');

// Caminho para salvar o PDF
$nome_arquivo = 'solicitacao_epi_' . time() . '.pdf';
$caminho_pdf = '../pdf/epi/' . $nome_arquivo;
$url_pdf = 'http://localhost/portal_empregado/pdf/epi/' . $nome_arquivo;

// Garante que a pasta exista
if (!is_dir('../pdf/epi')) {
    mkdir('../pdf/epi', 0777, true);
}

// Configuração do Dompdf
$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isRemoteEnabled', true); // para permitir imagens locais
$dompdf = new Dompdf($options);

// Caminho da logo
$logo_path = realpath('../assets/logo.png');
$logo_base64 = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/png;base64,' . $logo_base64;

// HTML do PDF
$html = '
    <div style="text-align: center;">
        <img src="' . $logo_src . '" width="120" style="margin-bottom: 20px;">
        <h2>Comprovante de Solicitação de EPI</h2>
    </div>
    <p><strong>Nome:</strong> ' . htmlspecialchars($nome) . '</p>
    <p><strong>CPF:</strong> ' . htmlspecialchars($cpf) . '</p>
    <p><strong>Setor:</strong> ' . htmlspecialchars($setor) . '</p>
    <p><strong>Tipo de EPI:</strong> ' . htmlspecialchars($tipo_epi) . '</p>
    <p><strong>Tamanho:</strong> ' . htmlspecialchars($tamanho) . '</p>
    <p><strong>Justificativa:</strong> ' . htmlspecialchars($justificativa) . '</p>
    <p><strong>Data:</strong> ' . $data_solicitacao . '</p>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
file_put_contents($caminho_pdf, $dompdf->output());

// Salva no banco
$stmt = $pdo->prepare("INSERT INTO solicitacoes_epi (nome, cpf, setor, tipo_epi, tamanho, justificativa, data_solicitacao, caminho_pdf) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$nome, $cpf, $setor, $tipo_epi, $tamanho, $justificativa, $data_solicitacao, $caminho_pdf]);

// Monta a mensagem de WhatsApp (sem emoji)
$numero = '5583999497619';
$mensagem = "*Comprovante de Solicitação de EPI*%0A";
$mensagem .= "*Nome:* " . urlencode($nome) . "%0A";
$mensagem .= "*CPF:* " . urlencode($cpf) . "%0A";
$mensagem .= "*Setor:* " . urlencode($setor) . "%0A";
$mensagem .= "*Tipo de EPI:* " . urlencode($tipo_epi) . "%0A";
$mensagem .= "*Tamanho:* " . urlencode($tamanho) . "%0A";
$mensagem .= "*Justificativa:* " . urlencode($justificativa) . "%0A";
$mensagem .= "*Data:* " . urlencode($data_solicitacao) . "%0A";
$mensagem .= "PDF: " . urlencode($url_pdf);

$link_whatsapp = "https://wa.me/$numero?text=$mensagem";
header("Location: $link_whatsapp");
exit;
