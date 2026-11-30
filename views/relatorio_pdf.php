<?php

$textoRelatorio = $relatorio['relatorio'] ?? '';
$dataRelatorio  = !empty($relatorio['data'])
    ? date('d/m/Y', strtotime($relatorio['data']))
    : '--/--/----';
$horaRegistro   = !empty($relatorio['created_at'])
    ? date('H:i', strtotime($relatorio['created_at']))
    : '--:--';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Relatório #<?= (int) $relatorio['id'] ?></title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
    h1 { font-size: 18px; color: #8B001F; border-bottom: 2px solid #8B001F; padding-bottom: 6px; }
    table.info { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.info td { padding: 5px 8px; font-size: 12px; border: 1px solid #DDD; }
    table.info td.rotulo { background: #FFF1F5; font-weight: bold; width: 28%; color: #5B1B2A; }
    .texto { margin-top: 16px; padding: 12px; border: 1px solid #DDD; font-size: 12px; line-height: 1.6; }
    .rodape { margin-top: 20px; font-size: 10px; color: #806F75; }
  </style>
</head>
<body>
  <h1>Relatório — Cherry Make</h1>

  <table class="info">
    <tr>
      <td class="rotulo">Data do relatório</td>
      <td><?= htmlspecialchars($dataRelatorio, ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
      <td class="rotulo">Vendedor (autor)</td>
      <td><?= htmlspecialchars($relatorio['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
      <td class="rotulo">Registrado às</td>
      <td><?= htmlspecialchars($horaRegistro, ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
      <td class="rotulo">Número do relatório</td>
      <td><?= (int) $relatorio['id'] ?></td>
    </tr>
  </table>

  <div class="texto">
    <?= nl2br(htmlspecialchars($textoRelatorio, ENT_QUOTES, 'UTF-8')) ?>
  </div>

  <div class="rodape">
    PDF gerado em <?= date('d/m/Y H:i') ?>
  </div>
</body>
</html>
