<?php
// gerar.php - Versão para hospedagem externa (com download local)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido.");
}

// CONFIGURAÇÃO: Pasta onde os arquivos serão salvos no servidor
$pasta_destino = __DIR__ . "/Exames/";

// Criar pasta se não existir
if (!file_exists($pasta_destino)) {
    mkdir($pasta_destino, 0777, true);
}

$nome_paciente = $_POST['nome'] ?? 'Paciente';
$registro = $_POST['registro'] ?? '';

// Limpar o nome para usar no nome do arquivo
$nome_limpo = preg_replace('/[^a-zA-Z0-9À-ÖØ-öø-ÿ\s]/', '', $nome_paciente);
$nome_limpo = preg_replace('/\s+/', '_', trim($nome_limpo));

// Limpar o registro
$registro_limpo = preg_replace('/[^a-zA-Z0-9]/', '', $registro);
if (empty($registro_limpo)) {
    $registro_limpo = 'SEM_REG';
}

// Nome do arquivo
$nome_arquivo = $nome_limpo . '_' . $registro_limpo . '.doc';
$caminho_completo = $pasta_destino . $nome_arquivo;

$data = $_POST['data'] ? date('d/m/Y', strtotime($_POST['data'])) : date('d/m/Y');

$html = '
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word">
<head>
    <meta charset="utf-8">
    <title>Prova de Função Pulmonar - ' . htmlspecialchars($nome_paciente) . '</title>
    <style>
        @page {
            size: A4;
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
            margin-left: 0.8cm;
            margin-right: 0.8cm;
        }
        body { 
            font-family: Arial; 
            margin: 0; 
            line-height: 1.1; 
            font-size: 9pt; 
        }
        h1 { 
            text-align: center; 
            font-size: 13pt; 
            margin: 2px 0 2px 0; 
        }
        h2 { 
            text-align: center; 
            font-size: 11pt; 
            margin: 0 0 3px 0; 
        }
        h3 {
            font-size: 10pt;
            margin: 5px 0 2px 0;
            background: #e6f0fa;
            padding: 2px;
        }
        .center { text-align: center; }
        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin: 3px 0; 
        }
        td, th { 
            border: 1px solid black; 
            padding: 2px 4px; 
            font-size: 9pt; 
            vertical-align: top;
        }
        th { 
            background: #e6f0fa; 
            text-align: center; 
        }
        p { margin: 2px 0; }
    </style>
