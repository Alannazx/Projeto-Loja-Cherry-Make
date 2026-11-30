<?php
require_once __DIR__ . '/../models/ClienteSite.php';

class ClienteController
{
    private const SENHA_MIN = 8;
    private const SENHA_MAX = 72; // limite do bcrypt

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public function cadastro(): void
    {
        if ($this->clienteLogado()) {
            $this->redirecionar($this->destinoPosLogin());
        }

        $old = ['nome' => '', 'email' => '', 'cpf' => '', 'telefone' => '', 'cep' => '', 'endereco' => ''];
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->csrfValido()) {
                $erros['geral'] = 'Sua sessão expirou. Envie o formulário de novo.';
            } else {
                $old = $this->lerDadosCadastro();
                $senha = (string) ($_POST['senha'] ?? '');
                $confirma = (string) ($_POST['senha_confirmacao'] ?? '');
                $model = new ClienteSite();

                $erros = $this->validarDados($old, null, $model);
                $erros += $this->validarSenha($senha, $confirma);

                if (!isset($erros['cpf']) && $model->buscarPorCpf($old['cpf'])) {
                    $erros['cpf'] = 'Já existe um cadastro com esse CPF.';
                }

                if (!$erros) {
                    try {
                        $model->criar([
                            'cpf'      => $old['cpf'],
                            'nome'     => $old['nome'],
                            'email'    => $old['email'],
                            'senha'    => $senha,
                            'endereco' => $this->montarEndereco($old['endereco'], $old['cep']),
                            'telefone' => $old['telefone'],
                        ]);
                    
                        $this->iniciarSessaoCliente($old['cpf'], $old['nome']);
                        $this->redirecionar($this->destinoPosLogin());
                    } catch (PDOException $ex) {
                        if ($ex->getCode() !== '23000') {
                            throw $ex;
                        }
                      
                        $erros['geral'] = 'Já existe um cadastro com esse CPF ou e-mail.';
                    }
                }
            }
        }

        require __DIR__ . '/../views/cliente_cadastro.php';
    }

    public function login(): void
    {
        if ($this->clienteLogado()) {
            $this->redirecionar($this->destinoPosLogin());
        }

        $email = '';
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            if (!$this->csrfValido()) {
                $erro = 'Sua sessão expirou. Tente entrar de novo.';
            } else {
                $cliente = (new ClienteSite())->autenticar($email, (string) ($_POST['senha'] ?? ''));
                if ($cliente) {
                    $this->iniciarSessaoCliente($cliente['cpf'], $cliente['nome']);
                    $this->redirecionar($this->destinoPosLogin());
                }
                $erro = 'E-mail ou senha incorretos.';
            }
        }

        require __DIR__ . '/../views/cliente_login.php';
    }

    public function logout(): void
    {
        unset($_SESSION['cliente_site_cpf'], $_SESSION['cliente_site_nome'], $_SESSION['redirect_apos_login']);
        session_regenerate_id(true);
        $this->redirecionar('index.php?controller=site&action=index');
    }

    private function clienteLogado(): bool
    {
        return !empty($_SESSION['cliente_site_cpf']);
    }

    private function iniciarSessaoCliente(string $cpf, string $nome): void
    {
        session_regenerate_id(true);
        $_SESSION['cliente_site_cpf'] = $cpf;
        $_SESSION['cliente_site_nome'] = $nome;
    }

    private function destinoPosLogin(): string
    {
        $destino = $_SESSION['redirect_apos_login'] ?? '';
        unset($_SESSION['redirect_apos_login']);
        return (is_string($destino) && strpos($destino, 'index.php?') === 0)
            ? $destino
            : 'index.php?controller=site&action=index';
    }

    private function redirecionar(string $destino): void
    {
        header('Location: ' . $destino);
        exit;
    }

    private function csrfValido(): bool
    {
        $enviado = $_POST['csrf'] ?? '';
        return is_string($enviado) && $enviado !== '' && hash_equals(self::csrfToken(), $enviado);
    }

    private function lerDadosCadastro(): array
    {
        return [
            'nome'     => trim((string) ($_POST['nome'] ?? '')),
            'email'    => mb_strtolower(trim((string) ($_POST['email'] ?? ''))),
            'cpf'      => ClienteSite::somenteDigitos((string) ($_POST['cpf'] ?? '')),
            'telefone' => ClienteSite::somenteDigitos((string) ($_POST['telefone'] ?? '')),
            'cep'      => ClienteSite::somenteDigitos((string) ($_POST['cep'] ?? '')),
            'endereco' => trim((string) ($_POST['endereco'] ?? '')),
        ];
    }

    /** Valida nome, CPF, e-mail, CEP, endereço e telefone. $cpfAtual: CPF do próprio cliente (edição). */
    private function validarDados(array $d, ?string $cpfAtual, ClienteSite $model): array
    {
        $erros = [];

        if (mb_strlen($d['nome']) < 3 || mb_strlen($d['nome']) > 100) {
            $erros['nome'] = 'Informe seu nome completo (de 3 a 100 caracteres).';
        }
        if (!ClienteSite::validarCpf($d['cpf'])) {
            $erros['cpf'] = 'Informe um CPF válido com 11 números.';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
            $erros['email'] = 'Informe um e-mail válido.';
        } elseif ($model->emailEmUso($d['email'], $cpfAtual)) {
            $erros['email'] = 'Este e-mail já está cadastrado.';
        }
        if (strlen($d['cep']) !== 8) {
            $erros['cep'] = 'Informe um CEP com 8 números.';
        }
        if (mb_strlen($d['endereco']) < 10 || mb_strlen($d['endereco']) > 200) {
            $erros['endereco'] = 'Informe rua, número, bairro e cidade/UF (de 10 a 200 caracteres).';
        }
        if ($d['telefone'] !== '' && !in_array(strlen($d['telefone']), [10, 11], true)) {
            $erros['telefone'] = 'Telefone deve ter DDD + 8 ou 9 números.';
        }
        return $erros;
    }

    private function validarSenha(string $senha, string $confirma): array
    {
        $erros = [];
        if (strlen($senha) < self::SENHA_MIN) {
            $erros['senha'] = 'A senha precisa ter pelo menos ' . self::SENHA_MIN . ' caracteres.';
        } elseif (strlen($senha) > self::SENHA_MAX) {
            $erros['senha'] = 'A senha pode ter no máximo ' . self::SENHA_MAX . ' caracteres.';
        } elseif ($senha !== $confirma) {
            $erros['senha_confirmacao'] = 'A confirmação não é igual à senha.';
        }
        return $erros;
    }

    /** Grava o endereço em uma linha só, terminando em "- CEP 00000-000" (lido de volta no pagamento). */
    private function montarEndereco(string $texto, string $cep): string
    {
        return $texto . ' - CEP ' . substr($cep, 0, 5) . '-' . substr($cep, 5, 3);
    }
}
