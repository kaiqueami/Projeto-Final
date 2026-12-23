<?php
declare(strict_types=1);

/**
 * Serviço de autenticação e controle de acesso.
 * Gerencia sessão, login, logout, verificação de perfil e requisitos de acesso.
 */

final class AuthService
{
    private UsuarioRepositorio $usuarios;

    /**
     * Páginas que podem ser guardadas como destino após o login.
     */
    private const PAGINAS_PROTEGIDAS = [
        'index.php',
        'item.php',
        'mural.php',
        'admin/itens.php',
        'admin/item-form.php',
        'admin/item-detalhe.php',
        'admin/usuarios.php',
        'admin/usuario-form.php',
        'admin/usuario-detalhe.php',
        'admin/categorias.php',
        'admin/categoria-form.php',
        'admin/categoria-detalhe.php',
    ];

    public function __construct(UsuarioRepositorio $usuarios)
    {
        $this->usuarios = $usuarios;
    }

    public function estaLogado(): bool
    {
        return isset($_SESSION['usuario_id']) && (int) $_SESSION['usuario_id'] > 0;
    }

    public function usuarioAtual(): ?array
    {
        if (!$this->estaLogado()) {
            return null;
        }

        return [
            'id'         => (int) $_SESSION['usuario_id'],
            'nome'       => (string) ($_SESSION['usuario_nome'] ?? ''),
            'email'      => (string) ($_SESSION['usuario_email'] ?? ''),
            'perfil'     => (string) ($_SESSION['usuario_perfil'] ?? 'comum'),
            'prontuario' => isset($_SESSION['usuario_prontuario']) ? (string) $_SESSION['usuario_prontuario'] : null,
        ];
    }

    public function dadosAtuaisUsuario(int $id): ?array
    {
        return $this->usuarios->situacao($id);
    }

    public function login(string $email, string $senha): array
    {
        $resultado = ['ok' => false, 'mensagem' => ''];

        $usuario = $this->usuarios->buscarPorEmail($email);

        if ($usuario === null
            || !$usuario->estaAtivo()
            || !password_verify($senha, $usuario->senhaHash)) {
            $resultado['mensagem'] = 'E-mail ou senha inválidos.';
            return $resultado;
        }

        session_regenerate_id(true);
        $_SESSION['usuario_id']       = $usuario->id;
        $_SESSION['usuario_nome']     = $usuario->nome;
        $_SESSION['usuario_email']    = $usuario->email;
        $_SESSION['usuario_perfil']   = $usuario->perfil;
        $_SESSION['usuario_prontuario'] = $usuario->prontuario;

        $resultado['ok'] = true;
        $resultado['usuario'] = $this->usuarioAtual();

        return $resultado;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $parametros = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametros['path'],
                $parametros['domain'],
                $parametros['secure'],
                $parametros['httponly']
            );
        }

        session_destroy();
        session_start();
    }

    public function urlInternaAtual(): string
    {
        $partes = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''));
        $caminho = ltrim(str_replace('\\', '/', (string) ($partes['path'] ?? '')), '/');

        if (str_starts_with($caminho, 'FindIt/')) {
            $caminho = substr($caminho, strlen('FindIt/'));
        }

        if ($caminho === '' || $caminho === 'index.php') {
            $caminho = 'index.php';
        }

        if (!in_array($caminho, self::PAGINAS_PROTEGIDAS, true)) {
            return 'index.php';
        }

        $consulta = (string) ($partes['query'] ?? '');
        if ($consulta !== '' && preg_match('/^[A-Za-z0-9_=&%.?\-]*$/', $consulta)) {
            return $caminho . '?' . $consulta;
        }

        return $caminho;
    }

    /**
     * Exige sessão ativa. Guarda a URL pedida e redireciona ao login se não houver.
     */
    public function exigirLogin(): void
    {
        if ($this->estaLogado()) {
            $dados = $this->dadosAtuaisUsuario((int) $_SESSION['usuario_id']);

            if ($dados !== null && $dados['ativo'] && !$dados['excluido']) {
                return;
            }

            $_SESSION = [];
        }

        $_SESSION['url_intencao'] = $this->urlInternaAtual();
        (new FlashService())->definir('aviso', 'Faça login para continuar.');
        redirecionar('login.php');
    }

    /**
     * Exige perfil de administrador (secretaria).
     */
    public function exigirAdmin(): void
    {
        $this->exigirLogin();

        $usuario = $this->usuarioAtual();
        $dados = $usuario === null ? null : $this->dadosAtuaisUsuario($usuario['id']);

        if ($usuario === null || $dados === null || $dados['perfil'] !== 'admin' || !$dados['ativo'] || $dados['excluido']) {
            (new FlashService())->definir('erro', 'Acesso restrito à secretaria.');
            redirecionar('index.php');
        }
    }

    public function destinoPosLogin(): string
    {
        return (string) ($_SESSION['url_intencao'] ?? 'index.php');
    }

    public function limparIntencao(): void
    {
        unset($_SESSION['url_intencao']);
    }
}
