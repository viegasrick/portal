<?php
require_once '../vendor/autoload.php';
require_once '../includes/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

date_default_timezone_set('America/Bahia');

$nome = $_POST['nome'] ?? '';
$cpf = $_POST['cpf'] ?? '';
$setor = $_POST['setor'] ?? '';
$tipo_uniforme = $_POST['tipo_uniforme'] ?? '';
$tamanho = $_POST['tamanho'] ?? '';
$justificativa = $_POST['justificativa'] ?? '';
$data = date('Y-m-d H:i:s');

// Pega logo e converte em base64
$logoPath = realpath('../assets/logo.png');
$logoBase64 = base64_encode(file_get_contents($logoPath));
$logoSrc = 'data:image/png;base64,' . $logoBase64;

// Conteúdo do PDF
$html = '
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .logo { text-align: center; margin-bottom: 10px; }
        .logo img { width: 120px; }
        .titulo { text-align: center; font-weight: bold; margin-top: 10px; margin-bottom: 20px; }
        .info { margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="logo">
        <img src="' . $logoSrc . '" alt="Logo">
    </div>
    <div class="titulo">Comprovante de Solicitação de Uniforme</div>
    <div class="info"><strong>Nome:</strong> ' . $nome . '</div>
    <div class="info"><strong>CPF:</strong> ' . $cpf . '</div>
    <div class="info"><strong>Setor:</strong> ' . $setor . '</div>
    <div class="info"><strong>Tipo de Uniforme:</strong> ' . $tipo_uniforme . '</div>
    <div class="info"><strong>Tamanho:</strong> ' . $tamanho . '</div>
    <div class="info"><strong>Justificativa:</strong> ' . $justificativa . '</div>
    <div class="info"><strong>Data:</strong> ' . $data . '</div>
</body>
</html>
';

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4');
$dompdf->render();

$timestamp = time();
$pdf_name = "solicitacao_uniforme_{$timestamp}.pdf";
$pdf_path = "../pdf/uniforme/" . $pdf_name;
file_put_contents($pdf_path, $dompdf->output());

// Caminho público para salvar no banco e enviar no WhatsApp
$url_pdf = "http://localhost/portal_empregado/pdf/uniforme/" . $pdf_name;

$stmt = $pdo->prepare("INSERT INTO solicitacoes_uniforme 
    (nome, cpf, setor, tipo_uniforme, tamanho, justificativa, caminho_pdf, data_solicitacao) 
    VALUES 
    (:nome, :cpf, :setor, :tipo_uniforme, :tamanho, :justificativa, :caminho_pdf, :data_solicitacao)");

$stmt->execute([
    ':nome' => $nome,
    ':cpf' => $cpf,
    ':setor' => $setor,
    ':tipo_uniforme' => $tipo_uniforme,
    ':tamanho' => $tamanho,
    ':justificativa' => $justificativa,
    ':caminho_pdf' => $url_pdf, // <--- Aqui é o link completo
    ':data_solicitacao' => $data
]);

$telefone = '5583999497619';
$mensagem = "*Comprovante de Solicitação de Uniforme*\n";
$mensagem .= "*Nome:* {$nome}\n";
$mensagem .= "*CPF:* {$cpf}\n";
$mensagem .= "*Setor:* {$setor}\n";
$mensagem .= "*Tipo de Uniforme:* {$tipo_uniforme}\n";
$mensagem .= "*Tamanho:* {$tamanho}\n";
$mensagem .= "*Justificativa:* {$justificativa}\n";
$mensagem .= "*Data:* {$data}\n";
$mensagem .= "*PDF:* {$url_pdf}";

$mensagem = urlencode($mensagem);
$link_whatsapp = "https://api.whatsapp.com/send?phone={$telefone}&text={$mensagem}";

header("Location: $link_whatsapp");
exit;
?>
