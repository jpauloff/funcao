<?php
// index.php - Formulário com botão Limpar
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>PNEUMOCENTER – Prova de Função Pulmonar</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
    .container { max-width: 1300px; margin: auto; background: white; padding: 30px; border: 1px solid #ccc; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    h1, h2 { text-align: center; }
    h3 { margin-top: 20px; background: #e6f0fa; padding: 8px; }
    table { width: 100%; border-collapse: collapse; margin: 15px 0; }
    td, th { border: 1px solid #555; padding: 8px; vertical-align: middle; }
    th { background: #e6f0fa; text-align: center; }
    input, select, textarea { width: 100%; padding: 6px; border: 1px solid #666; font-size: 13px; box-sizing: border-box; }
    /* Estilos para alinhamento da tabela de espirometria */
    .tabela-espirometria td, .tabela-espirometria th {
        text-align: center;
        vertical-align: middle;
    }
    .tabela-espirometria input {
        text-align: center;
        width: 100%;
        padding: 5px;
    }
    .tabela-espirometria td:first-child {
        text-align: left;
        font-weight: bold;
        background-color: #f9f9f9;
    }
    .row { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; }
    .row > div { flex: 1; min-width: 140px; }
    .radio-group { display: flex; gap: 15px; align-items: center; }
    .radio-group label { display: flex; align-items: center; gap: 5px; font-weight: normal; }
    .botoes {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 30px;
    }
    button { 
        padding: 14px 40px; 
        font-size: 16px; 
        border: none; 
        cursor: pointer; 
        border-radius: 5px; 
        font-weight: bold;
    }
    .btn-gerar {
        background: #1a4a7a;
        color: white;
    }
    .btn-gerar:hover {
        background: #0e3a5c;
    }
    .btn-limpar {
        background: #6c757d;
        color: white;
    }
    .btn-limpar:hover {
        background: #5a6268;
    }
    hr { margin: 20px 0; }
  </style>
</head>
<body>
<div class="container">
  <h1>PNEUMOCENTER – CLÍNICA DE PNEUMOLOGIA</h1>
  <h2>PROVA DE FUNÇÃO PULMONAR</h2>

  <form method="POST" action="gerar.php" id="formulario" target="_blank">

    <div class="row">
      <div><label>NOME:</label><input type="text" name="nome" id="nome" required></div>
      <div><label>Registro:</label><input type="text" name="registro" id="registro"></div>
    </div>

    <div class="row">
      <div style="flex:2"><label>DIAGNÓSTICO:</label><input type="text" name="diagnostico" id="diagnostico"></div>
    </div>

    <div class="row">
      <div><label>DATA:</label><input type="date" name="data" id="data"></div>
      <div><label>TABAGISMO:</label><input type="text" name="tabagismo" id="tabagismo" placeholder="Ex: 20 maços/ano"></div>
      <div><label>DISPNEIA ATUAL:</label>
        <select name="dispneia" id="dispneia">
          <option value="I">I</option>
          <option value="II">II</option>
          <option value="III">III</option>
          <option value="IV">IV</option>
        </select>
      </div>
      <div>
        <label>EXACERBAÇÃO:</label>
        <div class="radio-group">
          <label><input type="radio" name="exacerbacao" value="SIM"> SIM</label>
          <label><input type="radio" name="exacerbacao" value="NÃO" checked> NÃO</label>
        </div>
      </div>
    </div>

    <div class="row">
      <div><label>IDADE (anos):</label><input type="number" name="idade" id="idade" step="1"></div>
      <div><label>SEXO:</label>
        <select name="sexo" id="sexo">
          <option value="">Selecione</option>
          <option value="Masculino">Masculino</option>
          <option value="Feminino">Feminino</option>
        </select>
      </div>
      <div><label>RAÇA:</label>
        <select name="raca" id="raca">
          <option value="">Selecione</option>
          <option value="Branca">Branca</option>
          <option value="Parda">Parda</option>
          <option value="Negra">Negra</option>
          <option value="Amarela">Amarela</option>
          <option value="Indígena">Indígena</option>
        </select>
      </div>
      <div><label>PESO (kg):</label><input type="number" step="0.1" name="peso" id="peso"></div>
      <div><label>ALTURA (cm):</label><input type="number" step="0.5" name="altura" id="altura"></div>
      <div><label>IMC:</label><input type="text" name="imc" id="imc" readonly style="background:#eee;"></div>
    </div>

    <div class="row">
      <div style="flex:2"><label>MEDICAÇÃO:</label><input type="text" name="medicacao" id="medicacao" placeholder="Ex: LOSARTANA 50mg"></div>
    </div>

    <div class="row">
      <div><label>Nr. PROVA:</label><input type="text" name="nrprova" id="nrprova"></div>
      <div><label>PA (mmHg):</label><input type="text" name="pa" id="pa" placeholder="120/80"></div>
      <div><label>FC (bpm):</label><input type="text" name="fc" id="fc"></div>
      <div><label>FR (irpm):</label><input type="text" name="fr" id="fr"></div>
      <div><label>SpO2 (%):</label><input type="text" name="spo2" id="spo2"></div>
    </div>

    <div class="row">
      <div><label>MÉDICO SOLICITANTE:</label><input type="text" name="medico_solicitante" id="medico_solicitante" placeholder="Dr. Annamelia De Oliveira Figueiredo Do Porto"></div>
      <div><label>TABELA (referência):</label><input type="text" name="tabela_ref" id="tabela_ref" placeholder="Pereira"></div>
    </div>

    <hr>

    <h3>ESPIROMETRIA</h3>
    <table class="tabela-espirometria" style="width:100%; border-collapse: collapse;">
      <thead>
        <tr>
          <th style="width:25%; text-align:center;">Parâmetro</th>
          <th style="width:18.75%; text-align:center;">Encontrado</th>
          <th style="width:18.75%; text-align:center;">Previsto</th>
          <th style="width:18.75%; text-align:center;">Limite Inferior</th>
          <th style="width:18.75%; text-align:center;">% Previsto</th>
        </tr>
      </thead>
      <tbody>
        <tr><td style="text-align:left">CV</td><td><input type="text" name="cv" class="cv"></td><td><input type="text" name="cv_prev" class="cv_prev"></td><td><input type="text" name="cv_li" class="cv_li"></td><td><input type="text" name="cv_perc" class="cv_perc"></td></tr>
        <tr><td style="text-align:left">CVBd</td><td><input type="text" name="cvbd" class="cvbd"></td><td><input type="text" name="cvbd_prev" class="cvbd_prev"></td><td><input type="text" name="cvbd_li" class="cvbd_li"></td><td><input type="text" name="cvbd_perc" class="cvbd_perc"></td></tr>
        <tr><td style="text-align:left">CVF</td><td><input type="text" name="cvf" class="cvf"></td><td><input type="text" name="cvf_prev" class="cvf_prev"></td><td><input type="text" name="cvf_li" class="cvf_li"></td><td><input type="text" name="cvf_perc" class="cvf_perc"></td></tr>
        <tr><td style="text-align:left">CVFBd</td><td><input type="text" name="cvfbd" class="cvfbd"></td><td><input type="text" name="cvfbd_prev" class="cvfbd_prev"></td><td><input type="text" name="cvfbd_li" class="cvfbd_li"></td><td><input type="text" name="cvfbd_perc" class="cvfbd_perc"></td></tr>
        <tr><td style="text-align:left">VEF1</td><td><input type="text" name="vef1" class="vef1"></td><td><input type="text" name="vef1_prev" class="vef1_prev"></td><td><input type="text" name="vef1_li" class="vef1_li"></td><td><input type="text" name="vef1_perc" class="vef1_perc"></td></tr>
        <tr><td style="text-align:left">VEF1Bd</td><td><input type="text" name="vef1bd" class="vef1bd"></td><td><input type="text" name="vef1bd_prev" class="vef1bd_prev"></td><td><input type="text" name="vef1bd_li" class="vef1bd_li"></td><td><input type="text" name="vef1bd_perc" class="vef1bd_perc"></td></tr>
        <tr><td style="text-align:left">FEF 25-75%</td><td><input type="text" name="fef2575" class="fef2575"></td><td><input type="text" name="fef2575_prev" class="fef2575_prev"></td><td><input type="text" name="fef2575_li" class="fef2575_li"></td><td><input type="text" name="fef2575_perc" class="fef2575_perc"></td></tr>
        <tr><td style="text-align:left">FEF25-75% Bd</td><td><input type="text" name="fef2575bd" class="fef2575bd"></td><td><input type="text" name="fef2575bd_prev" class="fef2575bd_prev"></td><td><input type="text" name="fef2575bd_li" class="fef2575bd_li"></td><td><input type="text" name="fef2575bd_perc" class="fef2575bd_perc"></td></tr>
        <tr><td style="text-align:left">VEF1/CVF × 100</td><td><input type="text" name="vef1cvf" class="vef1cvf"></td><td><input type="text" name="vef1cvf_prev" class="vef1cvf_prev"></td><td><input type="text" name="vef1cvf_li" class="vef1cvf_li"></td><td><input type="text" name="vef1cvf_perc" class="vef1cvf_perc"></td></tr>
        <tr><td style="text-align:left">FEF/CVF × 100</td><td><input type="text" name="fefcvf" class="fefcvf"></td><td><input type="text" name="fefcvf_prev" class="fefcvf_prev"></td><td><input type="text" name="fefcvf_li" class="fefcvf_li"></td><td><input type="text" name="fefcvf_perc" class="fefcvf_perc"></td></tr>
        <tr><td style="text-align:left">VVM</td><td><input type="text" name="vvm" class="vvm"></td><td><input type="text" name="vvm_prev" class="vvm_prev"></td><td><input type="text" name="vvm_li" class="vvm_li"></td><td><input type="text" name="vvm_perc" class="vvm_perc"></td></tr>
        <tr><td style="text-align:left">PIMAX</td><td><input type="text" name="pimax" class="pimax"></td><td><input type="text" name="pimax_prev" class="pimax_prev"></td><td><input type="text" name="pimax_li" class="pimax_li"></td><td><input type="text" name="pimax_perc" class="pimax_perc"></td></tr>
        <tr><td style="text-align:left">PEMAX</td><td><input type="text" name="pemax" class="pemax"></td><td><input type="text" name="pemax_prev" class="pemax_prev"></td><td><input type="text" name="pemax_li" class="pemax_li"></td><td><input type="text" name="pemax_perc" class="pemax_perc"></td></tr>
      </tbody>
    </table>

    <div class="row">
      <div><label>PEAK-FLOW:</label><input type="text" name="peakflow" id="peakflow"></div>
      <div><label>PÓS Bd:</label><input type="text" name="posbd" id="posbd"></div>
      <div><label>Broncodilatador:</label><input type="text" name="broncodilatador" id="broncodilatador" placeholder="Ex: Salbutamol 400mcg"></div>
    </div>

    <h3>VARIAÇÃO APÓS BRONCODILATADOR</h3>
    <table style="width: 70%; border-collapse: collapse;">
      <tr><th style="width:20%"></th><th style="width:20%">CV</th><th style="width:20%">CVF</th><th style="width:20%">VEF1</th><th style="width:20%">FEF 25-75%</th></tr>
      <tr><td><strong>%</strong></td><td><input type="text" name="var_cv_perc" class="var_cv_perc" style="width:90%"></td><td><input type="text" name="var_cvf_perc" class="var_cvf_perc" style="width:90%"></td><td><input type="text" name="var_vef1_perc" class="var_vef1_perc" style="width:90%"></td><td><input type="text" name="var_fef_perc" class="var_fef_perc" style="width:90%"></td></tr>
      <tr><td><strong>ABSOLUTO</strong></td><td><input type="text" name="var_cv_abs" class="var_cv_abs" style="width:90%"></td><td><input type="text" name="var_cvf_abs" class="var_cvf_abs" style="width:90%"></td><td><input type="text" name="var_vef1_abs" class="var_vef1_abs" style="width:90%"></td><td><input type="text" name="var_fef_abs" class="var_fef_abs" style="width:90%"></td></tr>
    </table>

    <label><strong>QUALIDADE DO EXAME:</strong></label><br>
    <textarea name="qualidade" id="qualidade" rows="2" style="width:100%;" placeholder="Descreva a qualidade do exame..."></textarea><br>

    <label><strong>CONCLUSÃO:</strong></label><br>
    <textarea name="conclusao" id="conclusao" rows="3" style="width:100%;" placeholder="Conclusão diagnóstica..."></textarea>

    <div class="botoes">
      <button type="submit" class="btn-gerar">📄 Gerar Arquivo Word</button>
      <button type="button" class="btn-limpar" onclick="limparFormulario()">🗑️ Limpar Formulário</button>
    </div>
  </form>
</div>

<script>
  // Cálculo automático do IMC
  function calcularIMC() {
    let peso = document.getElementById('peso').value;
    let altura = document.getElementById('altura').value;
    if (peso && altura && altura > 0) {
      let imc = (peso / ((altura/100) ** 2)).toFixed(1);
      document.getElementById('imc').value = imc;
    } else {
      document.getElementById('imc').value = '';
    }
  }
  
  document.getElementById('peso').addEventListener('input', calcularIMC);
  document.getElementById('altura').addEventListener('input', calcularIMC);
  
  // Função para limpar todos os campos do formulário
  function limparFormulario() {
    // Limpar inputs de texto, number, date
    const inputs = document.querySelectorAll('input:not([type="radio"]), select, textarea');
    inputs.forEach(input => {
      if (input.type !== 'radio') {
        input.value = '';
      }
    });
    
    // Resetar radios para valor padrão (NÃO)
    const radiosNao = document.querySelectorAll('input[type="radio"][value="NÃO"]');
    radiosNao.forEach(radio => {
      radio.checked = true;
    });
    
    // Resetar selects para primeira opção vazia
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
      select.selectedIndex = 0;
    });
    
    // Resetar DISPNEIA para I
    const dispneia = document.getElementById('dispneia');
    if (dispneia) dispneia.value = 'I';
    
    // Focar no campo NOME para novo preenchimento
    document.getElementById('nome').focus();
    
    // Mensagem opcional
    alert('Formulário limpo! Pronto para um novo exame.');
  }
  
  // Validação antes de enviar
  function validarFormulario() {
    let nome = document.getElementById('nome').value.trim();
    if (nome === "") {
      alert("Por favor, preencha o campo NOME.");
      return false;
    }
    return true;
  }
  
  // Adicionar validação ao formulário
  const form = document.getElementById('formulario');
  form.addEventListener('submit', function(e) {
    if (!validarFormulario()) {
      e.preventDefault();
    }
  });
</script>
</body>
</html>