<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №4 — Варіант 2 — Доманський М.Ю.</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <header class="page-header">
        <h1>Лабораторна робота №4. Основи мови PHP (Варіант 2)</h1>
        <p class="author">Виконав студент групи <strong>КІУКІу-25-1</strong> Доманський Максім Юрійович</p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Опитування: яка технологія веб-розробки вам подобається найбільше?</h2>
            <form action="result.php" method="post" class="vote-form">
                <label class="option-row">
                    <input type="radio" name="choice" value="HTML/CSS" required>
                    <span>HTML5 та CSS3 (верстка й дизайн)</span>
                </label>
                <label class="option-row">
                    <input type="radio" name="choice" value="JavaScript">
                    <span>JavaScript (інтерактивність у браузері)</span>
                </label>
                <label class="option-row">
                    <input type="radio" name="choice" value="PHP">
                    <span>PHP (серверна логіка та бекенд)</span>
                </label>
                <label class="option-row">
                    <input type="radio" name="choice" value="Python">
                    <span>Python (веб-фреймворки та автоматизація)</span>
                </label>

                <div class="actions">
                    <button type="submit" class="btn-primary">Проголосувати</button>
                    <a href="result.php" class="btn-secondary">Переглянути результати</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
