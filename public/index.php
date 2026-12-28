<?php
require __DIR__ . '/../src/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO items (name, category, colour) VALUES (?, ?, ?)'
    );
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['colour']]);
    header('Location: /');
    exit;
}

$items = $pdo->query('SELECT * FROM items ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<h1>My wardrobe</h1>
<form method="post">
    <input name="name" placeholder="Name" required>
    <input name="category" placeholder="Category" required>
    <input name="colour" placeholder="Colour">
    <button>Add</button>
</form>
<ul>
<?php foreach ($items as $item): ?>
    <li><?= htmlspecialchars("{$item['name']} ({$item['category']}) {$item['colour']}") ?></li>
<?php endforeach; ?>
</ul>