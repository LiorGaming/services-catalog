<?php
// Каталог услуг
$services = [
    ['name' => 'Разработка сайтов',      'price' => 'от 30 000 ₽', 'text' => 'Сайты-визитки, каталоги и интернет-магазины.'],
    ['name' => 'SEO-оптимизация',        'price' => 'от 10 000 ₽', 'text' => 'Аудит, настройка индексации и работа с текстами.'],
    ['name' => 'Техническая поддержка',  'price' => 'от 5 000 ₽',  'text' => 'Обновления, резервное копирование и исправление ошибок.'],
    ['name' => 'Веб-дизайн',             'price' => 'от 15 000 ₽', 'text' => 'Макеты и оформление сайтов.'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Каталог услуг</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Каталог услуг</h1>
    </header>
    <main>
        <?php foreach ($services as $s): ?>
            <section class="service">
                <h2><?= htmlspecialchars($s['name']) ?></h2>
                <p><?= htmlspecialchars($s['text']) ?></p>
                <p class="price"><?= htmlspecialchars($s['price']) ?></p>
            </section>
        <?php endforeach; ?>
    </main>
</body>
</html>