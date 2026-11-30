<?php
class Checkout
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function calcularFrete(array $dados): array
    {
    
        $valorFrete = 15.00;
        $limiteFreteGratis = 99.90;
        $subtotal = 0.0;

        foreach (($dados['produtos'] ?? []) as $item) {
         
            $preco = (float) str_replace(',', '.', (string) ($item['preco'] ?? 0));

            $subtotal += $preco * (int) ($item['quantidade'] ?? 0);
        }

        if ($subtotal <= 0) {
            $subtotal = (float) ($dados['valor'] ?? 0);
        }

        $gratis = $subtotal > $limiteFreteGratis;

        return [
            'sucesso' => true,
            'opcoes' => [[
                'nome'  => $gratis ? 'Frete grátis' : 'Entrega padrão',
                'valor' => $gratis ? 0.0 : $valorFrete,
                'prazo' => null
            ]]
        ];
    }
}
