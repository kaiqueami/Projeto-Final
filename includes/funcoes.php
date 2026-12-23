<?php
declare(strict_types=1);

/**
 * Funções compartilhadas: sessão, escape, flash, CSRF, upload e utilitários.
 * As regras de negócio são delegadas aos serviços POO de classes/.
 */

require_once __DIR__ . '/bootstrap.php';

$flashService = new FlashService();
$csrfService  = new CsrfService();
$fotoService  = new FotoService();

/** Destinos internos permitidos em redirecionamentos. */
const FINDIT_DESTINOS = [
    'index.php',
    'login.php',
    'cadastro.php',
    'logout.php',
    'item.php',
    'mural.php',
    'admin/itens.php',
    'admin/item-form.php',
    'admin/item-salvar.php',
    'admin/item-excluir.php',
    'admin/item-status.php',
    'admin/item-detalhe.php',
    'admin/usuarios.php',
    'admin/usuario-form.php',
    'admin/usuario-salvar.php',
    'admin/usuario-excluir.php',
    'admin/usuario-detalhe.php',
    'admin/categorias.php',
    'admin/categoria-form.php',
    'admin/categoria-salvar.php',
    'admin/categoria-excluir.php',
    'admin/categoria-detalhe.php',
];

/** Escape de toda saída dinâmica em HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Página de erro sem detalhes técnicos para o usuário. */
function erroAmigavel(string $mensagem, int $codigo = 500): void
{
    http_response_code($codigo);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Erro - FindIt</title>'
        . '<link rel="stylesheet" href="assets/css/estilo.css"></head>'
        . '<body><main>'
        . '<h1>Não foi possível concluir</h1><p>' . e($mensagem) . '</p>'
        . '<p><a href="login.php">Voltar ao login</a></p></main></body></html>';
    exit;
}

/** Caminho da aplicação dentro do documento raiz (ex.: /FindIt). */
function baseUrl(): string
{
    $raiz = realpath(dirname(__DIR__));
    $documentoRaiz = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));

    if ($raiz === false || $documentoRaiz === false) {
        return '';
    }

    $raiz = str_replace('\\', '/', $raiz);
    $documentoRaiz = str_replace('\\', '/', $documentoRaiz);

    if (!str_starts_with($raiz, $documentoRaiz)) {
        return '';
    }

    return rtrim(substr($raiz, strlen($documentoRaiz)), '/');
}

/** Redireciona somente para uma página interna conhecida. */
function redirecionar(string $destino): void
{
    $partes = parse_url($destino);

    if (is_array($partes) && (isset($partes['scheme']) || isset($partes['host']))) {
        $destino = 'login.php';
    } elseif (is_array($partes) && isset($partes['path'])) {
        $caminho = ltrim(str_replace('\\', '/', (string) $partes['path']), '/');
        if (!in_array($caminho, FINDIT_DESTINOS, true)) {
            $destino = 'login.php';
        }
    } else {
        $destino = 'login.php';
    }

    header('Location: ' . baseUrl() . '/' . ltrim($destino, '/'));
    exit;
}

/** Guarda uma mensagem para a próxima página. */
function definirFlash(string $tipo, string $mensagem): void
{
    global $flashService;
    $flashService->definir($tipo, $mensagem);
}

/** Lê e remove a mensagem da sessão. */
function obterFlash(): ?array
{
    global $flashService;
    return $flashService->obter();
}

/** HTML do flash, pronto para ser inserido no topo do main. */
function exibirFlash(): string
{
    global $flashService;
    return $flashService->html();
}

/** Token CSRF da sessão atual. */
function gerarCsrf(): string
{
    global $csrfService;
    return $csrfService->gerar();
}

/** Valida o token enviado por POST. */
function validarCsrf(?string $token): bool
{
    global $csrfService;
    return $csrfService->validar($token);
}

/** Domínio institucional: exato ou subdomínio de ifsp.edu.br. */
function emailInstitucionalValido(string $email, string $dominio): bool
{
    $email = strtolower(trim($email));
    $dominio = strtolower(trim($dominio));

    if ($dominio === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }

    $posicao = strrpos($email, '@');
    if ($posicao === false) {
        return false;
    }

    $dominioEmail = substr($email, $posicao + 1);

    return $dominioEmail === $dominio || str_ends_with($dominioEmail, '.' . $dominio);
}

/** Normaliza e-mail para comparação/armazenamento. */
function normalizarEmail(string $email): string
{
    return strtolower(trim($email));
}

/** Normaliza prontuário para comparação/armazenamento. */
function normalizarProntuario(string $prontuario): string
{
    return strtoupper(trim($prontuario));
}

/** Prontuário no formato GU + 7 dígitos (ex.: GU3077578). */
function prontuarioValido(string $prontuario): bool
{
    return preg_match('/^GU\d{7}$/', normalizarProntuario($prontuario)) === 1;
}

/** Gera slug simples a partir do nome. */
function gerarSlug(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $mapa = [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c','ñ'=>'n',
    ];
    $texto = strtr($texto, $mapa);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
    $texto = trim($texto, '-');

    return $texto !== '' ? $texto : 'categoria';
}

/** Caminho da foto do item, com imagem padrão como fallback. */
function caminhoFoto(string $foto): string
{
    $foto = trim($foto);

    if ($foto === '' || $foto === 'sem-foto.png') {
        return 'assets/img/sem-foto.png';
    }

    if (str_starts_with($foto, 'uploads/') || str_starts_with($foto, 'assets/')) {
        return $foto;
    }

    return 'uploads/' . $foto;
}

/** Data no formato brasileiro para exibição. */
function formatarData(string $data): string
{
    $dataObj = DateTime::createFromFormat('!Y-m-d', $data);

    return $dataObj === false ? $data : $dataObj->format('d/m/Y');
}

/** Data/hora no formato brasileiro. */
function formatarDataHora(?string $dataHora): string
{
    if ($dataHora === null || $dataHora === '') {
        return '—';
    }

    $obj = DateTime::createFromFormat('Y-m-d H:i:s', $dataHora);
    if ($obj === false) {
        $obj = DateTime::createFromFormat('Y-m-d H:i', $dataHora);
    }

    return $obj === false ? $dataHora : $obj->format('d/m/Y H:i');
}

/** Rótulo amigável do status do item. */
function rotuloStatus(string $status): string
{
    return $status === 'devolvido' ? 'Devolvido' : 'Disponível';
}

/**
 * Valida e salva a foto do item. Delegado a FotoService.
 * Retorna [sucesso, nomeArquivo|null, erro|null].
 */
function salvarFotoItem(array $arquivo, bool $obrigatoria, ?string $fotoAtual): array
{
    global $fotoService;
    return $fotoService->salvar($arquivo, $obrigatoria, $fotoAtual);
}

/** Remove apenas fotos geradas pelo sistema quando são substituídas. */
function removerFotoGerada(?string $foto): void
{
    global $fotoService;
    $fotoService->removerGerada($foto);
}
