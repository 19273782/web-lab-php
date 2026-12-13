<?php
$file = 'counter.txt';

if (!file_exists($file)) {
    $initHandle = fopen($file, 'w');
    if ($initHandle) {
        fwrite($initHandle, '0');
        fclose($initHandle);
    }
}

$count = 0;
$readHandle = fopen($file, 'r');
if ($readHandle) {
    $size = filesize($file);
    if ($size > 0) {
        $content = fread($readHandle, $size);
        $count = (int)trim($content);
    }
    fclose($readHandle);
}

$count++;

$writeHandle = fopen($file, 'w');
if ($writeHandle) {
    flock($writeHandle, LOCK_EX);
    fwrite($writeHandle, (string)$count);
    flock($writeHandle, LOCK_UN);
    fclose($writeHandle);
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №4 — Варіант 1 — Доманський М.Ю.</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header class="page-header">
        <h1>Лабораторна робота №4. Основи мови PHP (Варіант 1)</h1>
        <p class="author">Виконав студент групи <strong>КІУКІу-25-1</strong> Доманський Максім Юрійович</p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Лічильник показів веб-сторінки</h2>
            <p class="counter-label">Кількість переглядів цієї сторінки:</p>
            <div class="counter-value"><?= $count ?></div>
            <p class="hint">Поточне значення автоматично зберігається у текстовому файлі <code>counter.txt</code> на сервері.</p>
            <a href="var1.php" class="btn-refresh">Оновити сторінку (+1 перегляд)</a>
        </section>
    </main>
</body>
</html>
