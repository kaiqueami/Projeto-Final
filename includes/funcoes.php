<?php
declare(strict_types=1);

/** Funções compartilhadas: sessão, escape, flash, CSRF e redirecionamento. */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
    $_SESSION['flash'] = [
        'tipo'     => $tipo,
        'mensagem' => $mensagem,
    ];
}

/** Lê e remove a mensagem da sessão. */
function obterFlash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/** HTML do flash, pronto para ser inserido no topo do main. */
function exibirFlash(): string
{
    $flash = obterFlash();
    if ($flash === null) {
        return '';
    }

    $classes = [
        'sucesso' => 'alert-success',
        'erro'    => 'alert-error',
        'aviso'   => 'alert-warning',
        'info'    => 'alert-info',
    ];

    $tipo = (string) ($flash['tipo'] ?? 'info');
    $classe = $classes[$tipo] ?? 'alert-info';
    $papel = $tipo === 'erro' ? 'alert' : 'status';

    return '<div class="alert alert-soft ' . $classe . ' mb-4" role="' . $papel . '">'
        . e($flash['mensagem'] ?? '') . '</div>';
}

/** Token CSRF da sessão atual. */
function gerarCsrf(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Valida o token enviado por POST. */
function validarCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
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
        return 'â€”';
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
 * Valida e salva a foto do item. Retorna [sucesso, nomeArquivo|null, erro|null].
 * Aceita apenas JPG/PNG/WEBP de até 2 MB, com MIME real conferido por finfo.
 */
function salvarFotoItem(array $arquivo, bool $obrigatoria, ?string $fotoAtual): array
{
    $erroUpload = $arquivo['error'] ?? UPLOAD_ERR_NO_FILE;

    if ($erroUpload === UPLOAD_ERR_NO_FILE) {
        if ($obrigatoria) {
            return [false, null, 'A foto é obrigatória.'];
        }

        return [true, $fotoAtual, null];
    }

    if (is_array($erroUpload) || $erroUpload !== UPLOAD_ERR_OK) {
        return [false, null, 'Não foi possível enviar a foto. Verifique o arquivo e tente novamente.'];
    }

    $tamanho = (int) ($arquivo['size'] ?? 0);
    if ($tamanho <= 0 || $tamanho > 2 * 1024 * 1024) {
        return [false, null, 'A foto deve ter no máximo 2 MB.'];
    }

    $temporario = (string) ($arquivo['tmp_name'] ?? '');
    if ($temporario === '' || !is_uploaded_file($temporario)) {
        return [false, null, 'Envio de arquivo inválido.'];
    }

    $extensao = strtolower(pathinfo((string) ($arquivo['name'] ?? ''), PATHINFO_EXTENSION));
    $tiposPermitidos = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
    ];

    if (!isset($tiposPermitidos[$extensao])) {
        return [false, null, 'Use uma imagem JPG, PNG ou WEBP.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeReal = (string) $finfo->file($temporario);

    if ($mimeReal !== $tiposPermitidos[$extensao]) {
        return [false, null, 'O tipo real do arquivo não corresponde à extensão informada.'];
    }

    $nomeAleatorio = bin2hex(random_bytes(16)) . '.' . $extensao;
    $pastaUploads = dirname(__DIR__) . '/uploads';

    if (!is_dir($pastaUploads) && !mkdir($pastaUploads, 0755, true)) {
        return [false, null, 'Não foi possível preparar o armazenamento das fotos.'];
    }

    if (!move_uploaded_file($temporario, $pastaUploads . '/' . $nomeAleatorio)) {
        return [false, null, 'Não foi possível salvar a foto. Tente novamente.'];
    }

    return [true, $nomeAleatorio, null];
}

/** Remove apenas fotos geradas pelo sistema quando são substituídas. */
function removerFotoGerada(?string $foto): void
{
    if ($foto === null || $foto === '') {
        return;
    }

    $nome = $foto;
    if (str_starts_with($nome, 'uploads/')) {
        $nome = substr($nome, strlen('uploads/'));
    }

    if (preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|webp)$/', $nome) !== 1) {
        return;
    }

    $caminho = dirname(__DIR__) . '/uploads/' . $nome;
    if (is_file($caminho)) {
        @unlink($caminho);
    }
}
