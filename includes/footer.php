<?php
declare(strict_types=1);

if (!isset($prefixo) || !is_string($prefixo)) {
    $prefixo = '';
}

$configRodape = require __DIR__ . '/config.php';
$contatoRodape = (string) ($configRodape['contatoSecretaria'] ?? 'Secretaria - Bloco G, CAE, sala 38');
?>
  </main>

  <footer class="border-t border-base-300/60 bg-base-100 mt-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-sm text-base-content/60 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
      <p>&copy; 2026 FindIt - Mural de objetos achados do campus.</p>
      <p><?= e($contatoRodape) ?></p>
    </div>
  </footer>

  <script src="<?= e($prefixo) ?>assets/js/app.js" defer></script>
</body>
</html>
