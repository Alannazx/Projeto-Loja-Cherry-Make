<?php
require_once dirname(__DIR__) . '/models/Relatorio.php';

class RelatorioController
{
    private Relatorio $relatorio;

    public function __construct()
    {
        $this->relatorio = new Relatorio();
    }

    private function verificarLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=auth&action=form');
            exit;
        }
    }

    public function index(): void
    {
        $this->verificarLogin();

        $relatorios = $this->relatorio->listarTodos();
        $admins = $this->relatorio->listarAdmins();

        require dirname(__DIR__) . '/views/relatorios.php';
    }

    public function store(): void
    {
        $this->verificarLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=relatorio&action=index');
            exit;
        }

        $usuarioId = (int) ($_POST['usuario_id'] ?? 0);
        $data = trim($_POST['data'] ?? '');
        $relatorioTexto = trim($_POST['relatorio'] ?? '');
        $admins = $this->relatorio->listarAdmins();

        $idsAdmins = array_map(
            fn($admin) => (int) $admin['id'],
            $admins
        );

        if (!in_array($usuarioId, $idsAdmins, true)) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Selecione um vendedor administrador válido.')
            );
            exit;
        }

        if (empty($data)) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Informe a data do relatório.')
            );
            exit;
        }

        if (empty($relatorioTexto)) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Digite o relatório antes de salvar.')
            );
            exit;
        }

        try {
            $this->relatorio->criar(
                $usuarioId,
                $data,
                $relatorioTexto
            );

            header(
                'Location: index.php?controller=relatorio&action=index&sucesso=' .
                urlencode('Relatório registrado com sucesso!')
            );
            exit;

        } catch (Exception $e) {

            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode($e->getMessage())
            );
            exit;
        }
    }

    public function exportarPdf(): void
    {
        $this->verificarLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $registro = $id > 0
            ? $this->relatorio->buscarPorId($id)
            : null;

        if ($registro === null) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Relatório não encontrado.')
            );
            exit;
        }

        $relatorio = $registro; 
        ob_start();
        require dirname(__DIR__) . '/views/relatorio_pdf.php';
        $html = ob_get_clean();

        $dataArquivo = date('Y-m-d', strtotime($registro['data']));
        $nomeArquivo = 'relatorio_' . $id . '_' . $dataArquivo . '.pdf';

        try {
            $pdf = $this->gerarPdf($html);

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            if (headers_sent()) {
                throw new RuntimeException('Cabeçalhos já enviados ao navegador.');
            }

            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');
            header('Content-Length: ' . strlen($pdf));
            header('Cache-Control: private, max-age=0, must-revalidate');
            echo $pdf;
            exit;

        } catch (Throwable $e) {
            error_log('Erro ao gerar PDF do relatório ' . $id . ': ' . $e->getMessage());

            if (!headers_sent()) {
                header('Content-Type: text/html; charset=utf-8');
            }
            $script = '<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.14.0/html2pdf.bundle.min.js"></script>'
                . '<script>
                    window.addEventListener("load", function () {
                        if (!window.html2pdf) {
                            window.print();
                            return;
                        }
                        document.body.style.width = "734px";
                        html2pdf().set({
                            margin: 8,
                            filename: ' . json_encode($nomeArquivo) . ',
                            image: { type: "jpeg", quality: 0.98 },
                            html2canvas: { scale: 2, windowWidth: 734 },
                            jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
                        }).from(document.body).save().catch(function () {
                            window.print();
                        });
                    });
                </script>';

            echo strpos($html, '</body>') !== false
                ? str_replace('</body>', $script . '</body>', $html)
                : $html . $script;
            exit;
        }
    }

    public function exportarExcel(): void
    {
        $this->verificarLogin();

        $id = (int) ($_GET['id'] ?? 0);

        $registro = $id > 0
            ? $this->relatorio->buscarPorId($id)
            : null;

        if ($registro === null) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Relatório não encontrado.')
            );
            exit;
        }

        $dataArquivo = date('Y-m-d', strtotime($registro['data']));
        $nomeArquivo = 'relatorio_' . $id . '_' . $dataArquivo . '.xls';

        $esc = fn($valor) => htmlspecialchars(
            (string) $valor,
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );

        $dataBr = date('d/m/Y', strtotime($registro['data']));
        $horaRegistro = !empty($registro['created_at'])
            ? date('d/m/Y H:i', strtotime($registro['created_at']))
            : '';

        $linhas = [
            ['Relatório Nº', $id],
            ['Vendedor', $registro['usuario_nome'] ?? ''],
            ['Data do relatório', $dataBr],
            ['Registrado em', $horaRegistro],
            ['Relatório', $registro['relatorio'] ?? ''],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<?mso-application progid="Excel.Sheet"?>' . "\n"
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            . '<Styles>'
            . '<Style ss:ID="rotulo"><Font ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#8B001F" ss:Pattern="Solid"/>'
            . '<Alignment ss:Vertical="Top"/></Style>'
            . '<Style ss:ID="valor"><Alignment ss:Vertical="Top" ss:WrapText="1"/></Style>'
            . '</Styles>'
            . '<Worksheet ss:Name="Relatório">'
            . '<Table>'
            . '<Column ss:Width="140"/>'
            . '<Column ss:Width="480"/>';

        foreach ($linhas as $linha) {
            $tipo = is_int($linha[1]) ? 'Number' : 'String';

            $xml .= '<Row>'
                . '<Cell ss:StyleID="rotulo"><Data ss:Type="String">'
                . $esc($linha[0])
                . '</Data></Cell>'
                . '<Cell ss:StyleID="valor"><Data ss:Type="' . $tipo . '">'
                . $esc($linha[1])
                . '</Data></Cell>'
                . '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nomeArquivo . '"');
        header('Content-Length: ' . strlen($xml));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $xml;
        exit;
    }

    private function gerarPdf(string $html): string
    {
        $autoload = dirname(__DIR__) . '/vendor/autoload.php';
        if (!is_file($autoload)) {
            throw new RuntimeException('Pasta vendor (Dompdf) não encontrada no servidor.');
        }
        require_once $autoload;

        if (!class_exists(\Dompdf\Dompdf::class)) {
            throw new RuntimeException('Biblioteca Dompdf não carregada.');
        }

        $pasta = rtrim(sys_get_temp_dir(), '/\\') . '/cherry_dompdf';
        if (!is_dir($pasta)) {
            @mkdir($pasta, 0775, true);
        }
        if (!is_dir($pasta) || !is_writable($pasta)) {
            $pasta = dirname(__DIR__) . '/public/uploads/.dompdf';
            if (!is_dir($pasta)) {
                @mkdir($pasta, 0775, true);
            }
        }

        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->set('tempDir', $pasta);
        $options->set('fontCache', $pasta);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }

    public function delete(): void
    {
        $this->verificarLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=relatorio&action=index');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode('Relatório inválido.')
            );
            exit;
        }

        try {
            $this->relatorio->excluir($id);

            header(
                'Location: index.php?controller=relatorio&action=index&sucesso=' .
                urlencode('Relatório excluído com sucesso!')
            );
            exit;

        } catch (Exception $e) {

            header(
                'Location: index.php?controller=relatorio&action=index&erro=' .
                urlencode($e->getMessage())
            );
            exit;
        }
    }
}
