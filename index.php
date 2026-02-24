<?php
$file = 'notes.json';

// Чтение данных из файла
if (file_exists($file)) {
    $jsonData = file_get_contents($file);
    $notes = json_decode($jsonData, true);
}

// Проверка на пустой массив или отсутствие файла
if (empty($notes)) {
    $notes = [];
}

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newNote = [
        'id' => time(), // Простой способ генерации уникального ID
        'title' => $_POST['title'] ?? '',
        'text' => $_POST['text'] ?? ''
    ];

    // Добавляем новую заметку в массив
    $notes[] = $newNote;

    // Сохраняем обновленный массив обратно в файл
    $jsonData = json_encode($notes, JSON_PRETTY_PRINT);
    file_put_contents($file, $jsonData);

    // Перенаправляем, чтобы избежать повторной отправки формы при обновлении страницы
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог заметок</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Каталог заметок</h1>

        <div class="notes-list">
            <?php if (empty($notes)): ?>
                <p>Нет ни одной заметки.</p>
            <?php else: ?>
                <?php foreach ($notes as $note): ?>
                    <div class="note">
                        <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                        <p><?php echo htmlspecialchars($note['text']); ?></p>
                        <small>ID: <?php echo $note['id']; ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="add-form">
            <h2>Добавить новую заметку</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Заголовок" required>
                <textarea name="text" placeholder="Текст заметки" rows="5" required></textarea>
                <button type="submit">Сохранить</button>
            </form>
        </div>
    </div>
</body>
</html>