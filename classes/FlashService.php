<?php
declare(strict_types=1);

/**
 * Serviço de mensagens flash (sucesso/erro/aviso) armazenadas na sessão.
 * Reutiliza a função global `e()` (definida em includes/funcoes.php) para escapar a saída.
 */

final class FlashService
{
    public function definir(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'] = [
            'tipo'     => $tipo,
            'mensagem' => $mensagem,
        ];
    }

    public function obter(): ?array
    {
        if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $flash;
    }

    public function html(): string
    {
        $flash = $this->obter();
        if ($flash === null) {
            return '';
        }

        $classes = [
            'sucesso' => 'alert-success',
            'erro'    => 'alert-error',
            'aviso'   => 'alert-warning',
            'info'    => 'alert-info',
        ];

        $tipo   = (string) ($flash['tipo'] ?? 'info');
        $classe = $classes[$tipo] ?? 'alert-info';
        $papel  = $tipo === 'erro' ? 'alert' : 'status';

        return '<div class="alert alert-soft ' . $classe . ' mb-4" role="' . $papel . '">'
            . e($flash['mensagem'] ?? '') . '</div>';
    }
}
