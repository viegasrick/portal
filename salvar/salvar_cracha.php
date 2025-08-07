<?php
session_start();
require_once '../includes/db.php';
require_once '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Verifica os campos obrigatórios
if (
    empty($_POST['nome']) ||
    empty($_POST['cpf']) ||
    empty($_POST['setor']) ||
    empty($_POST['tipo_colaborador']) ||
    empty($_POST['justificativa'])
) {
    die('Por favor, preencha todos os campos obrigatórios.');
}

$nome             = $_POST['nome'];
$cpf              = $_POST['cpf'];
$setor            = $_POST['setor'];
$tipo_colaborador = $_POST['tipo_colaborador'];
$justificativa    = $_POST['justificativa'];
$data_solicitacao = date('Y-m-d H:i:s');

// ======== SALVAR A FOTO ===========
$foto_path = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_nome = 'foto_' . time() . '_' . basename($_FILES['foto']['name']);
    $diretorio_foto = '../uploads/fotos';

    if (!is_dir($diretorio_foto)) {
        mkdir($diretorio_foto, 0777, true);
    }

    $foto_path = $diretorio_foto . '/' . $foto_nome;

    if (!move_uploaded_file($foto_tmp, $foto_path)) {
        die('Erro ao salvar a foto.');
    }
}

// ======== GERAR PDF =============
$nome_arquivo_pdf = 'solicitacao_cracha_' . time() . '.pdf';
$caminho_pdf = '../pdf/cracha/' . $nome_arquivo_pdf;
$url_pdf = 'http://localhost/portal_empregado/pdf/cracha/' . $nome_arquivo_pdf;

// Garante que a pasta exista
if (!is_dir('../pdf/cracha')) {
    mkdir('../pdf/cracha', 0777, true);
}

$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

// Logo
$logo_path = realpath('../assets/logo.png');
$logo_base64 = base64_encode(file_get_contents($logo_path));
$logo_src = 'data:image/png;base64,' . $logo_base64;

$html = '
    <div style="text-align: center;">
        <img src="' . $logo_src . '" width="120">
        <h2>Comprovante de Solicitação de Crachá</h2>
    </div>
    <p><strong>Nome:</strong> ' . htmlspecialchars($nome) . '</p>
    <p><strong>CPF:</strong> ' . htmlspecialchars($cpf) . '</p>
    <p><strong>Setor:</strong> ' . htmlspecialchars($setor) . '</p>
    <p><strong>Tipo de Solicitação:</strong> ' . htmlspecialchars($tipo_colaborador) . '</p>
    <p><strong>Justificativa:</strong> ' . htmlspecialchars($justificativa) . '</p>
    <p><strong>Data:</strong> ' . $data_solicitacao . '</p>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
file_put_contents($caminho_pdf, $dompdf->output());

// ========= SALVAR NO BANCO ===========
$stmt = $pdo->prepare("
    INSERT INTO solicitacoes_cracha 
    (nome, cpf, setor, tipo_solicitacao, justificativa, data_solicitacao, caminho_pdf, foto) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $nome,
    $cpf,
    $setor,
    $tipo_colaborador,
    $justificativa,
    $data_solicitacao,
    $caminho_pdf,
    $foto_path // <- salvando o caminho da imagem
]);

// ========= ENVIAR WHATSAPP =============
$numero = '5583999497619';
$mensagem = "*Comprovante de Solicitação de Crachá*%0A";
$mensagem .= "*Nome:* " . urlencode($nome) . "%0A";
$mensagem .= "*CPF:* " . urlencode($cpf) . "%0A";
$mensagem .= "*Setor:* " . urlencode($setor) . "%0A";
$mensagem .= "*Tipo de Solicitação:* " . urlencode($tipo_colaborador) . "%0A";
$mensagem .= "*Justificativa:* " . urlencode($justificativa) . "%0A";
$mensagem .= "*Data:* " . urlencode($data_solicitacao) . "%0A";
$mensagem .= "PDF: " . urlencode($url_pdf);

$link_whatsapp = "https://wa.me/$numero?text=$mensagem";
header("Location: $link_whatsapp");
exit;
