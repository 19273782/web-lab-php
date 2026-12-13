<?php
$file = 'votes.txt';
$options = ['HTML/CSS', 'JavaScript', 'PHP', 'Python'];

function loadVotes(string $filename, array $defaultOptions): array {
    $votes = array_fill_keys($defaultOptions, 0);
    if (!file_exists($filename)) {
        saveVotes($filename, $votes);
        return $votes;
    }

    $size = filesize($filename);
    $handle = fopen($filename, 'r');
    if ($handle && $size > 0) {
        $content = fread($handle, $size);
        fclose($handle);
        $lines = explode("\n", trim($content));
        foreach ($lines as $line) {
            $parts = explode(':', trim($line), 2);
            if (count($parts) === 2 && array_key_exists($parts[0], $votes)) {
                $votes[$parts[0]] = (int)$parts[1];
            }
        }
    } elseif ($handle) {
        fclose($handle);
    }

    return $votes;
}

function saveVotes(string $filename, array $votes): void {
    $lines = [];
    foreach ($votes as $name => $count) {
        $lines[] = $name . ':' . $count;
    }
    $handle = fopen($filename, 'w');
    if ($handle) {
        flock($handle, LOCK_EX);
        fwrite($handle, implode("\n", $lines) . "\n");
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

$votes = loadVotes($file, $options);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['choice'])) {
    $choice = trim($_POST['choice']);
    if (array_key_exists($choice, $votes)) {
        $votes[$choice]++;
        saveVotes($file, $votes);
        header('Location: result.php?voted=1');
        exit;
    }
}

$totalVotes = array_sum($votes);
$votedSuccess = isset($_GET['voted']);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результати голосування — ЛБ №4 (Варіант 2)</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <header class="page-header">
        <h1>Результати голосування (Варіант 2)</h1>
        <p class="author">Виконав студент групи <strong>КІУКІу-25-1</strong> Доманський Максім Юрійович</p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Накопичені результати опитування</h2>

            <?php if ($votedSuccess): ?>
                <p class="notice">Ваш голос успішно враховано та збережено у файл <code>votes.txt</code>.</p>
            <?php endif; ?>

            <p class="total">Усього голосів: <strong><?= $totalVotes ?></strong></p>

            <div class="results-list">
                <?php foreach ($votes as $name => $count): ?>
                    <?php $percent = $totalVotes > 0 ? round(($count / $totalVotes) * 100, 1) : 0; ?>
                    <div class="result-item">
                        <div class="result-label">
                            <span><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= $count ?> (<?= $percent ?>%)</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: <?= $percent ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="actions">
                <a href="index.php" class="btn-primary">← Повернутися до голосування</a>
            </div>
        </section>
    </main>
</body>
</html>
