<?php
declare(strict_types=1);

/**
 * Serviço de upload de fotos de itens.
 * Valida tamanho (≤ 2 MB), extensão e MIME real (finfo), gera nome aleatório
 * e salva somente em uploads/.
 */

final class FotoService
{
    public const TAMANHO_MAXIMO = 2 * 1024 * 1024; // 2 MB

    private const EXTENSOES_PERMITIDAS = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
    ];

    /**
     * Valida e salva a foto do item.
     * Retorna [sucesso, nomeArquivo|null, erro|null].
     */
    public function salvar(array $arquivo, bool $obrigatoria, ?string $fotoAtual): array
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
        if ($tamanho <= 0 || $tamanho > self::TAMANHO_MAXIMO) {
            return [false, null, 'A foto deve ter no máximo 2 MB.'];
        }

        $temporario = (string) ($arquivo['tmp_name'] ?? '');
        if ($temporario === '' || !is_uploaded_file($temporario)) {
            return [false, null, 'Envio de arquivo inválido.'];
        }

        $extensao = strtolower(pathinfo((string) ($arquivo['name'] ?? ''), PATHINFO_EXTENSION));
        if (!isset(self::EXTENSOES_PERMITIDAS[$extensao])) {
            return [false, null, 'Use uma imagem JPG, PNG ou WEBP.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeReal = (string) $finfo->file($temporario);

        if ($mimeReal !== self::EXTENSOES_PERMITIDAS[$extensao]) {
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

    /**
     * Remove fotos geradas pelo sistema quando são substituídas.
     */
    public function removerGerada(?string $foto): void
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
}
