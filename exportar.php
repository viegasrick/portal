<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] !== 'admin') {
    header('Location: login.php');
    exit;
}

require '../includes/db.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Filtros recebidos via GET
$cpf_filtro = $_GET['cpf'] ?? '';
$setor_filtro = $_GET['setor'] ?? '';
$tipo_solicitacao = $_GET['tipo'] ?? '';

// Tabelas de tipos
$tipos = [
    'solicitacoes_epi' => 'Solicitação de EPI',
    'solicitacoes_uniforme' => 'Solicitação de Uniforme',
    'solicitacoes_material' => 'Solicitação de Materiais',
    'solicitacoes_cracha' => 'Solicitação de Crachá',
    'solicitacoes_pagamento' => 'Solicitação de Pagamento'
];

// Criar planilha
$spreadsheet = new Spreadsheet();
$spreadsheet->removeSheetByIndex(0); // Remove aba inicial

$houveDados = false;

foreach ($tipos as $tabela => $titulo) {
    if ($tipo_solicitacao && $tipo_solicitacao !== $tabela) continue;

    $cols = $pdo->query("SHOW COLUMNS FROM $tabela")->fetchAll(PDO::FETCH_COLUMN);
    $temSetor = in_array('setor', $cols);
    $temCpf = in_array('cpf', $cols);

    $query = "SELECT * FROM $tabela WHERE 1=1";
    $params = [];

    if ($temSetor && $setor_filtro) {
        $query .= " AND setor = :setor";
        $params[':setor'] = $setor_filtro;
    }

    if ($temCpf && $cpf_filtro) {
        $query .= " AND cpf = :cpf";
        $params[':cpf'] = $cpf_filtro;
    }

    $query .= " ORDER BY id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($dados) {
        $houveDados = true;
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle(substr($titulo, 0, 31));

        // Cabeçalhos
        $colunaIndex = 0;
        foreach (array_keys($dados[0]) as $coluna) {
            $colLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colunaIndex + 1);
            $sheet->setCellValue($colLetra . '1', $coluna);
            $colunaIndex++;
        }

        // Dados
        $linhaIndex = 2;
        foreach ($dados as $linha) {
            $colunaIndex = 0;
            foreach ($linha as $valor) {
                $colLetra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colunaIndex + 1);
                $sheet->setCellValue($colLetra . $linhaIndex, $valor);
                $colunaIndex++;
            }
            $linhaIndex++;
        }

        // Autoajustar colunas
        $highestColumn = $sheet->getHighestColumn();
        foreach (range('A', $highestColumn) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}

// Se não tiver nenhum dado
if (!$houveDados) {
    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle("Nenhum dado");
    $sheet->setCellValue('A1', 'Nenhum dado encontrado com os filtros aplicados.');
}

$spreadsheet->setActiveSheetIndex(0);

// Exportar Excel
$writer = new Xlsx($spreadsheet);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="relatorio_solicitacoes.xlsx"');
header('Cache-Control: max-age=0');
$writer->save('php://output');
exit;
