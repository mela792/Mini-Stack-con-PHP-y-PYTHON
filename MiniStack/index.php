<?php

declare(strict_types=1);

require __DIR__ . '/src/PythonBridge.php';

session_start();

$_SESSION['stack'] ??= [];

$result = [
    'ok' => true,
    'items' => $_SESSION['stack'],
    'top' => empty($_SESSION['stack']) ? null : end($_SESSION['stack']),
    'size' => count($_SESSION['stack']),
    'message' => 'PHP esta listo para enviar datos a Python.',
    'processed_at' => date('Y-m-d H:i:s'),
    'language' => 'PHP',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'peek';
    $value = $_POST['value'] ?? '';

    $bridge = new PythonBridge();
    $result = $bridge->send([
        'action' => $action,
        'value' => $value,
        'items' => $_SESSION['stack'],
    ]);

    if (($result['ok'] ?? false) === true) {
        $_SESSION['stack'] = $result['items'] ?? [];
    }
}

$stack = $_SESSION['stack'];
$top = empty($stack) ? null : end($stack);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Stack PHP + Python</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <main class="layout">
        <section class="panel">
            <div class="heading">
                <span class="badge">PHP + Python</span>
                <h1>Mini Stack</h1>
                <p>PHP muestra la interfaz y envia operaciones en JSON. Python procesa la pila y devuelve otra respuesta JSON.</p>
            </div>

            <form method="post" class="stack-form">
                <label for="value">Nuevo valor</label>
                <div class="row">
                    <input id="value" name="value" type="text" maxlength="40" placeholder="Ej. tarea 1">
                    <button type="submit" name="action" value="push">Apilar</button>
                </div>
                <div class="actions" aria-label="Operaciones de pila">
                    <button type="submit" name="action" value="pop">Desapilar</button>
                    <button type="submit" name="action" value="peek">Ver cima</button>
                    <button type="submit" name="action" value="clear">Vaciar</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="stats">
                <div>
                    <span>Tamano</span>
                    <strong><?= htmlspecialchars((string) count($stack), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div>
                    <span>Cima</span>
                    <strong><?= htmlspecialchars($top ?? '-', ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
            </div>

            <ol class="stack" reversed>
                <?php if (empty($stack)): ?>
                    <li class="empty">La pila no tiene elementos.</li>
                <?php else: ?>
                    <?php foreach (array_reverse($stack) as $item): ?>
                        <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ol>
        </section>

        <section class="panel response">
            <h2>Respuesta recibida</h2>
            <p class="<?= ($result['ok'] ?? false) ? 'success' : 'error' ?>">
                <?= htmlspecialchars((string) ($result['message'] ?? $result['error'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <pre><?= htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?></pre>
        </section>
    </main>
</body>
</html>