</head>
<body>
    <h1>PNEUMOCENTER – CLÍNICA DE PNEUMOLOGIA</h1>
    <h2>PROVA DE FUNÇÃO PULMONAR</h2>
    <p class="center" style="font-size:8pt;">DR. EDILÂNIO A. O. SOUZA CRM 29875 / RQE 22.348</p>

    <table style="width:100%; margin:2px 0;">
        <tr><td style="width:50%"><strong>NOME:</strong> ' . htmlspecialchars($_POST['nome'] ?? '') . '</td><td><strong>Registro:</strong> ' . htmlspecialchars($_POST['registro'] ?? '') . '</td></tr>
        <tr><td colspan="2"><strong>DIAGNÓSTICO:</strong> ' . htmlspecialchars($_POST['diagnostico'] ?? '') . '</td></tr>
        <tr><td><strong>DATA:</strong> ' . $data . '</td><td><strong>TABAGISMO:</strong> ' . htmlspecialchars($_POST['tabagismo'] ?? '') . '</td></tr>
        <tr><td><strong>DISPNEIA:</strong> ' . htmlspecialchars($_POST['dispneia'] ?? '') . '</td><td><strong>EXACERBAÇÃO:</strong> ' . htmlspecialchars($_POST['exacerbacao'] ?? '') . '</td></tr>
        <tr><td><strong>IDADE:</strong> ' . htmlspecialchars($_POST['idade'] ?? '') . '</td><td><strong>SEXO:</strong> ' . htmlspecialchars($_POST['sexo'] ?? '') . ' / <strong>RAÇA:</strong> ' . htmlspecialchars($_POST['raca'] ?? '') . '</td></tr>
        <tr><td><strong>PESO:</strong> ' . htmlspecialchars($_POST['peso'] ?? '') . ' kg / <strong>ALTURA:</strong> ' . htmlspecialchars($_POST['altura'] ?? '') . ' cm / <strong>IMC:</strong> ' . htmlspecialchars($_POST['imc'] ?? '') . '</td><td><strong>MEDICAÇÃO:</strong> ' . htmlspecialchars($_POST['medicacao'] ?? '') . '</td></tr>
        <tr><td colspan="2"><strong>Nr. PROVA:</strong> ' . htmlspecialchars($_POST['nrprova'] ?? '') . ' / <strong>PA:</strong> ' . htmlspecialchars($_POST['pa'] ?? '') . ' mmHg / <strong>FC:</strong> ' . htmlspecialchars($_POST['fc'] ?? '') . ' bpm / <strong>FR:</strong> ' . htmlspecialchars($_POST['fr'] ?? '') . ' / <strong>SpO2:</strong> ' . htmlspecialchars($_POST['spo2'] ?? '') . '%</td></tr>
    </table>

    <p class="center" style="font-size:8pt;"><strong>MÉDICO SOLICITANTE:</strong> ' . htmlspecialchars($_POST['medico_solicitante'] ?? '') . ' &nbsp;&nbsp; <strong>TABELA:</strong> ' . htmlspecialchars($_POST['tabela_ref'] ?? '') . '</p>

    <h3>ESPIROMETRIA</h3>
    <table>
        <tr><th>Parâmetro</th><th>Encontrado</th><th>Previsto</th><th>Lim. Inf.</th><th>% Prev.</th></tr>
        <tr><td>CV</td><td>' . htmlspecialchars($_POST['cv'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cv_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cv_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cv_perc'] ?? '') . '</td></tr>
        <tr><td>CVBd</td><td>' . htmlspecialchars($_POST['cvbd'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvbd_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvbd_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvbd_perc'] ?? '') . '</td></tr>
        <tr><td>CVF</td><td>' . htmlspecialchars($_POST['cvf'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvf_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvf_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvf_perc'] ?? '') . '</td></tr>
        <tr><td>CVFBd</td><td>' . htmlspecialchars($_POST['cvfbd'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvfbd_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvfbd_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['cvfbd_perc'] ?? '') . '</td></tr>
        <tr><td>VEF1</td><td>' . htmlspecialchars($_POST['vef1'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1_perc'] ?? '') . '</td></tr>
        <tr><td>VEF1Bd</td><td>' . htmlspecialchars($_POST['vef1bd'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1bd_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1bd_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1bd_perc'] ?? '') . '</td></tr>
        <tr><td>FEF 25-75%</td><td>' . htmlspecialchars($_POST['fef2575'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575_perc'] ?? '') . '</td></tr>
        <tr><td>FEF25-75% Bd</td><td>' . htmlspecialchars($_POST['fef2575bd'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575bd_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575bd_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fef2575bd_perc'] ?? '') . '</td></tr>
        <tr><td>VEF1/CVF × 100</td><td>' . htmlspecialchars($_POST['vef1cvf'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1cvf_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1cvf_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vef1cvf_perc'] ?? '') . '</td></tr>
        <tr><td>FEF/CVF × 100</td><td>' . htmlspecialchars($_POST['fefcvf'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fefcvf_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fefcvf_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['fefcvf_perc'] ?? '') . '</td></tr>
        <tr><td>VVM</td><td>' . htmlspecialchars($_POST['vvm'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vvm_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vvm_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['vvm_perc'] ?? '') . '</td></tr>
        <tr><td>PIMAX</td><td>' . htmlspecialchars($_POST['pimax'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pimax_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pimax_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pimax_perc'] ?? '') . '</td></tr>
        <tr><td>PEMAX</td><td>' . htmlspecialchars($_POST['pemax'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pemax_prev'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pemax_li'] ?? '') . '</td><td>' . htmlspecialchars($_POST['pemax_perc'] ?? '') . '</td></tr>
    </table>

    <p><strong>PEAK-FLOW:</strong> ' . htmlspecialchars($_POST['peakflow'] ?? '') . ' 
       <strong>PÓS Bd:</strong> ' . htmlspecialchars($_POST['posbd'] ?? '') . ' 
       <strong>Broncodilatador:</strong> ' . htmlspecialchars($_POST['broncodilatador'] ?? '') . '</p>

    <h3>VARIAÇÃO APÓS BRONCODILATADOR</h3>
    <table style="width:80%">
        <tr><th></th><th>CV</th><th>CVF</th><th>VEF1</th><th>FEF 25-75%</th></tr>
        <tr><td><strong>%</strong></td><td>' . htmlspecialchars($_POST['var_cv_perc'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_cvf_perc'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_vef1_perc'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_fef_perc'] ?? '') . '</td></tr>
        <tr><td><strong>ABSOLUTO</strong></td><td>' . htmlspecialchars($_POST['var_cv_abs'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_cvf_abs'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_vef1_abs'] ?? '') . '</td><td>' . htmlspecialchars($_POST['var_fef_abs'] ?? '') . '</td></tr>
    </table>

    <p><strong>QUALIDADE DO EXAME:</strong><br>' . nl2br(htmlspecialchars($_POST['qualidade'] ?? '')) . '</p>
    <p><strong>CONCLUSÃO:</strong><br>' . nl2br(htmlspecialchars($_POST['conclusao'] ?? '')) . '</p>

    <table style="width:100%; margin-top:8px;">
        <tr><td style="width:60%"><strong>Assinatura do Médico:</strong> _________________________</td><td><strong>CRM:</strong> _________________________</td></tr>
    </table>
</body>
</html>';

// Conteúdo com BOM para UTF-8
$conteudo_com_bom = "\xEF\xBB\xBF" . $html;

// Salvar no servidor (opcional - você pode remover se não quiser guardar cópia)
file_put_contents($caminho_completo, $conteudo_com_bom);

// FORÇAR DOWNLOAD PARA O COMPUTADOR DO USUÁRIO
header('Content-Type: application/msword');
header('Content-Disposition: attachment; filename="' . $nome_arquivo . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . strlen($conteudo_com_bom));

echo $conteudo_com_bom;
exit;
?>