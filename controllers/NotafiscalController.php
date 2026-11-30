<?php
require_once __DIR__ . '/../models/Venda.php';
require_once __DIR__ . '/../models/Notafiscal.php';

class NotafiscalController
{
   
    public function index(): void
    {
        $this->verificarLogin();

        $notas = (new NotaFiscal())->listarVendasComNota();
        $flash = $this->pegarFlash();

        require __DIR__ . '/../views/notafiscal.php';
    }

    public function emitir(string $voltarPara = 'notafiscal'): void
    {
        $this->verificarLogin();

        $vendaId = (int) ($_GET['venda_id'] ?? 0);
        if ($vendaId <= 0) {
            $this->mensagem('error', 'Venda inválida.');
            $this->redirecionar($voltarPara);
        }

        try {
            $notaId = (new NotaFiscal())->emitirParaVenda($vendaId);
            $nota = (new NotaFiscal())->buscarPorVenda($vendaId);
            $this->mensagem('success', "Nota fiscal nº {$nota['numero']} emitida para a venda #{$vendaId}.");
        } catch (Throwable $e) {
            $this->mensagem('error', 'Não foi possível emitir a nota fiscal: ' . $e->getMessage());
        }

        $this->redirecionar($voltarPara);
    }

    public function ver(string $voltarPara = 'notafiscal'): void
    {
        $this->verificarLogin();

        [$venda, $nota] = $this->carregarVendaComNota($voltarPara);
        $emitente = NotaFiscal::dadosEmitente();

        require __DIR__ . '/../views/nota_fiscal_venda.php';
    }

    public function pdf(): void
    {
        $this->verificarLogin();

        [$venda, $nota] = $this->carregarVendaComNota('notafiscal');
        $emitente = NotaFiscal::dadosEmitente();
        $baseUrl  = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

        try {
            $autoload = __DIR__ . '/../vendor/autoload.php';
            if (!is_file($autoload)) {
                throw new RuntimeException('vendor/autoload.php não encontrado');
            }
            require_once $autoload;

            ob_start();
            require __DIR__ . '/../views/nota_fiscal_pdf.php';
            $html = ob_get_clean();
            $pasta = rtrim(sys_get_temp_dir(), '/\\') . '/cherry_dompdf';
            if (!is_dir($pasta)) {
                @mkdir($pasta, 0775, true);
            }

            $dompdf = new \Dompdf\Dompdf([
                'defaultFont'     => 'DejaVu Sans',
                'isRemoteEnabled' => false,
                'tempDir'         => $pasta,
                'fontCache'       => $pasta,
            ]);
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
        } catch (Throwable $e) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            error_log('Erro ao gerar PDF da nota: ' . $e->getMessage());
            header('Content-Type: text/html; charset=utf-8');
            require __DIR__ . '/../views/nota_fiscal_pdf.php';
            $arquivo = 'nota_fiscal_venda_' . (preg_replace('/\D+/', '', (string) $nota['numero']) ?: 'sem_numero') . '.pdf';
            echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.14.0/html2pdf.bundle.min.js"></script>';
            echo '<script>
                window.addEventListener("load", function () {
                    if (!window.html2pdf) {
                        window.print();
                        return;
                    }
                    document.body.style.width = "734px";
                    html2pdf().set({
                        margin: 8,
                        filename: ' . json_encode($arquivo) . ',
                        image: { type: "jpeg", quality: 0.98 },
                        html2canvas: { scale: 2, windowWidth: 734 },
                        jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
                    }).from(document.body).save().catch(function () {
                        window.print();
                    });
                });
            </script>';
            exit;
        }

        $numeroArquivo = preg_replace('/\D+/', '', (string) $nota['numero']) ?: 'sem_numero';
        $dompdf->stream('nota_fiscal_venda_' . $numeroArquivo . '.pdf', ['Attachment' => true]);
        exit;
    }

    private function carregarVendaComNota(string $voltarPara): array
    {
        $vendaId = (int) ($_GET['venda_id'] ?? 0);
        if ($vendaId <= 0) {
            $this->mensagem('error', 'Venda inválida.');
            $this->redirecionar($voltarPara);
        }

        $nota = (new NotaFiscal())->buscarPorVenda($vendaId);
        if (!$nota) {
            $this->mensagem('error', 'Esta venda ainda não possui nota fiscal emitida. Clique em "Emitir NF" primeiro.');
            $this->redirecionar($voltarPara);
        }

        $venda = (new Venda())->buscarPorId($vendaId);
        if (!$venda) {
            $this->mensagem('error', 'Venda não encontrada.');
            $this->redirecionar($voltarPara);
        }

        return [$venda, $nota];
    }

    private function verificarLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=auth&action=form');
            exit;
        }
    }

    private function mensagem(string $tipo, string $texto): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    private function pegarFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return is_array($flash) ? $flash : null;
    }

    private function redirecionar(string $voltarPara): void
    {
        $destino = $voltarPara === 'venda'
            ? 'index.php?controller=venda&action=index'
            : 'index.php?controller=notafiscal&action=index';

        header('Location: ' . $destino);
        exit;
    }
}
