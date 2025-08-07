<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit;
}

$nome  = $_SESSION['usuario_nome'] ?? '';
$cpf   = $_SESSION['usuario_cpf'] ?? '';
$setor = $_SESSION['usuario_setor'] ?? '';
?>

<form action="../salvar/salvar_pagamento.php" method="POST">
  <input type="hidden" name="nome" value="<?= $nome ?>">
  <input type="hidden" name="setor" value="<?= $setor ?>">
  <input type="hidden" name="cpf" value="<?= $cpf ?>">

  <label>Data do Serviço:</label>
  <input type="date" name="data_servico" required>

  <label>Data da Solicitação:</label>
  <input type="date" name="data_solicitacao" required>

   <label>Serviço Realizado:</label>
  <select name="servico_realizado" required>
    <option value="">Selecione o serviço</option>
    <option>13º DECIMO TERCEIRO SALÁRIO</option>
    <option>ABONO PIS</option>
    <option>AGUA E OUTROS INSUMOS</option>
    <option>ALIMENTAÇÃO</option>
    <option>ALUGUEL IMÓVEIS</option>
    <option>APLICAÇÃO</option>
    <option>ASSISTÊNCIA MÉDICA</option>
    <option>ASSISTÊNCIA ODONTOLÓGICA</option>
    <option>AUXÍLIO INFRAESTRUTURA</option>
    <option>BRINDES E CONFRATERNIZAÇÕES</option>
    <option>CARTÃO DE CRÉDITO</option>
    <option>CERTIFICADO DIGITAL</option>
    <option>CESTA BÁSICA</option>
    <option>COFINS - 2172</option>
    <option>COMBUSTÍVEL</option>
    <option>COMISSÃO</option>
    <option>COMPRA DE MÓVEIS</option>
    <option>COMPRA MÁQUINAS E EQUIPAMENTOS</option>
    <option>CONDOMINIO</option>
    <option>CONSÓRCIO</option>
    <option>CORRESPONDÊNCIAS E OUTROS</option>
    <option>CSLL</option>
    <option>DESPESAS COM SINDICATO</option>
    <option>DESPESAS COM VIAGENS</option>
    <option>DESPESAS JUDICIAIS/TRABALHISTA</option>
    <option>DESPESAS/LOCAÇÕES DE VEÍCULOS</option>
    <option>DEVOLUÇÕES E ESTORNOS</option>
    <option>DIÁRIAS E COBERTURAS/SERVIÇOS DE LIMPEZA</option>
    <option>DOAÇÃO</option>
    <option>EMPRÉSTIMO BANCÁRIO</option>
    <option>EMPRÉSTIMO A TERCEIROS</option>
    <option>ENERGIA ELÉTRICA</option>
    <option>EXAME OCUPACIONAL / ASO</option>
    <option>FARDAMENTOS/UNIFORMES/EPIS</option>
    <option>FÉRIAS</option>
    <option>FGTS</option>
    <option>FOLHA DE PAGAMENTO/SALÁRIOS</option>
    <option>FUNDO FIXO E REEMBOLSOS</option>
    <option>GRATIFICAÇÃO</option>
    <option>GRRF</option>
    <option>HONORÁRIOS ADVOCATÍCIOS</option>
    <option>HONORÁRIOS CONTÁBEIS</option>
    <option>INATIVO – SERASA</option>
    <option>INSS</option>
    <option>IPTU</option>
    <option>IRPJ</option>
    <option>JARDINAGEM CONTRATOS</option>
    <option>LICITAÇÃO</option>
    <option>LIMPEZA / LAVAGEM</option>
    <option>LOCAÇÃO IMÓVEIS</option>
    <option>MANUTENÇÃO DE EQUIPAMENTOS</option>
    <option>MANUTENÇÃO/REFORMA DE IMÓVEL</option>
    <option>MATERIAL DE ESCRITÓRIO</option>
    <option>MATERIAL DE LIMPEZA</option>
    <option>OUTROS</option>
  </select>

  <label>Centro de Custo:</label>
  <select name="centro_custo" required>
    <option value="">Selecione</option>
    <option>TCA - FUNCEB</option>
    <option>SSP - STELECOM</option>
    <option>IFBA - CAMAÇARI</option>
    <option>IFBA - JUAZEIRO</option>
    <option>IFBA - PORTO SEGURO</option>
    <option>IFBA - LHEUS</option>
    <option>EMLURB - NECROPOLES</option>
    <option>EMLURB - WC</option>
    <option>BANCO DO BRASIL - 2194</option>
    <option>BANCO DO BRASIL - 0686</option>
    <option>DEPIN - POLÍCIA CIVIL</option>
  </select>

  <label>Local do Serviço:</label>
  <input type="text" name="local_servico" required>

  <label>Forma de Pagamento:</label>
  <select name="forma_pagamento" required onchange="mostrarCampos(this.value)">
    <option value="">Selecione</option>
    <option value="PIX">PIX</option>
    <option value="TRANSFERENCIA">Transferência</option>
  </select>

  <div id="campos_pix" style="display:none;">
    <label>Chave PIX:</label>
    <input type="text" name="chave_pix">
  </div>

  <div id="campos_transferencia" style="display:none;">
    <label>Banco:</label>
    <input type="text" name="banco">

    <label>Conta:</label>
    <input type="text" name="conta">

    <label>Tipo de Conta:</label>
    <select name="tipo_conta">
      <option value="">Selecione</option>
      <option value="Corrente">Corrente</option>
      <option value="Poupança">Poupança</option>
    </select>
  </div>

  <label>Valor Total (R$):</label>
  <input type="text" name="valor_total" required oninput="formatarValor(this)">

  <label>Observações:</label>
  <input type="text" name="observacoes">

  <label>Autorizado Por:</label>
  <input type="text" name="autorizado_por" required>

  <button type="submit">Enviar Solicitação</button>
</form>

<script>
function mostrarCampos(valor) {
  document.getElementById('campos_pix').style.display = (valor === 'PIX') ? 'block' : 'none';
  document.getElementById('campos_transferencia').style.display = (valor === 'TRANSFERENCIA') ? 'block' : 'none';
}

function formatarValor(input) {
  let valor = input.value.replace(/\D/g, '');
  valor = (valor / 100).toFixed(2).replace('.', ',');
  input.value = valor.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}
</script>
