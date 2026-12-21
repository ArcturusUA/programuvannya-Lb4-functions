<?php
// Задаємо часовий пояс, щоб date('H'), date('j'), date('n') та date('Y') рахувалися за київським часом.
date_default_timezone_set('Europe/Kyiv');

// Змінні стану з бази 3-ї лаби (адаптовані під тему 4-ї).
$pageTitle = "Лабораторна робота №4 — Форматування даних власними функціями";
$taskTitle = "Налаштувати локальний сервер і перевірити вивід у браузері";
$isCompleted = false;
$isUrgent = true;

// ДОДАНО ДЛЯ 4-Ї ЛАБИ: скорочує довгі заголовки.
// $maxLength = 20 — параметр за замовчуванням: якщо 2-й аргумент не передати, візьметься 20.
function formatTitle(string $text, int $maxLength = 20): string
{
    // strlen() рахує довжину рядка в байтах (для кирилиці у UTF-8 це приблизно 2 байти на символ).
    if (strlen($text) > $maxLength) {
        // substr() вирізає початок рядка довжиною $maxLength, а оператор "." додає "..." у кінець.
        return substr($text, 0, $maxLength) . '...';
    }

    // Якщо рядок не довший за ліміт — повертаємо оригінал без змін.
    return $text;
}

// ДОДАНО ДЛЯ 4-Ї ЛАБИ: формує поточну дату українською мовою.
function getCurrentDate(): string
{
    // Асоціативний масив зіставляє номер місяця (1..12) з українською назвою в родовому відмінку.
    $months = [
        1 => 'січня',
        2 => 'лютого',
        3 => 'березня',
        4 => 'квітня',
        5 => 'травня',
        6 => 'червня',
        7 => 'липня',
        8 => 'серпня',
        9 => 'вересня',
        10 => 'жовтня',
        11 => 'листопада',
        12 => 'грудня',
    ];

    // date('j') — день без нуля спереду; date('n') — номер місяця (1..12); date('Y') — рік із 4 цифр.
    $day = (int) date('j');
    $month = (int) date('n');
    $year = date('Y');

    // Склеюємо частини в один рядок і повертаємо у місце виклику.
    return $day . ' ' . $months[$month] . ' ' . $year;
}

// ДОДАНО ДЛЯ 4-Ї ЛАБИ: повертає привітання залежно від поточної години доби.
function getCurrentGreeting(): string
{
    // date('H') повертає годину 00..23; (int) перетворює її на ціле число для порівнянь.
    $hour = (int) date('H');

    if ($hour >= 6 && $hour <= 11) {
        return 'Доброго ранку';
    } elseif ($hour >= 12 && $hour <= 17) {
        return 'Добрий день';
    } elseif ($hour >= 18 && $hour <= 23) {
        return 'Добрий вечір';
    } else {
        // Охоплює проміжок 00:00–05:59.
        return 'Доброї ночі';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- htmlspecialchars() екранує спецсимволи, щоб текст не зламав HTML і не створив XSS. -->
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.5;
            padding: 2rem;
            background-color: #121212;
            color: #eaeaea;
        }

        /* ДОДАНО ДЛЯ 4-Ї ЛАБИ: оформлення верхньої панелі з привітанням і датою. */
        .topbar {
            max-width: 640px;
            margin-bottom: 1.25rem;
            padding: 12px 16px;
            border-radius: 8px;
            background-color: #18181b;
            border: 1px solid #27272a;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .task-list {
            list-style: none;
            padding: 0;
            max-width: 640px;
        }

        .task-item {
            padding: 12px 16px;
            margin-bottom: 10px;
            border-radius: 8px;
            border: 1px solid #2c2c2c;
            background-color: #1b1b1b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .task-done {
            color: #4ade80;
            text-decoration: line-through;
            border-color: #22543d;
        }

        .task-pending {
            color: #9ca3af;
            border-color: #374151;
        }

        .status-badge {
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <!-- ДОДАНО ДЛЯ 4-Ї ЛАБИ: шапка з викликом функцій привітання та української дати. -->
    <header class="topbar">
        <span><?= getCurrentGreeting() ?>!</span>
        <span><?= getCurrentDate() ?></span>
    </header>

    <h1>Форматування даних власними функціями</h1>

    <ul class="task-list">
        <!-- Умова з 3-ї лаби залишається: обирає CSS-клас залежно від $isCompleted. -->
        <li class="task-item <?= $isCompleted ? 'task-done' : 'task-pending' ?>">
            <!-- ЗМІНЕНО ДЛЯ 4-Ї ЛАБИ: на екрані — скорочений текст, у title при наведенні — повний. -->
            <span title="<?= htmlspecialchars($taskTitle) ?>">
                <?= htmlspecialchars(formatTitle($taskTitle)) ?>
            </span>

            <?php if ($isCompleted): ?>
                <span class="status-badge">✔️ Виконано</span>
            <?php else: ?>
                <span class="status-badge">🕒 В процесі</span>
            <?php endif; ?>
        </li>
    </ul>
</body>
</html>